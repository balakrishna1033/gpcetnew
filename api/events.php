<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class EventsAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $action = $_GET['action'] ?? '';
        
        switch($method) {
            case 'GET':
                if (isset($_GET['id'])) {
                    $this->getEventById($_GET['id']);
                } else {
                    $this->getEvents();
                }
                break;
            case 'POST':
                if ($action === 'register') {
                    $this->registerForEvent();
                } else {
                    $this->createEvent();
                }
                break;
            case 'PUT':
                $this->updateEvent();
                break;
            case 'DELETE':
                $this->deleteEvent();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function getEvents() {
        try {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : Config::EVENTS_PER_PAGE;
            $category = isset($_GET['category']) ? $_GET['category'] : '';
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $status = isset($_GET['status']) ? $_GET['status'] : '';
            $featured = isset($_GET['featured']) ? $_GET['featured'] : '';
            
            $offset = ($page - 1) * $limit;
            
            // Build WHERE clause
            $whereConditions = ["status != 'cancelled'"];
            $params = [];
            
            if (!empty($category) && $category !== 'all') {
                $whereConditions[] = "category = :category";
                $params[':category'] = $category;
            }
            
            if (!empty($search)) {
                $whereConditions[] = "(title LIKE :search OR description LIKE :search)";
                $params[':search'] = '%' . $search . '%';
            }
            
            if (!empty($status) && $status !== 'all') {
                $whereConditions[] = "status = :status";
                $params[':status'] = $status;
            }
            
            if ($featured === 'true') {
                $whereConditions[] = "featured = 1";
            }
            
            $whereClause = implode(' AND ', $whereConditions);
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM events WHERE " . $whereClause;
            $countStmt = $this->conn->prepare($countQuery);
            foreach ($params as $key => $value) {
                $countStmt->bindValue($key, $value);
            }
            $countStmt->execute();
            $totalCount = $countStmt->fetch()['total'];
            
            // Get events
            $query = "SELECT 
                        id,
                        title,
                        description,
                        category,
                        start_date,
                        end_date,
                        start_time,
                        end_time,
                        location,
                        image_url,
                        registration_open,
                        registration_deadline,
                        max_participants,
                        current_participants,
                        contact_email,
                        contact_phone,
                        status,
                        featured,
                        created_at
                      FROM events 
                      WHERE " . $whereClause . "
                      ORDER BY featured DESC, start_date ASC, created_at DESC
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $events = [];
            while ($row = $stmt->fetch()) {
                $event = [
                    'id' => (int)$row['id'],
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'category' => $row['category'],
                    'date' => $row['start_date'],
                    'endDate' => $row['end_date'],
                    'startTime' => $row['start_time'],
                    'endTime' => $row['end_time'],
                    'location' => $row['location'],
                    'image' => $row['image_url'],
                    'registrationOpen' => (bool)$row['registration_open'],
                    'registrationDeadline' => $row['registration_deadline'],
                    'maxParticipants' => (int)$row['max_participants'],
                    'currentParticipants' => (int)$row['current_participants'],
                    'contactEmail' => $row['contact_email'],
                    'contactPhone' => $row['contact_phone'],
                    'status' => $row['status'],
                    'featured' => (bool)$row['featured'],
                    'isUpcoming' => strtotime($row['start_date']) > time(),
                    'spotsAvailable' => (int)$row['max_participants'] - (int)$row['current_participants']
                ];
                $events[] = $event;
            }
            
            $response = [
                'events' => $events,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($totalCount / $limit),
                    'total_items' => (int)$totalCount,
                    'items_per_page' => $limit,
                    'has_next' => $page < ceil($totalCount / $limit),
                    'has_prev' => $page > 1
                ]
            ];
            
            Response::success('Events retrieved successfully', $response);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getEventById($id) {
        try {
            $query = "SELECT 
                        e.*,
                        COUNT(er.id) as registration_count
                      FROM events e
                      LEFT JOIN event_registrations er ON e.id = er.event_id AND er.status = 'registered'
                      WHERE e.id = :id AND e.status != 'cancelled'
                      GROUP BY e.id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $row = $stmt->fetch();
            
            if (!$row) {
                Response::error('Event not found', 404);
            }
            
            $event = [
                'id' => (int)$row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'category' => $row['category'],
                'date' => $row['start_date'],
                'endDate' => $row['end_date'],
                'startTime' => $row['start_time'],
                'endTime' => $row['end_time'],
                'location' => $row['location'],
                'image' => $row['image_url'],
                'registrationOpen' => (bool)$row['registration_open'],
                'registrationDeadline' => $row['registration_deadline'],
                'maxParticipants' => (int)$row['max_participants'],
                'currentParticipants' => (int)$row['registration_count'],
                'contactEmail' => $row['contact_email'],
                'contactPhone' => $row['contact_phone'],
                'status' => $row['status'],
                'featured' => (bool)$row['featured'],
                'isUpcoming' => strtotime($row['start_date']) > time(),
                'spotsAvailable' => (int)$row['max_participants'] - (int)$row['registration_count']
            ];
            
            Response::success('Event retrieved successfully', $event);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function registerForEvent() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['event_id']) || !isset($input['name']) || !isset($input['email'])) {
                Response::error('Missing required fields');
            }
            
            // Check if event exists and registration is open
            $eventQuery = "SELECT id, title, registration_open, registration_deadline, max_participants, current_participants 
                          FROM events 
                          WHERE id = :event_id AND status = 'upcoming'";
            $eventStmt = $this->conn->prepare($eventQuery);
            $eventStmt->bindParam(':event_id', $input['event_id']);
            $eventStmt->execute();
            $event = $eventStmt->fetch();
            
            if (!$event) {
                Response::error('Event not found or not available for registration');
            }
            
            if (!$event['registration_open']) {
                Response::error('Registration is closed for this event');
            }
            
            if ($event['registration_deadline'] && strtotime($event['registration_deadline']) < time()) {
                Response::error('Registration deadline has passed');
            }
            
            // Check if spots are available
            $currentCount = $this->getCurrentParticipantCount($input['event_id']);
            if ($event['max_participants'] && $currentCount >= $event['max_participants']) {
                Response::error('Event is full');
            }
            
            // Check if user already registered
            $checkQuery = "SELECT id FROM event_registrations WHERE event_id = :event_id AND email = :email";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':event_id', $input['event_id']);
            $checkStmt->bindParam(':email', $input['email']);
            $checkStmt->execute();
            
            if ($checkStmt->fetch()) {
                Response::error('You are already registered for this event');
            }
            
            // Register user
            $registerQuery = "INSERT INTO event_registrations 
                             (event_id, name, email, phone, student_id, department, year_of_study) 
                             VALUES 
                             (:event_id, :name, :email, :phone, :student_id, :department, :year_of_study)";
            
            $registerStmt = $this->conn->prepare($registerQuery);
            $registerStmt->bindParam(':event_id', $input['event_id']);
            $registerStmt->bindParam(':name', $input['name']);
            $registerStmt->bindParam(':email', $input['email']);
            $registerStmt->bindParam(':phone', $input['phone'] ?? '');
            $registerStmt->bindParam(':student_id', $input['student_id'] ?? '');
            $registerStmt->bindParam(':department', $input['department'] ?? '');
            $registerStmt->bindParam(':year_of_study', $input['year_of_study'] ?? null);
            
            if ($registerStmt->execute()) {
                // Update current participants count
                $updateQuery = "UPDATE events SET current_participants = current_participants + 1 WHERE id = :event_id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bindParam(':event_id', $input['event_id']);
                $updateStmt->execute();
                
                Response::success('Registration successful', [
                    'registration_id' => $this->conn->lastInsertId(),
                    'event_title' => $event['title']
                ]);
            } else {
                Response::error('Registration failed');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getCurrentParticipantCount($eventId) {
        $query = "SELECT COUNT(*) as count FROM event_registrations WHERE event_id = :event_id AND status = 'registered'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->execute();
        return $stmt->fetch()['count'];
    }
    
    private function createEvent() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['title']) || !isset($input['start_date'])) {
                Response::error('Missing required fields');
            }
            
            $query = "INSERT INTO events 
                      (title, description, category, start_date, end_date, start_time, end_time, 
                       location, image_url, registration_open, registration_deadline, max_participants, 
                       contact_email, contact_phone, featured) 
                      VALUES 
                      (:title, :description, :category, :start_date, :end_date, :start_time, :end_time,
                       :location, :image_url, :registration_open, :registration_deadline, :max_participants,
                       :contact_email, :contact_phone, :featured)";
            
            $stmt = $this->conn->prepare($query);
            
            $featured = isset($input['featured']) ? (bool)$input['featured'] : false;
            $registrationOpen = isset($input['registration_open']) ? (bool)$input['registration_open'] : true;
            
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':description', $input['description'] ?? '');
            $stmt->bindParam(':category', $input['category'] ?? 'general');
            $stmt->bindParam(':start_date', $input['start_date']);
            $stmt->bindParam(':end_date', $input['end_date'] ?? null);
            $stmt->bindParam(':start_time', $input['start_time'] ?? null);
            $stmt->bindParam(':end_time', $input['end_time'] ?? null);
            $stmt->bindParam(':location', $input['location'] ?? '');
            $stmt->bindParam(':image_url', $input['image_url'] ?? '');
            $stmt->bindParam(':registration_open', $registrationOpen, PDO::PARAM_BOOL);
            $stmt->bindParam(':registration_deadline', $input['registration_deadline'] ?? null);
            $stmt->bindParam(':max_participants', $input['max_participants'] ?? null);
            $stmt->bindParam(':contact_email', $input['contact_email'] ?? '');
            $stmt->bindParam(':contact_phone', $input['contact_phone'] ?? '');
            $stmt->bindParam(':featured', $featured, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('Event created successfully', ['id' => $this->conn->lastInsertId()]);
            } else {
                Response::error('Failed to create event');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function updateEvent() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                Response::error('Missing event ID');
            }
            
            $query = "UPDATE events SET 
                      title = :title,
                      description = :description,
                      category = :category,
                      start_date = :start_date,
                      end_date = :end_date,
                      start_time = :start_time,
                      end_time = :end_time,
                      location = :location,
                      image_url = :image_url,
                      registration_open = :registration_open,
                      registration_deadline = :registration_deadline,
                      max_participants = :max_participants,
                      contact_email = :contact_email,
                      contact_phone = :contact_phone,
                      featured = :featured,
                      updated_at = CURRENT_TIMESTAMP
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $featured = isset($input['featured']) ? (bool)$input['featured'] : false;
            $registrationOpen = isset($input['registration_open']) ? (bool)$input['registration_open'] : true;
            
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':description', $input['description']);
            $stmt->bindParam(':category', $input['category']);
            $stmt->bindParam(':start_date', $input['start_date']);
            $stmt->bindParam(':end_date', $input['end_date']);
            $stmt->bindParam(':start_time', $input['start_time']);
            $stmt->bindParam(':end_time', $input['end_time']);
            $stmt->bindParam(':location', $input['location']);
            $stmt->bindParam(':image_url', $input['image_url']);
            $stmt->bindParam(':registration_open', $registrationOpen, PDO::PARAM_BOOL);
            $stmt->bindParam(':registration_deadline', $input['registration_deadline']);
            $stmt->bindParam(':max_participants', $input['max_participants']);
            $stmt->bindParam(':contact_email', $input['contact_email']);
            $stmt->bindParam(':contact_phone', $input['contact_phone']);
            $stmt->bindParam(':featured', $featured, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('Event updated successfully');
            } else {
                Response::error('Failed to update event');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function deleteEvent() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                Response::error('Missing event ID');
            }
            
            $query = "UPDATE events SET status = 'cancelled' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                Response::success('Event cancelled successfully');
            } else {
                Response::error('Failed to cancel event');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new EventsAPI();
$api->handleRequest();
?>
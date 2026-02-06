<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class ContactAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch($method) {
            case 'GET':
                $this->getMessages();
                break;
            case 'POST':
                $this->submitMessage();
                break;
            case 'PUT':
                $this->updateMessage();
                break;
            case 'DELETE':
                $this->deleteMessage();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function submitMessage() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['name']) || !isset($input['email']) || !isset($input['message'])) {
                Response::error('Missing required fields');
            }
            
            $name = Utils::sanitizeInput($input['name']);
            $email = Utils::sanitizeInput($input['email']);
            $subject = isset($input['subject']) ? Utils::sanitizeInput($input['subject']) : '';
            $message = Utils::sanitizeInput($input['message']);
            
            if (!Utils::validateEmail($email)) {
                Response::error('Invalid email format');
            }
            
            if (strlen($name) < 2) {
                Response::error('Name must be at least 2 characters long');
            }
            
            if (strlen($message) < 10) {
                Response::error('Message must be at least 10 characters long');
            }
            
            $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':message', $message);
            
            if ($stmt->execute()) {
                // In a real application, you might send an email notification here
                Response::success('Message sent successfully! We will get back to you soon.', [
                    'id' => $this->conn->lastInsertId()
                ]);
            } else {
                Response::error('Failed to send message');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getMessages() {
        try {
            // This endpoint would typically be protected and only accessible by admins
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $status = isset($_GET['status']) ? $_GET['status'] : '';
            
            $offset = ($page - 1) * $limit;
            
            $whereConditions = [];
            $params = [];
            
            if (!empty($status)) {
                $whereConditions[] = "status = :status";
                $params[':status'] = $status;
            }
            
            $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM contact_messages " . $whereClause;
            $countStmt = $this->conn->prepare($countQuery);
            foreach ($params as $key => $value) {
                $countStmt->bindValue($key, $value);
            }
            $countStmt->execute();
            $totalCount = $countStmt->fetch()['total'];
            
            // Get messages
            $query = "SELECT 
                        id,
                        name,
                        email,
                        subject,
                        message,
                        created_at,
                        status,
                        admin_notes
                      FROM contact_messages 
                      " . $whereClause . "
                      ORDER BY created_at DESC
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $messages = [];
            while ($row = $stmt->fetch()) {
                $message = [
                    'id' => (int)$row['id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'subject' => $row['subject'],
                    'message' => $row['message'],
                    'created_at' => $row['created_at'],
                    'status' => $row['status'],
                    'admin_notes' => $row['admin_notes']
                ];
                $messages[] = $message;
            }
            
            $response = [
                'messages' => $messages,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($totalCount / $limit),
                    'total_items' => (int)$totalCount,
                    'items_per_page' => $limit
                ]
            ];
            
            Response::success('Messages retrieved successfully', $response);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function updateMessage() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                Response::error('Missing message ID');
            }
            
            $query = "UPDATE contact_messages SET 
                      status = :status,
                      admin_notes = :admin_notes
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':status', $input['status'] ?? 'read');
            $stmt->bindParam(':admin_notes', $input['admin_notes'] ?? '');
            
            if ($stmt->execute()) {
                Response::success('Message updated successfully');
            } else {
                Response::error('Failed to update message');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function deleteMessage() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                Response::error('Missing message ID');
            }
            
            $query = "DELETE FROM contact_messages WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                Response::success('Message deleted successfully');
            } else {
                Response::error('Failed to delete message');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new ContactAPI();
$api->handleRequest();
?>
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class NewsletterAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch($method) {
            case 'GET':
                $this->getSubscriptions();
                break;
            case 'POST':
                $this->subscribe();
                break;
            case 'DELETE':
                $this->unsubscribe();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function subscribe() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['email'])) {
                Response::error('Email is required');
            }
            
            $email = Utils::sanitizeInput($input['email']);
            
            if (!Utils::validateEmail($email)) {
                Response::error('Invalid email format');
            }
            
            // Check if already subscribed
            $checkQuery = "SELECT id, status FROM newsletter_subscriptions WHERE email = :email";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':email', $email);
            $checkStmt->execute();
            $existing = $checkStmt->fetch();
            
            if ($existing) {
                if ($existing['status'] === 'active') {
                    Response::error('Email is already subscribed');
                } else {
                    // Reactivate subscription
                    $updateQuery = "UPDATE newsletter_subscriptions SET status = 'active', subscribed_at = CURRENT_TIMESTAMP WHERE email = :email";
                    $updateStmt = $this->conn->prepare($updateQuery);
                    $updateStmt->bindParam(':email', $email);
                    
                    if ($updateStmt->execute()) {
                        Response::success('Subscription reactivated successfully');
                    } else {
                        Response::error('Failed to reactivate subscription');
                    }
                    return;
                }
            }
            
            // Create new subscription
            $query = "INSERT INTO newsletter_subscriptions (email, name, verification_token) VALUES (:email, :name, :token)";
            $stmt = $this->conn->prepare($query);
            
            $name = isset($input['name']) ? Utils::sanitizeInput($input['name']) : '';
            $token = Utils::generateToken();
            
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':token', $token);
            
            if ($stmt->execute()) {
                // In a real application, you would send a verification email here
                Response::success('Subscription successful! Please check your email for verification.', [
                    'id' => $this->conn->lastInsertId(),
                    'verification_required' => true
                ]);
            } else {
                Response::error('Failed to subscribe');
            }
            
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                Response::error('Email is already subscribed');
            } else {
                Response::error('Database error: ' . $e->getMessage(), 500);
            }
        }
    }
    
    private function unsubscribe() {
        try {
            $email = $_GET['email'] ?? null;
            $token = $_GET['token'] ?? null;
            
            if (!$email) {
                Response::error('Email is required');
            }
            
            $query = "UPDATE newsletter_subscriptions SET status = 'unsubscribed' WHERE email = :email";
            $params = [':email' => $email];
            
            if ($token) {
                $query .= " AND verification_token = :token";
                $params[':token'] = $token;
            }
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            if ($stmt->execute() && $stmt->rowCount() > 0) {
                Response::success('Unsubscribed successfully');
            } else {
                Response::error('Subscription not found or already unsubscribed');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getSubscriptions() {
        try {
            // This endpoint would typically be protected and only accessible by admins
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
            $status = isset($_GET['status']) ? $_GET['status'] : 'active';
            
            $offset = ($page - 1) * $limit;
            
            $whereClause = "WHERE status = :status";
            $params = [':status' => $status];
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM newsletter_subscriptions " . $whereClause;
            $countStmt = $this->conn->prepare($countQuery);
            foreach ($params as $key => $value) {
                $countStmt->bindValue($key, $value);
            }
            $countStmt->execute();
            $totalCount = $countStmt->fetch()['total'];
            
            // Get subscriptions
            $query = "SELECT 
                        id,
                        email,
                        name,
                        subscribed_at,
                        status,
                        verified
                      FROM newsletter_subscriptions 
                      " . $whereClause . "
                      ORDER BY subscribed_at DESC
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $subscriptions = [];
            while ($row = $stmt->fetch()) {
                $subscription = [
                    'id' => (int)$row['id'],
                    'email' => $row['email'],
                    'name' => $row['name'],
                    'subscribed_at' => $row['subscribed_at'],
                    'status' => $row['status'],
                    'verified' => (bool)$row['verified']
                ];
                $subscriptions[] = $subscription;
            }
            
            $response = [
                'subscriptions' => $subscriptions,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($totalCount / $limit),
                    'total_items' => (int)$totalCount,
                    'items_per_page' => $limit
                ]
            ];
            
            Response::success('Subscriptions retrieved successfully', $response);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new NewsletterAPI();
$api->handleRequest();
?>
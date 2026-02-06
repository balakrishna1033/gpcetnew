<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class TickerAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch($method) {
            case 'GET':
                $this->getTickerItems();
                break;
            case 'POST':
                $this->createTickerItem();
                break;
            case 'PUT':
                $this->updateTickerItem();
                break;
            case 'DELETE':
                $this->deleteTickerItem();
                break;
            default:
                $this->sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }
    }
    
    private function getTickerItems() {
        try {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $active_only = isset($_GET['active_only']) ? $_GET['active_only'] === 'true' : true;
            
            // Build WHERE clause
            $whereClause = $active_only ? "WHERE active = 1" : "";
            
            // Get ticker items
            $query = "SELECT id, text, priority, active, created_at 
                      FROM ticker_items 
                      $whereClause
                      ORDER BY priority DESC, created_at DESC
                      LIMIT :limit";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $ticker_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->sendResponse([
                'success' => true,
                'data' => $ticker_items,
                'count' => count($ticker_items)
            ]);
            
        } catch (Exception $e) {
            $this->sendResponse([
                'success' => false,
                'message' => 'Error fetching ticker items: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function createTickerItem() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['text']) || empty(trim($input['text']))) {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Ticker text is required'
                ], 400);
                return;
            }
            
            $text = trim($input['text']);
            $priority = isset($input['priority']) ? (int)$input['priority'] : 2;
            $active = isset($input['active']) ? (bool)$input['active'] : true;
            
            // Validate text length
            if (strlen($text) > 200) {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Ticker text must be 200 characters or less'
                ], 400);
                return;
            }
            
            $query = "INSERT INTO ticker_items (text, priority, active, created_at) 
                      VALUES (:text, :priority, :active, NOW())";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':text', $text);
            $stmt->bindValue(':priority', $priority, PDO::PARAM_INT);
            $stmt->bindValue(':active', $active, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                $this->sendResponse([
                    'success' => true,
                    'message' => 'Ticker item created successfully',
                    'id' => $this->conn->lastInsertId()
                ]);
            } else {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Failed to create ticker item'
                ], 500);
            }
            
        } catch (Exception $e) {
            $this->sendResponse([
                'success' => false,
                'message' => 'Error creating ticker item: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function updateTickerItem() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['id']) || !isset($input['text'])) {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'ID and text are required'
                ], 400);
                return;
            }
            
            $id = (int)$input['id'];
            $text = trim($input['text']);
            $priority = isset($input['priority']) ? (int)$input['priority'] : 2;
            $active = isset($input['active']) ? (bool)$input['active'] : true;
            
            // Validate text length
            if (strlen($text) > 200) {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Ticker text must be 200 characters or less'
                ], 400);
                return;
            }
            
            $query = "UPDATE ticker_items 
                      SET text = :text, priority = :priority, active = :active, updated_at = NOW()
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':text', $text);
            $stmt->bindValue(':priority', $priority, PDO::PARAM_INT);
            $stmt->bindValue(':active', $active, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                $this->sendResponse([
                    'success' => true,
                    'message' => 'Ticker item updated successfully'
                ]);
            } else {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Failed to update ticker item'
                ], 500);
            }
            
        } catch (Exception $e) {
            $this->sendResponse([
                'success' => false,
                'message' => 'Error updating ticker item: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function deleteTickerItem() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['id'])) {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'ID is required'
                ], 400);
                return;
            }
            
            $id = (int)$input['id'];
            
            $query = "DELETE FROM ticker_items WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $this->sendResponse([
                    'success' => true,
                    'message' => 'Ticker item deleted successfully'
                ]);
            } else {
                $this->sendResponse([
                    'success' => false,
                    'message' => 'Failed to delete ticker item'
                ], 500);
            }
            
        } catch (Exception $e) {
            $this->sendResponse([
                'success' => false,
                'message' => 'Error deleting ticker item: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function sendResponse($data, $status_code = 200) {
        http_response_code($status_code);
        echo json_encode($data);
        exit;
    }
}

// Handle the request
$api = new TickerAPI();
$api->handleRequest();
?>
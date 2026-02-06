<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class BannersAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch($method) {
            case 'GET':
                if (isset($_GET['id'])) {
                    $this->getBannerById($_GET['id']);
                } else {
                    $this->getBanners();
                }
                break;
            case 'POST':
                $this->createBanner();
                break;
            case 'PUT':
                $this->updateBanner();
                break;
            case 'DELETE':
                $this->deleteBanner();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function getBanners() {
        try {
            $activeOnly = isset($_GET['active_only']) ? $_GET['active_only'] === 'true' : false;
            
            $whereClause = $activeOnly ? 'WHERE is_active = 1' : '';
            
            $query = "SELECT 
                        id,
                        title,
                        subtitle,
                        description,
                        image_url,
                        button_text,
                        button_url,
                        display_order,
                        is_active,
                        created_at,
                        updated_at
                      FROM banners 
                      " . $whereClause . "
                      ORDER BY display_order ASC, created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $banners = [];
            while ($row = $stmt->fetch()) {
                $banner = [
                    'id' => (int)$row['id'],
                    'title' => $row['title'],
                    'subtitle' => $row['subtitle'],
                    'description' => $row['description'],
                    'image_url' => $row['image_url'],
                    'button_text' => $row['button_text'],
                    'button_url' => $row['button_url'],
                    'display_order' => (int)$row['display_order'],
                    'is_active' => (bool)$row['is_active'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at']
                ];
                $banners[] = $banner;
            }
            
            Response::success('Banners retrieved successfully', $banners);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getBannerById($id) {
        try {
            $query = "SELECT 
                        id,
                        title,
                        subtitle,
                        description,
                        image_url,
                        button_text,
                        button_url,
                        display_order,
                        is_active,
                        created_at,
                        updated_at
                      FROM banners 
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $row = $stmt->fetch();
            
            if (!$row) {
                Response::error('Banner not found', 404);
            }
            
            $banner = [
                'id' => (int)$row['id'],
                'title' => $row['title'],
                'subtitle' => $row['subtitle'],
                'description' => $row['description'],
                'image_url' => $row['image_url'],
                'button_text' => $row['button_text'],
                'button_url' => $row['button_url'],
                'display_order' => (int)$row['display_order'],
                'is_active' => (bool)$row['is_active'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
            
            Response::success('Banner retrieved successfully', $banner);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function createBanner() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['title']) || !isset($input['image_url'])) {
                Response::error('Missing required fields: title and image_url');
            }
            
            $query = "INSERT INTO banners 
                      (title, subtitle, description, image_url, button_text, button_url, display_order, is_active) 
                      VALUES 
                      (:title, :subtitle, :description, :image_url, :button_text, :button_url, :display_order, :is_active)";
            
            $stmt = $this->conn->prepare($query);
            
            $is_active = isset($input['is_active']) ? (bool)$input['is_active'] : true;
            $display_order = isset($input['display_order']) ? (int)$input['display_order'] : 0;
            
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':subtitle', $input['subtitle'] ?? '');
            $stmt->bindParam(':description', $input['description'] ?? '');
            $stmt->bindParam(':image_url', $input['image_url']);
            $stmt->bindParam(':button_text', $input['button_text'] ?? '');
            $stmt->bindParam(':button_url', $input['button_url'] ?? '');
            $stmt->bindParam(':display_order', $display_order);
            $stmt->bindParam(':is_active', $is_active, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('Banner created successfully', ['id' => $this->conn->lastInsertId()]);
            } else {
                Response::error('Failed to create banner');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function updateBanner() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                Response::error('Missing banner ID');
            }
            
            $query = "UPDATE banners SET 
                      title = :title,
                      subtitle = :subtitle,
                      description = :description,
                      image_url = :image_url,
                      button_text = :button_text,
                      button_url = :button_url,
                      display_order = :display_order,
                      is_active = :is_active,
                      updated_at = CURRENT_TIMESTAMP
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $is_active = isset($input['is_active']) ? (bool)$input['is_active'] : true;
            $display_order = isset($input['display_order']) ? (int)$input['display_order'] : 0;
            
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':subtitle', $input['subtitle'] ?? '');
            $stmt->bindParam(':description', $input['description'] ?? '');
            $stmt->bindParam(':image_url', $input['image_url']);
            $stmt->bindParam(':button_text', $input['button_text'] ?? '');
            $stmt->bindParam(':button_url', $input['button_url'] ?? '');
            $stmt->bindParam(':display_order', $display_order);
            $stmt->bindParam(':is_active', $is_active, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('Banner updated successfully');
            } else {
                Response::error('Failed to update banner');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function deleteBanner() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                Response::error('Missing banner ID');
            }
            
            $query = "DELETE FROM banners WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                Response::success('Banner deleted successfully');
            } else {
                Response::error('Failed to delete banner');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new BannersAPI();
$api->handleRequest();
?>
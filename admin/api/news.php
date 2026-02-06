<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class NewsAPI {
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
                    $this->getNewsById($_GET['id']);
                } else {
                    $this->getNews();
                }
                break;
            case 'POST':
                $this->createNews();
                break;
            case 'PUT':
                $this->updateNews();
                break;
            case 'DELETE':
                $this->deleteNews();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function getNews() {
        try {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : Config::NEWS_PER_PAGE;
            $category = isset($_GET['category']) ? $_GET['category'] : '';
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $featured = isset($_GET['featured']) ? $_GET['featured'] : '';
            $ticker = isset($_GET['ticker']) ? $_GET['ticker'] : '';
            
            $offset = ($page - 1) * $limit;
            
            // Build WHERE clause
            $whereConditions = ["status = 'published'"];
            $params = [];
            
            if (!empty($category) && $category !== 'all') {
                $whereConditions[] = "category = :category";
                $params[':category'] = $category;
            }
            
            if (!empty($search)) {
                $whereConditions[] = "(title LIKE :search OR content LIKE :search OR excerpt LIKE :search)";
                $params[':search'] = '%' . $search . '%';
            }
            
            if ($featured === 'true') {
                $whereConditions[] = "featured = 1";
            }
            
            // For ticker, get recent important news
            if ($ticker === 'true') {
                $whereConditions[] = "(featured = 1 OR category IN ('announcement', 'achievement', 'admission'))";
                $limit = min($limit, 10); // Limit ticker items
            }
            
            $whereClause = implode(' AND ', $whereConditions);
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM news WHERE " . $whereClause;
            $countStmt = $this->conn->prepare($countQuery);
            foreach ($params as $key => $value) {
                $countStmt->bindValue($key, $value);
            }
            $countStmt->execute();
            $totalCount = $countStmt->fetch()['total'];
            
            // Get news items
            $query = "SELECT 
                        id,
                        title,
                        content,
                        excerpt,
                        category,
                        author,
                        image_url,
                        published_date,
                        views,
                        featured,
                        created_at
                      FROM news 
                      WHERE " . $whereClause . "
                      ORDER BY featured DESC, published_date DESC, created_at DESC
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $news = [];
            while ($row = $stmt->fetch()) {
                $newsItem = [
                    'id' => (int)$row['id'],
                    'title' => $row['title'],
                    'content' => $row['content'],
                    'excerpt' => $row['excerpt'] ?: Utils::truncateText($row['content']),
                    'category' => $row['category'],
                    'author' => $row['author'],
                    'image' => $row['image_url'],
                    'date' => $row['published_date'],
                    'views' => (int)$row['views'],
                    'featured' => (bool)$row['featured'],
                    'created_at' => $row['created_at']
                ];
                $news[] = $newsItem;
            }
            
            $response = [
                'news' => $news,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($totalCount / $limit),
                    'total_items' => (int)$totalCount,
                    'items_per_page' => $limit,
                    'has_next' => $page < ceil($totalCount / $limit),
                    'has_prev' => $page > 1
                ]
            ];
            
            Response::success('News retrieved successfully', $response);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function getNewsById($id) {
        try {
            $query = "SELECT 
                        id,
                        title,
                        content,
                        excerpt,
                        category,
                        author,
                        image_url,
                        published_date,
                        views,
                        featured,
                        created_at,
                        updated_at
                      FROM news 
                      WHERE id = :id AND status = 'published'";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $row = $stmt->fetch();
            
            if (!$row) {
                Response::error('News not found', 404);
            }
            
            // Increment view count
            $updateViewQuery = "UPDATE news SET views = views + 1 WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateViewQuery);
            $updateStmt->bindParam(':id', $id);
            $updateStmt->execute();
            
            $newsItem = [
                'id' => (int)$row['id'],
                'title' => $row['title'],
                'content' => $row['content'],
                'excerpt' => $row['excerpt'],
                'category' => $row['category'],
                'author' => $row['author'],
                'image' => $row['image_url'],
                'date' => $row['published_date'],
                'views' => (int)$row['views'] + 1,
                'featured' => (bool)$row['featured'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
            
            Response::success('News retrieved successfully', $newsItem);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function createNews() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['title']) || !isset($input['content'])) {
                Response::error('Missing required fields');
            }
            
            $query = "INSERT INTO news 
                      (title, content, excerpt, category, author, image_url, published_date, status, featured) 
                      VALUES 
                      (:title, :content, :excerpt, :category, :author, :image_url, :published_date, :status, :featured)";
            
            $stmt = $this->conn->prepare($query);
            
            $excerpt = $input['excerpt'] ?? Utils::truncateText($input['content']);
            $publishedDate = $input['published_date'] ?? date('Y-m-d');
            $status = $input['status'] ?? 'draft';
            $featured = isset($input['featured']) ? (bool)$input['featured'] : false;
            
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':content', $input['content']);
            $stmt->bindParam(':excerpt', $excerpt);
            $stmt->bindParam(':category', $input['category'] ?? 'general');
            $stmt->bindParam(':author', $input['author'] ?? 'Admin');
            $stmt->bindParam(':image_url', $input['image_url'] ?? '');
            $stmt->bindParam(':published_date', $publishedDate);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':featured', $featured, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('News created successfully', ['id' => $this->conn->lastInsertId()]);
            } else {
                Response::error('Failed to create news');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function updateNews() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                Response::error('Missing news ID');
            }
            
            $query = "UPDATE news SET 
                      title = :title,
                      content = :content,
                      excerpt = :excerpt,
                      category = :category,
                      author = :author,
                      image_url = :image_url,
                      published_date = :published_date,
                      status = :status,
                      featured = :featured,
                      updated_at = CURRENT_TIMESTAMP
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $excerpt = $input['excerpt'] ?? Utils::truncateText($input['content']);
            $featured = isset($input['featured']) ? (bool)$input['featured'] : false;
            
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':title', $input['title']);
            $stmt->bindParam(':content', $input['content']);
            $stmt->bindParam(':excerpt', $excerpt);
            $stmt->bindParam(':category', $input['category']);
            $stmt->bindParam(':author', $input['author']);
            $stmt->bindParam(':image_url', $input['image_url']);
            $stmt->bindParam(':published_date', $input['published_date']);
            $stmt->bindParam(':status', $input['status']);
            $stmt->bindParam(':featured', $featured, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                Response::success('News updated successfully');
            } else {
                Response::error('Failed to update news');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function deleteNews() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                Response::error('Missing news ID');
            }
            
            $query = "UPDATE news SET status = 'archived' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                Response::success('News deleted successfully');
            } else {
                Response::error('Failed to delete news');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new NewsAPI();
$api->handleRequest();
?>
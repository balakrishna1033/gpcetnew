<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

// Initialize database connection
$database = new Database();
$conn = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'get' && isset($_GET['id'])) {
                // Get single laboratory
                $stmt = $conn->prepare("
                    SELECT l.*, d.name as department_name, f.name as faculty_name 
                    FROM laboratories l 
                    LEFT JOIN departments d ON l.department_id = d.id 
                    LEFT JOIN faculty f ON l.incharge_faculty_id = f.id 
                    WHERE l.id = ?
                ");
                $stmt->execute([$_GET['id']]);
                $laboratory = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($laboratory) {
                    echo json_encode([
                        'success' => true,
                        'laboratory' => $laboratory
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Laboratory not found'
                    ]);
                }
            } elseif ($action === 'by_department' && isset($_GET['department_id'])) {
                // Get laboratories by department
                $stmt = $conn->prepare("
                    SELECT l.*, f.name as faculty_name 
                    FROM laboratories l 
                    LEFT JOIN faculty f ON l.incharge_faculty_id = f.id 
                    WHERE l.department_id = ? AND l.status = 'active' 
                    ORDER BY l.display_order, l.name
                ");
                $stmt->execute([$_GET['department_id']]);
                $laboratories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'success' => true,
                    'laboratories' => $laboratories
                ]);
            } else {
                // Get all laboratories
                $where_conditions = [];
                $params = [];
                
                // Filter by department
                if (isset($_GET['department_id']) && !empty($_GET['department_id'])) {
                    $where_conditions[] = "l.department_id = ?";
                    $params[] = $_GET['department_id'];
                }
                
                // Filter by status
                if (isset($_GET['status']) && !empty($_GET['status'])) {
                    $where_conditions[] = "l.status = ?";
                    $params[] = $_GET['status'];
                } else {
                    // Default to active only for public API
                    $where_conditions[] = "l.status = 'active'";
                }
                
                $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
                
                $stmt = $conn->prepare("
                    SELECT l.*, d.name as department_name, f.name as faculty_name 
                    FROM laboratories l 
                    LEFT JOIN departments d ON l.department_id = d.id 
                    LEFT JOIN faculty f ON l.incharge_faculty_id = f.id 
                    $where_clause 
                    ORDER BY d.name, l.display_order, l.name
                ");
                $stmt->execute($params);
                $laboratories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'success' => true,
                    'laboratories' => $laboratories
                ]);
            }
            break;
            
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            // Validate required fields
            if (empty($input['department_id']) || empty($input['name'])) {
                throw new Exception('Department ID and name are required');
            }
            
            $stmt = $conn->prepare("
                INSERT INTO laboratories (department_id, name, description, equipment, features, capacity, image_url, incharge_faculty_id, display_order, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['department_id'],
                $input['name'],
                $input['description'] ?? null,
                $input['equipment'] ?? null,
                $input['features'] ?? null,
                $input['capacity'] ?? 0,
                $input['image_url'] ?? null,
                $input['incharge_faculty_id'] ?? null,
                $input['display_order'] ?? 0,
                $input['status'] ?? 'active'
            ]);
            
            $laboratory_id = $conn->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Laboratory created successfully',
                'laboratory_id' => $laboratory_id
            ]);
            break;
            
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('Invalid input or missing laboratory ID');
            }
            
            // Validate required fields
            if (empty($input['department_id']) || empty($input['name'])) {
                throw new Exception('Department ID and name are required');
            }
            
            $stmt = $conn->prepare("
                UPDATE laboratories 
                SET department_id = ?, name = ?, description = ?, equipment = ?, features = ?, capacity = ?, image_url = ?, incharge_faculty_id = ?, display_order = ?, status = ? 
                WHERE id = ?
            ");
            
            $stmt->execute([
                $input['department_id'],
                $input['name'],
                $input['description'] ?? null,
                $input['equipment'] ?? null,
                $input['features'] ?? null,
                $input['capacity'] ?? 0,
                $input['image_url'] ?? null,
                $input['incharge_faculty_id'] ?? null,
                $input['display_order'] ?? 0,
                $input['status'] ?? 'active',
                $input['id']
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Laboratory updated successfully'
            ]);
            break;
            
        case 'DELETE':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('Missing laboratory ID');
            }
            
            $stmt = $conn->prepare("DELETE FROM laboratories WHERE id = ?");
            $stmt->execute([$input['id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Laboratory deleted successfully'
            ]);
            break;
            
        default:
            throw new Exception('Method not allowed');
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
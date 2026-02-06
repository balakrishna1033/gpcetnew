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
                // Get single faculty member
                $stmt = $conn->prepare("
                    SELECT f.*, d.name as department_name, d.code as department_code 
                    FROM faculty f 
                    LEFT JOIN departments d ON f.department_id = d.id 
                    WHERE f.id = ?
                ");
                $stmt->execute([$_GET['id']]);
                $faculty = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($faculty) {
                    echo json_encode([
                        'success' => true,
                        'faculty' => $faculty
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Faculty member not found'
                    ]);
                }
            } elseif ($action === 'by_department' && isset($_GET['department_id'])) {
                // Get faculty by department
                $stmt = $conn->prepare("
                    SELECT f.* 
                    FROM faculty f 
                    WHERE f.department_id = ? AND f.status = 'active' 
                    ORDER BY f.is_hod DESC, f.display_order, f.name
                ");
                $stmt->execute([$_GET['department_id']]);
                $faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'success' => true,
                    'faculty' => $faculty
                ]);
            } else {
                // Get all faculty
                $where_conditions = [];
                $params = [];
                
                // Filter by department
                if (isset($_GET['department_id']) && !empty($_GET['department_id'])) {
                    $where_conditions[] = "f.department_id = ?";
                    $params[] = $_GET['department_id'];
                }
                
                // Filter by status
                if (isset($_GET['status']) && !empty($_GET['status'])) {
                    $where_conditions[] = "f.status = ?";
                    $params[] = $_GET['status'];
                } else {
                    // Default to active only for public API
                    $where_conditions[] = "f.status = 'active'";
                }
                
                $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
                
                $stmt = $conn->prepare("
                    SELECT f.*, d.name as department_name, d.code as department_code 
                    FROM faculty f 
                    LEFT JOIN departments d ON f.department_id = d.id 
                    $where_clause 
                    ORDER BY d.name, f.is_hod DESC, f.display_order, f.name
                ");
                $stmt->execute($params);
                $faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'success' => true,
                    'faculty' => $faculty
                ]);
            }
            break;
            
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            // Validate required fields
            if (empty($input['department_id']) || empty($input['name']) || empty($input['designation'])) {
                throw new Exception('Department ID, name, and designation are required');
            }
            
            $stmt = $conn->prepare("
                INSERT INTO faculty (department_id, name, designation, qualification, specialization, experience_years, email, phone, image_url, research_interests, publications, awards, is_hod, display_order, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['department_id'],
                $input['name'],
                $input['designation'],
                $input['qualification'] ?? null,
                $input['specialization'] ?? null,
                $input['experience_years'] ?? 0,
                $input['email'] ?? null,
                $input['phone'] ?? null,
                $input['image_url'] ?? null,
                $input['research_interests'] ?? null,
                $input['publications'] ?? null,
                $input['awards'] ?? null,
                $input['is_hod'] ?? false,
                $input['display_order'] ?? 0,
                $input['status'] ?? 'active'
            ]);
            
            $faculty_id = $conn->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Faculty member created successfully',
                'faculty_id' => $faculty_id
            ]);
            break;
            
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('Invalid input or missing faculty ID');
            }
            
            // Validate required fields
            if (empty($input['department_id']) || empty($input['name']) || empty($input['designation'])) {
                throw new Exception('Department ID, name, and designation are required');
            }
            
            $stmt = $conn->prepare("
                UPDATE faculty 
                SET department_id = ?, name = ?, designation = ?, qualification = ?, specialization = ?, experience_years = ?, email = ?, phone = ?, image_url = ?, research_interests = ?, publications = ?, awards = ?, is_hod = ?, display_order = ?, status = ? 
                WHERE id = ?
            ");
            
            $stmt->execute([
                $input['department_id'],
                $input['name'],
                $input['designation'],
                $input['qualification'] ?? null,
                $input['specialization'] ?? null,
                $input['experience_years'] ?? 0,
                $input['email'] ?? null,
                $input['phone'] ?? null,
                $input['image_url'] ?? null,
                $input['research_interests'] ?? null,
                $input['publications'] ?? null,
                $input['awards'] ?? null,
                $input['is_hod'] ?? false,
                $input['display_order'] ?? 0,
                $input['status'] ?? 'active',
                $input['id']
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Faculty member updated successfully'
            ]);
            break;
            
        case 'DELETE':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('Missing faculty ID');
            }
            
            $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
            $stmt->execute([$input['id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Faculty member deleted successfully'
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
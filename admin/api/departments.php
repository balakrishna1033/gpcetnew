<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

class DepartmentAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch($method) {
            case 'GET':
                $this->getDepartments();
                break;
            case 'POST':
                $this->createDepartment();
                break;
            case 'PUT':
                $this->updateDepartment();
                break;
            case 'DELETE':
                $this->deleteDepartment();
                break;
            default:
                Response::error('Method not allowed', 405);
        }
    }
    
    private function getDepartments() {
        try {
            $query = "SELECT 
                        id,
                        code,
                        name,
                        description,
                        head_name,
                        faculty_count,
                        student_count,
                        image_url,
                        facilities,
                        specializations,
                        achievements,
                        programs,
                        status
                      FROM departments 
                      WHERE status = 'active' 
                      ORDER BY name ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $departments = [];
            while ($row = $stmt->fetch()) {
                $department = [
                    'id' => $row['id'],
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'head' => $row['head_name'],
                    'faculty' => (int)$row['faculty_count'],
                    'students' => (int)$row['student_count'],
                    'image' => $row['image_url'],
                    'facilities' => $row['facilities'] ? explode(',', $row['facilities']) : [],
                    'specializations' => $row['specializations'] ? explode(',', $row['specializations']) : [],
                    'achievements' => $row['achievements'] ? explode(',', $row['achievements']) : [],
                    'programs' => $row['programs'] ? explode(',', $row['programs']) : []
                ];
                $departments[] = $department;
            }
            
            Response::success('Departments retrieved successfully', $departments);
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function createDepartment() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['name']) || !isset($input['code'])) {
                Response::error('Missing required fields');
            }
            
            $query = "INSERT INTO departments 
                      (code, name, description, head_name, faculty_count, student_count, 
                       image_url, facilities, specializations, achievements, programs) 
                      VALUES 
                      (:code, :name, :description, :head_name, :faculty_count, :student_count,
                       :image_url, :facilities, :specializations, :achievements, :programs)";
            
            $stmt = $this->conn->prepare($query);
            
            $facilities = isset($input['facilities']) ? implode(',', $input['facilities']) : '';
            $specializations = isset($input['specializations']) ? implode(',', $input['specializations']) : '';
            $achievements = isset($input['achievements']) ? implode(',', $input['achievements']) : '';
            $programs = isset($input['programs']) ? implode(',', $input['programs']) : '';
            
            $stmt->bindParam(':code', $input['code']);
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':description', $input['description'] ?? '');
            $stmt->bindParam(':head_name', $input['head_name'] ?? '');
            $stmt->bindParam(':faculty_count', $input['faculty_count'] ?? 0);
            $stmt->bindParam(':student_count', $input['student_count'] ?? 0);
            $stmt->bindParam(':image_url', $input['image_url'] ?? '');
            $stmt->bindParam(':facilities', $facilities);
            $stmt->bindParam(':specializations', $specializations);
            $stmt->bindParam(':achievements', $achievements);
            $stmt->bindParam(':programs', $programs);
            
            if ($stmt->execute()) {
                Response::success('Department created successfully', ['id' => $this->conn->lastInsertId()]);
            } else {
                Response::error('Failed to create department');
            }
            
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                Response::error('Department code already exists');
            } else {
                Response::error('Database error: ' . $e->getMessage(), 500);
            }
        }
    }
    
    private function updateDepartment() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                Response::error('Missing department ID');
            }
            
            $query = "UPDATE departments SET 
                      name = :name,
                      description = :description,
                      head_name = :head_name,
                      faculty_count = :faculty_count,
                      student_count = :student_count,
                      image_url = :image_url,
                      facilities = :facilities,
                      specializations = :specializations,
                      achievements = :achievements,
                      programs = :programs,
                      updated_at = CURRENT_TIMESTAMP
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $facilities = isset($input['facilities']) ? implode(',', $input['facilities']) : '';
            $specializations = isset($input['specializations']) ? implode(',', $input['specializations']) : '';
            $achievements = isset($input['achievements']) ? implode(',', $input['achievements']) : '';
            $programs = isset($input['programs']) ? implode(',', $input['programs']) : '';
            
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':description', $input['description'] ?? '');
            $stmt->bindParam(':head_name', $input['head_name'] ?? '');
            $stmt->bindParam(':faculty_count', $input['faculty_count'] ?? 0);
            $stmt->bindParam(':student_count', $input['student_count'] ?? 0);
            $stmt->bindParam(':image_url', $input['image_url'] ?? '');
            $stmt->bindParam(':facilities', $facilities);
            $stmt->bindParam(':specializations', $specializations);
            $stmt->bindParam(':achievements', $achievements);
            $stmt->bindParam(':programs', $programs);
            
            if ($stmt->execute()) {
                Response::success('Department updated successfully');
            } else {
                Response::error('Failed to update department');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
    
    private function deleteDepartment() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                Response::error('Missing department ID');
            }
            
            $query = "UPDATE departments SET status = 'inactive' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                Response::success('Department deleted successfully');
            } else {
                Response::error('Failed to delete department');
            }
            
        } catch(PDOException $e) {
            Response::error('Database error: ' . $e->getMessage(), 500);
        }
    }
}

$api = new DepartmentAPI();
$api->handleRequest();
?>
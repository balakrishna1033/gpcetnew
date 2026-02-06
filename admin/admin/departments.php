<?php
session_start();
require_once '../config/database.php';

// Check authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();

// Handle form submissions
$message = '';
$messageType = '';

if ($_POST) {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create':
                    $query = "INSERT INTO departments (code, name, description, head_name, faculty_count, student_count, 
                              image_url, facilities, specializations, achievements, programs) 
                              VALUES (:code, :name, :description, :head_name, :faculty_count, :student_count,
                              :image_url, :facilities, :specializations, :achievements, :programs)";
                    $stmt = $conn->prepare($query);
                    
                    $facilities = isset($_POST['facilities']) ? implode(',', array_filter($_POST['facilities'])) : '';
                    $specializations = isset($_POST['specializations']) ? implode(',', array_filter($_POST['specializations'])) : '';
                    $achievements = isset($_POST['achievements']) ? implode(',', array_filter($_POST['achievements'])) : '';
                    $programs = isset($_POST['programs']) ? implode(',', array_filter($_POST['programs'])) : '';
                    
                    $stmt->bindParam(':code', $_POST['code']);
                    $stmt->bindParam(':name', $_POST['name']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':head_name', $_POST['head_name']);
                    $stmt->bindParam(':faculty_count', $_POST['faculty_count']);
                    $stmt->bindParam(':student_count', $_POST['student_count']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':facilities', $facilities);
                    $stmt->bindParam(':specializations', $specializations);
                    $stmt->bindParam(':achievements', $achievements);
                    $stmt->bindParam(':programs', $programs);
                    
                    if ($stmt->execute()) {
                        $message = 'Department created successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'update':
                    $query = "UPDATE departments SET name = :name, description = :description, head_name = :head_name,
                              faculty_count = :faculty_count, student_count = :student_count, image_url = :image_url,
                              facilities = :facilities, specializations = :specializations, achievements = :achievements,
                              programs = :programs, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    
                    $facilities = isset($_POST['facilities']) ? implode(',', array_filter($_POST['facilities'])) : '';
                    $specializations = isset($_POST['specializations']) ? implode(',', array_filter($_POST['specializations'])) : '';
                    $achievements = isset($_POST['achievements']) ? implode(',', array_filter($_POST['achievements'])) : '';
                    $programs = isset($_POST['programs']) ? implode(',', array_filter($_POST['programs'])) : '';
                    
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':name', $_POST['name']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':head_name', $_POST['head_name']);
                    $stmt->bindParam(':faculty_count', $_POST['faculty_count']);
                    $stmt->bindParam(':student_count', $_POST['student_count']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':facilities', $facilities);
                    $stmt->bindParam(':specializations', $specializations);
                    $stmt->bindParam(':achievements', $achievements);
                    $stmt->bindParam(':programs', $programs);
                    
                    if ($stmt->execute()) {
                        $message = 'Department updated successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'delete':
                    $query = "UPDATE departments SET status = 'inactive' WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    
                    if ($stmt->execute()) {
                        $message = 'Department deactivated successfully!';
                        $messageType = 'success';
                    }
                    break;
            }
        }
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = 'Error: Department code already exists!';
        } else {
            $message = 'Error: ' . $e->getMessage();
        }
        $messageType = 'error';
    }
}

// Get departments list
$deptQuery = "SELECT * FROM departments WHERE status = 'active' ORDER BY name ASC";
$deptStmt = $conn->prepare($deptQuery);
$deptStmt->execute();
$departmentsList = $deptStmt->fetchAll();

// Get single department for editing
$editDept = null;
if (isset($_GET['edit'])) {
    $editQuery = "SELECT * FROM departments WHERE id = :id";
    $editStmt = $conn->prepare($editQuery);
    $editStmt->bindParam(':id', $_GET['edit']);
    $editStmt->execute();
    $editDept = $editStmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments Management - TechEng College Admin</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="admin-logo">
                <h2>GPCET Admin</h2>
            </div>
            <ul class="admin-nav">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="departments.php" class="active"><i class="fas fa-building"></i> Departments</a></li>
                <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Departments Management</h1>
                <button class="btn btn-primary" onclick="showAddForm()">
                    <i class="fas fa-plus"></i> Add Department
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div id="dept-form" class="admin-section" style="display: <?php echo $editDept ? 'block' : 'none'; ?>">
                <h2><?php echo $editDept ? 'Edit Department' : 'Add Department'; ?></h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $editDept ? 'update' : 'create'; ?>">
                    <?php if ($editDept): ?>
                        <input type="hidden" name="id" value="<?php echo $editDept['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="code">Department Code *</label>
                            <input type="text" id="code" name="code" required maxlength="10" 
                                   value="<?php echo $editDept ? htmlspecialchars($editDept['code']) : ''; ?>"
                                   placeholder="e.g., CSE, MECH, EEE" <?php echo $editDept ? 'readonly' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <label for="name">Department Name *</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo $editDept ? htmlspecialchars($editDept['name']) : ''; ?>"
                                   placeholder="e.g., Computer Science & Engineering">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="4" required><?php echo $editDept ? htmlspecialchars($editDept['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="head_name">Department Head</label>
                            <input type="text" id="head_name" name="head_name" 
                                   value="<?php echo $editDept ? htmlspecialchars($editDept['head_name']) : ''; ?>"
                                   placeholder="Dr. John Smith">
                        </div>
                        <div class="form-group">
                            <label for="image_url">Image URL</label>
                            <input type="url" id="image_url" name="image_url" 
                                   value="<?php echo $editDept ? htmlspecialchars($editDept['image_url']) : ''; ?>"
                                   placeholder="https://example.com/dept-image.jpg">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="faculty_count">Faculty Count</label>
                            <input type="number" id="faculty_count" name="faculty_count" min="0" 
                                   value="<?php echo $editDept ? $editDept['faculty_count'] : '0'; ?>">
                        </div>
                        <div class="form-group">
                            <label for="student_count">Student Count</label>
                            <input type="number" id="student_count" name="student_count" min="0" 
                                   value="<?php echo $editDept ? $editDept['student_count'] : '0'; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Programs Offered</label>
                        <div class="dynamic-list" id="programs-list">
                            <?php 
                            $programs = $editDept && $editDept['programs'] ? explode(',', $editDept['programs']) : [''];
                            foreach ($programs as $index => $program): 
                            ?>
                            <div class="dynamic-item">
                                <input type="text" name="programs[]" value="<?php echo htmlspecialchars(trim($program)); ?>" placeholder="e.g., B.Tech CSE">
                                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem('programs-list', 'programs[]', 'e.g., M.Tech CSE')">Add Program</button>
                    </div>
                    
                    <div class="form-group">
                        <label>Specializations</label>
                        <div class="dynamic-list" id="specializations-list">
                            <?php 
                            $specializations = $editDept && $editDept['specializations'] ? explode(',', $editDept['specializations']) : [''];
                            foreach ($specializations as $index => $specialization): 
                            ?>
                            <div class="dynamic-item">
                                <input type="text" name="specializations[]" value="<?php echo htmlspecialchars(trim($specialization)); ?>" placeholder="e.g., Artificial Intelligence">
                                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem('specializations-list', 'specializations[]', 'e.g., Machine Learning')">Add Specialization</button>
                    </div>
                    
                    <div class="form-group">
                        <label>Facilities</label>
                        <div class="dynamic-list" id="facilities-list">
                            <?php 
                            $facilities = $editDept && $editDept['facilities'] ? explode(',', $editDept['facilities']) : [''];
                            foreach ($facilities as $index => $facility): 
                            ?>
                            <div class="dynamic-item">
                                <input type="text" name="facilities[]" value="<?php echo htmlspecialchars(trim($facility)); ?>" placeholder="e.g., Advanced Computing Lab">
                                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem('facilities-list', 'facilities[]', 'e.g., Research Lab')">Add Facility</button>
                    </div>
                    
                    <div class="form-group">
                        <label>Achievements</label>
                        <div class="dynamic-list" id="achievements-list">
                            <?php 
                            $achievements = $editDept && $editDept['achievements'] ? explode(',', $editDept['achievements']) : [''];
                            foreach ($achievements as $index => $achievement): 
                            ?>
                            <div class="dynamic-item">
                                <input type="text" name="achievements[]" value="<?php echo htmlspecialchars(trim($achievement)); ?>" placeholder="e.g., Top placement record">
                                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem('achievements-list', 'achievements[]', 'e.g., Research excellence award')">Add Achievement</button>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editDept ? 'Update Department' : 'Create Department'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="hideForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Departments List -->
            <div class="admin-section">
                <h2>Departments (<?php echo count($departmentsList); ?>)</h2>
                
                <?php if (empty($departmentsList)): ?>
                    <p>No departments found. <a href="#" onclick="showAddForm()">Create your first department</a>.</p>
                <?php else: ?>
                    <div class="departments-grid">
                        <?php foreach ($departmentsList as $dept): ?>
                        <div class="dept-card">
                            <div class="dept-header">
                                <?php if ($dept['image_url']): ?>
                                    <img src="<?php echo htmlspecialchars($dept['image_url']); ?>" alt="<?php echo htmlspecialchars($dept['name']); ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="dept-placeholder">
                                        <i class="fas fa-building"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="dept-code"><?php echo htmlspecialchars($dept['code']); ?></div>
                            </div>
                            
                            <div class="dept-content">
                                <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                                <p><?php echo htmlspecialchars(Utils::truncateText($dept['description'], 120)); ?></p>
                                
                                <?php if ($dept['head_name']): ?>
                                    <div class="dept-head">
                                        <i class="fas fa-user"></i>
                                        <strong>Head:</strong> <?php echo htmlspecialchars($dept['head_name']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="dept-stats">
                                    <div class="stat">
                                        <i class="fas fa-users"></i>
                                        <span><?php echo $dept['student_count']; ?> Students</span>
                                    </div>
                                    <div class="stat">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                        <span><?php echo $dept['faculty_count']; ?> Faculty</span>
                                    </div>
                                </div>
                                
                                <?php if ($dept['programs']): ?>
                                    <div class="dept-programs">
                                        <strong>Programs:</strong>
                                        <?php 
                                        $programs = explode(',', $dept['programs']);
                                        echo implode(', ', array_slice($programs, 0, 3));
                                        if (count($programs) > 3) echo ' +' . (count($programs) - 3) . ' more';
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="dept-actions">
                                <a href="?edit=<?php echo $dept['id']; ?>" class="btn btn-sm btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to deactivate this department?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $dept['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('dept-form').style.display = 'block';
            document.getElementById('dept-form').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hideForm() {
            document.getElementById('dept-form').style.display = 'none';
            // Clear form if it's add form
            if (!document.querySelector('input[name="id"]')) {
                document.querySelector('.admin-form').reset();
                // Reset dynamic lists
                resetDynamicLists();
            }
        }
        
        function addItem(listId, inputName, placeholder) {
            const list = document.getElementById(listId);
            const div = document.createElement('div');
            div.className = 'dynamic-item';
            div.innerHTML = `
                <input type="text" name="${inputName}" placeholder="${placeholder}">
                <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
            `;
            list.appendChild(div);
        }
        
        function removeItem(button) {
            const item = button.parentElement;
            const list = item.parentElement;
            if (list.children.length > 1) {
                item.remove();
            } else {
                // Keep at least one empty input
                item.querySelector('input').value = '';
            }
        }
        
        function resetDynamicLists() {
            const lists = ['programs-list', 'specializations-list', 'facilities-list', 'achievements-list'];
            lists.forEach(listId => {
                const list = document.getElementById(listId);
                list.innerHTML = `
                    <div class="dynamic-item">
                        <input type="text" name="${listId.replace('-list', '')}[]" placeholder="">
                        <button type="button" class="btn-remove" onclick="removeItem(this)">×</button>
                    </div>
                `;
            });
        }
        
        // Auto-resize textarea
        document.addEventListener('DOMContentLoaded', function() {
            const textareas = document.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = this.scrollHeight + 'px';
                });
            });
        });
    </script>
</body>
</html>
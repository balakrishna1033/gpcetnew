<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add_department':
                    $stmt = $pdo->prepare("INSERT INTO departments (code, name, description, head_name, faculty_count, student_count, image_url, facilities, specializations, achievements, programs, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['code'],
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['head_name'],
                        $_POST['faculty_count'],
                        $_POST['student_count'],
                        $_POST['image_url'],
                        $_POST['facilities'],
                        $_POST['specializations'],
                        $_POST['achievements'],
                        $_POST['programs'],
                        $_POST['status']
                    ]);
                    $success = "Department added successfully!";
                    break;
                    
                case 'update_department':
                    $stmt = $pdo->prepare("UPDATE departments SET code = ?, name = ?, description = ?, head_name = ?, faculty_count = ?, student_count = ?, image_url = ?, facilities = ?, specializations = ?, achievements = ?, programs = ?, status = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['code'],
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['head_name'],
                        $_POST['faculty_count'],
                        $_POST['student_count'],
                        $_POST['image_url'],
                        $_POST['facilities'],
                        $_POST['specializations'],
                        $_POST['achievements'],
                        $_POST['programs'],
                        $_POST['status'],
                        $_POST['id']
                    ]);
                    $success = "Department updated successfully!";
                    break;
                    
                case 'delete_department':
                    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    $success = "Department deleted successfully!";
                    break;
                    
                case 'add_vision_mission':
                    $stmt = $pdo->prepare("INSERT INTO department_vision_mission (department_id, vision, mission) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE vision = VALUES(vision), mission = VALUES(mission)");
                    $stmt->execute([
                        $_POST['department_id'],
                        $_POST['vision'],
                        $_POST['mission']
                    ]);
                    $success = "Vision & Mission updated successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch departments
$stmt = $pdo->query("SELECT * FROM departments ORDER BY code");
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch vision & mission data
$stmt = $pdo->query("SELECT dvm.*, d.name as dept_name FROM department_vision_mission dvm JOIN departments d ON dvm.department_id = d.id ORDER BY d.code");
$vision_missions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Departments - Admin Panel</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <h2>GPCET Admin</h2>
            </div>
            <nav class="admin-nav">
                <ul>
                    <li><a href="index.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
                    <li><a href="manage-departments.php" class="active"><i class="fas fa-building"></i> Departments</a></li>
                    <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                    <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                    <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                    <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                    <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                    <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Manage Departments</h1>
                <div class="admin-user">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                </div>
            </div>

            <div class="admin-content">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Tabs -->
                <div class="admin-tabs">
                    <button class="tab-btn active" data-tab="departments">Departments</button>
                    <button class="tab-btn" data-tab="vision-mission">Vision & Mission</button>
                </div>

                <!-- Departments Tab -->
                <div id="departments" class="tab-content active">
                    <div class="admin-actions">
                        <button class="btn btn-primary" onclick="openModal('addDepartmentModal')">
                            <i class="fas fa-plus"></i> Add Department
                        </button>
                    </div>

                    <div class="admin-table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Head</th>
                                    <th>Faculty</th>
                                    <th>Students</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $dept): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($dept['code']); ?></td>
                                    <td><?php echo htmlspecialchars($dept['name']); ?></td>
                                    <td><?php echo htmlspecialchars($dept['head_name']); ?></td>
                                    <td><?php echo $dept['faculty_count']; ?></td>
                                    <td><?php echo $dept['student_count']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $dept['status']; ?>">
                                            <?php echo ucfirst($dept['status']); ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <button class="btn btn-sm btn-secondary" onclick="editDepartment(<?php echo htmlspecialchars(json_encode($dept)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteDepartment(<?php echo $dept['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vision & Mission Tab -->
                <div id="vision-mission" class="tab-content">
                    <div class="admin-actions">
                        <button class="btn btn-primary" onclick="openModal('addVisionMissionModal')">
                            <i class="fas fa-plus"></i> Add Vision & Mission
                        </button>
                    </div>

                    <div class="vision-mission-grid">
                        <?php foreach ($vision_missions as $vm): ?>
                        <div class="vision-mission-card">
                            <h3><?php echo htmlspecialchars($vm['dept_name']); ?></h3>
                            <div class="vm-content">
                                <div class="vm-section">
                                    <h4><i class="fas fa-eye"></i> Vision</h4>
                                    <p><?php echo htmlspecialchars($vm['vision']); ?></p>
                                </div>
                                <div class="vm-section">
                                    <h4><i class="fas fa-bullseye"></i> Mission</h4>
                                    <p><?php echo htmlspecialchars($vm['mission']); ?></p>
                                </div>
                            </div>
                            <div class="vm-actions">
                                <button class="btn btn-sm btn-secondary" onclick="editVisionMission(<?php echo htmlspecialchars(json_encode($vm)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Department Modal -->
    <div id="addDepartmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Department</h3>
                <span class="close" onclick="closeModal('addDepartmentModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="add_department">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="code">Department Code *</label>
                        <input type="text" id="code" name="code" required maxlength="10">
                    </div>
                    <div class="form-group">
                        <label for="name">Department Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="head_name">Head of Department</label>
                        <input type="text" id="head_name" name="head_name">
                    </div>
                    <div class="form-group">
                        <label for="faculty_count">Faculty Count</label>
                        <input type="number" id="faculty_count" name="faculty_count" value="0">
                    </div>
                    <div class="form-group">
                        <label for="student_count">Student Count</label>
                        <input type="number" id="student_count" name="student_count" value="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" id="image_url" name="image_url">
                </div>
                
                <div class="form-group">
                    <label for="facilities">Facilities (comma-separated)</label>
                    <textarea id="facilities" name="facilities" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="specializations">Specializations (comma-separated)</label>
                    <textarea id="specializations" name="specializations" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="achievements">Achievements</label>
                    <textarea id="achievements" name="achievements" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="programs">Programs Offered</label>
                    <textarea id="programs" name="programs" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addDepartmentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Department</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Department Modal -->
    <div id="editDepartmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Department</h3>
                <span class="close" onclick="closeModal('editDepartmentModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="update_department">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_code">Department Code *</label>
                        <input type="text" id="edit_code" name="code" required maxlength="10">
                    </div>
                    <div class="form-group">
                        <label for="edit_name">Department Name *</label>
                        <input type="text" id="edit_name" name="name" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description *</label>
                    <textarea id="edit_description" name="description" required rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_head_name">Head of Department</label>
                        <input type="text" id="edit_head_name" name="head_name">
                    </div>
                    <div class="form-group">
                        <label for="edit_faculty_count">Faculty Count</label>
                        <input type="number" id="edit_faculty_count" name="faculty_count" value="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_student_count">Student Count</label>
                        <input type="number" id="edit_student_count" name="student_count" value="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_image_url">Image URL</label>
                    <input type="url" id="edit_image_url" name="image_url">
                </div>
                
                <div class="form-group">
                    <label for="edit_facilities">Facilities (comma-separated)</label>
                    <textarea id="edit_facilities" name="facilities" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_specializations">Specializations (comma-separated)</label>
                    <textarea id="edit_specializations" name="specializations" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_achievements">Achievements</label>
                    <textarea id="edit_achievements" name="achievements" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_programs">Programs Offered</label>
                    <textarea id="edit_programs" name="programs" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editDepartmentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Department</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Vision & Mission Modal -->
    <div id="addVisionMissionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add/Edit Vision & Mission</h3>
                <span class="close" onclick="closeModal('addVisionMissionModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="add_vision_mission">
                
                <div class="form-group">
                    <label for="vm_department_id">Department *</label>
                    <select id="vm_department_id" name="department_id" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="vm_vision">Vision *</label>
                    <textarea id="vm_vision" name="vision" required rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="vm_mission">Mission *</label>
                    <textarea id="vm_mission" name="mission" required rows="4"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addVisionMissionModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Vision & Mission</button>
                </div>
            </form>
        </div>
    </div>

    <script src="admin-script.js"></script>
    <script>
        function editDepartment(dept) {
            document.getElementById('edit_id').value = dept.id;
            document.getElementById('edit_code').value = dept.code;
            document.getElementById('edit_name').value = dept.name;
            document.getElementById('edit_description').value = dept.description;
            document.getElementById('edit_head_name').value = dept.head_name || '';
            document.getElementById('edit_faculty_count').value = dept.faculty_count;
            document.getElementById('edit_student_count').value = dept.student_count;
            document.getElementById('edit_image_url').value = dept.image_url || '';
            document.getElementById('edit_facilities').value = dept.facilities || '';
            document.getElementById('edit_specializations').value = dept.specializations || '';
            document.getElementById('edit_achievements').value = dept.achievements || '';
            document.getElementById('edit_programs').value = dept.programs || '';
            document.getElementById('edit_status').value = dept.status;
            
            openModal('editDepartmentModal');
        }

        function deleteDepartment(id) {
            if (confirm('Are you sure you want to delete this department? This will also delete all related faculty and laboratory data.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete_department">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function editVisionMission(vm) {
            document.getElementById('vm_department_id').value = vm.department_id;
            document.getElementById('vm_vision').value = vm.vision;
            document.getElementById('vm_mission').value = vm.mission;
            
            openModal('addVisionMissionModal');
        }

        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.getAttribute('data-tab');
                
                // Remove active class from all tabs and content
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and corresponding content
                btn.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
    </script>
</body>
</html>
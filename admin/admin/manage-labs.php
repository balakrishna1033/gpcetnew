<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Initialize database connection
$database = new Database();
$conn = $database->getConnection();

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add_lab':
                    $stmt = $conn->prepare("INSERT INTO laboratories (department_id, name, description, equipment, features, capacity, image_url, incharge_faculty_id, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['department_id'],
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['equipment'],
                        $_POST['features'],
                        $_POST['capacity'],
                        $_POST['image_url'],
                        $_POST['incharge_faculty_id'] ?: null,
                        $_POST['display_order'],
                        $_POST['status']
                    ]);
                    $success = "Laboratory added successfully!";
                    break;
                    
                case 'update_lab':
                    $stmt = $conn->prepare("UPDATE laboratories SET department_id = ?, name = ?, description = ?, equipment = ?, features = ?, capacity = ?, image_url = ?, incharge_faculty_id = ?, display_order = ?, status = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['department_id'],
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['equipment'],
                        $_POST['features'],
                        $_POST['capacity'],
                        $_POST['image_url'],
                        $_POST['incharge_faculty_id'] ?: null,
                        $_POST['display_order'],
                        $_POST['status'],
                        $_POST['id']
                    ]);
                    $success = "Laboratory updated successfully!";
                    break;
                    
                case 'delete_lab':
                    $stmt = $conn->prepare("DELETE FROM laboratories WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    $success = "Laboratory deleted successfully!";
                    break;
                    
                case 'toggle_status':
                    $stmt = $conn->prepare("UPDATE laboratories SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    $success = "Laboratory status updated successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Get filter parameters
$department_filter = $_GET['department'] ?? '';
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query with filters
$where_conditions = [];
$params = [];

if (!empty($department_filter)) {
    $where_conditions[] = "l.department_id = ?";
    $params[] = $department_filter;
}

if (!empty($status_filter)) {
    $where_conditions[] = "l.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $where_conditions[] = "(l.name LIKE ? OR l.description LIKE ? OR l.equipment LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get laboratories with department and faculty information
$query = "SELECT l.*, d.name as department_name, f.name as faculty_name 
          FROM laboratories l 
          LEFT JOIN departments d ON l.department_id = d.id 
          LEFT JOIN faculty f ON l.incharge_faculty_id = f.id 
          $where_clause 
          ORDER BY d.name, l.display_order, l.name";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$laboratories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get departments for dropdown
$dept_stmt = $conn->query("SELECT id, name FROM departments WHERE status = 'active' ORDER BY name");
$departments = $dept_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get faculty for dropdown
$faculty_stmt = $conn->query("SELECT id, name, department_id FROM faculty WHERE status = 'active' ORDER BY name");
$faculty = $faculty_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get laboratory for editing if edit_id is provided
$edit_lab = null;
if (isset($_GET['edit_id'])) {
    $edit_stmt = $conn->prepare("SELECT * FROM laboratories WHERE id = ?");
    $edit_stmt->execute([$_GET['edit_id']]);
    $edit_lab = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Laboratories - GPCET Admin</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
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
                    <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                    <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                    <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                    <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                    <li><a href="departments.php"><i class="fas fa-building"></i> Departments</a></li>
                    <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                    <li class="active"><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                </ul>
            </nav>
            <div class="admin-user">
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-flask"></i> Manage Laboratories</h1>
                <button class="btn btn-primary" onclick="showAddForm()">
                    <i class="fas fa-plus"></i> Add New Laboratory
                </button>
            </div>

            <!-- Success/Error Messages -->
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="filters-section">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="department">Department:</label>
                        <select name="department" id="department">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo $department_filter == $dept['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="status">Status:</label>
                        <select name="status" id="status">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="search">Search:</label>
                        <input type="text" name="search" id="search" placeholder="Search laboratories..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="manage-labs.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Laboratories Table -->
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Capacity</th>
                            <th>In-charge Faculty</th>
                            <th>Status</th>
                            <th>Display Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laboratories)): ?>
                            <tr>
                                <td colspan="8" class="text-center">No laboratories found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($laboratories as $lab): ?>
                                <tr>
                                    <td><?php echo $lab['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($lab['name']); ?></strong>
                                        <?php if ($lab['description']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($lab['description'], 0, 100)) . (strlen($lab['description']) > 100 ? '...' : ''); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($lab['department_name']); ?></td>
                                    <td><?php echo $lab['capacity'] ?: 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($lab['faculty_name'] ?: 'Not Assigned'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $lab['status']; ?>">
                                            <?php echo ucfirst($lab['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $lab['display_order']; ?></td>
                                    <td class="actions">
                                        <button class="btn btn-sm btn-info" onclick="viewLab(<?php echo $lab['id']; ?>)" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="?edit_id=<?php echo $lab['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to toggle the status?')">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="<?php echo $lab['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-secondary" title="Toggle Status">
                                                <i class="fas fa-toggle-<?php echo $lab['status'] === 'active' ? 'on' : 'off'; ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this laboratory?')">
                                            <input type="hidden" name="action" value="delete_lab">
                                            <input type="hidden" name="id" value="<?php echo $lab['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add/Edit Laboratory Modal -->
    <div id="labModal" class="modal" style="display: <?php echo $edit_lab ? 'block' : 'none'; ?>;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle"><?php echo $edit_lab ? 'Edit Laboratory' : 'Add New Laboratory'; ?></h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" id="labForm">
                <input type="hidden" name="action" value="<?php echo $edit_lab ? 'update_lab' : 'add_lab'; ?>">
                <?php if ($edit_lab): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_lab['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="department_id">Department *</label>
                        <select name="department_id" id="department_id" required onchange="loadFaculty()">
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo ($edit_lab && $edit_lab['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Laboratory Name *</label>
                        <input type="text" name="name" id="name" required value="<?php echo $edit_lab ? htmlspecialchars($edit_lab['name']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="4"><?php echo $edit_lab ? htmlspecialchars($edit_lab['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="equipment">Equipment List</label>
                    <textarea name="equipment" id="equipment" rows="4" placeholder="List the equipment available in this laboratory..."><?php echo $edit_lab ? htmlspecialchars($edit_lab['equipment']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="features">Features</label>
                    <textarea name="features" id="features" rows="3" placeholder="Key features of this laboratory..."><?php echo $edit_lab ? htmlspecialchars($edit_lab['features']) : ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number" name="capacity" id="capacity" min="0" value="<?php echo $edit_lab ? $edit_lab['capacity'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="incharge_faculty_id">In-charge Faculty</label>
                        <select name="incharge_faculty_id" id="incharge_faculty_id">
                            <option value="">Select Faculty</option>
                            <?php foreach ($faculty as $fac): ?>
                                <option value="<?php echo $fac['id']; ?>" data-department="<?php echo $fac['department_id']; ?>" <?php echo ($edit_lab && $edit_lab['incharge_faculty_id'] == $fac['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($fac['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input type="url" name="image_url" id="image_url" value="<?php echo $edit_lab ? htmlspecialchars($edit_lab['image_url']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" name="display_order" id="display_order" min="0" value="<?php echo $edit_lab ? $edit_lab['display_order'] : '0'; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" required>
                        <option value="active" <?php echo ($edit_lab && $edit_lab['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($edit_lab && $edit_lab['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $edit_lab ? 'Update Laboratory' : 'Add Laboratory'; ?>
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Laboratory Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Laboratory Details</h2>
                <span class="close" onclick="closeViewModal()">&times;</span>
            </div>
            <div id="viewContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>

    <script src="admin-script.js"></script>
    <script src="lab-management.js"></script>
    <script>
        // CKEditor initialization
        let descriptionEditor, equipmentEditor, featuresEditor;
        
        ClassicEditor
            .create(document.querySelector('#description'))
            .then(editor => {
                descriptionEditor = editor;
            })
            .catch(error => {
                console.error(error);
            });
            
        ClassicEditor
            .create(document.querySelector('#equipment'))
            .then(editor => {
                equipmentEditor = editor;
            })
            .catch(error => {
                console.error(error);
            });
            
        ClassicEditor
            .create(document.querySelector('#features'))
            .then(editor => {
                featuresEditor = editor;
            })
            .catch(error => {
                console.error(error);
            });

        function showAddForm() {
            document.getElementById('modalTitle').textContent = 'Add New Laboratory';
            document.querySelector('input[name="action"]').value = 'add_lab';
            document.getElementById('labForm').reset();
            if (descriptionEditor) descriptionEditor.setData('');
            if (equipmentEditor) equipmentEditor.setData('');
            if (featuresEditor) featuresEditor.setData('');
            document.getElementById('labModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('labModal').style.display = 'none';
            // Clear URL parameters
            if (window.location.search.includes('edit_id')) {
                window.location.href = 'manage-labs.php';
            }
        }

        function closeViewModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        function loadFaculty() {
            const departmentId = document.getElementById('department_id').value;
            const facultySelect = document.getElementById('incharge_faculty_id');
            const facultyOptions = facultySelect.querySelectorAll('option[data-department]');
            
            // Reset faculty selection
            facultySelect.value = '';
            
            // Show/hide faculty options based on selected department
            facultyOptions.forEach(option => {
                if (!departmentId || option.dataset.department === departmentId) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        }

        function viewLab(id) {
            fetch(`../api/laboratories.php?action=get&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const lab = data.laboratory;
                        const content = `
                            <div class="lab-details">
                                <div class="detail-row">
                                    <strong>Name:</strong> ${lab.name}
                                </div>
                                <div class="detail-row">
                                    <strong>Department:</strong> ${lab.department_name}
                                </div>
                                <div class="detail-row">
                                    <strong>Description:</strong> 
                                    <div class="detail-content">${lab.description || 'No description available'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Equipment:</strong> 
                                    <div class="detail-content">${lab.equipment || 'No equipment listed'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Features:</strong> 
                                    <div class="detail-content">${lab.features || 'No features listed'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Capacity:</strong> ${lab.capacity || 'Not specified'}
                                </div>
                                <div class="detail-row">
                                    <strong>In-charge Faculty:</strong> ${lab.faculty_name || 'Not assigned'}
                                </div>
                                <div class="detail-row">
                                    <strong>Status:</strong> <span class="status-badge status-${lab.status}">${lab.status}</span>
                                </div>
                                ${lab.image_url ? `<div class="detail-row"><strong>Image:</strong><br><img src="${lab.image_url}" alt="${lab.name}" style="max-width: 300px; height: auto;"></div>` : ''}
                            </div>
                        `;
                        document.getElementById('viewContent').innerHTML = content;
                        document.getElementById('viewModal').style.display = 'block';
                    } else {
                        alert('Error loading laboratory details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading laboratory details');
                });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const labModal = document.getElementById('labModal');
            const viewModal = document.getElementById('viewModal');
            if (event.target === labModal) {
                closeModal();
            }
            if (event.target === viewModal) {
                closeViewModal();
            }
        }

        // Initialize faculty filter on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadFaculty();
        });
    </script>
</body>
</html>
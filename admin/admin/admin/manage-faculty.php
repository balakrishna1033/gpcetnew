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

// Get filter parameters
$department_filter = $_GET['department'] ?? '';
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add_faculty':
                    $stmt = $conn->prepare("INSERT INTO faculty (department_id, name, designation, qualification, specialization, experience_years, email, phone, image_url, research_interests, publications, awards, is_hod, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['department_id'],
                        $_POST['name'],
                        $_POST['designation'],
                        $_POST['qualification'],
                        $_POST['specialization'],
                        $_POST['experience_years'],
                        $_POST['email'],
                        $_POST['phone'],
                        $_POST['image_url'],
                        $_POST['research_interests'],
                        $_POST['publications'],
                        $_POST['awards'],
                        isset($_POST['is_hod']) ? 1 : 0,
                        $_POST['display_order'],
                        $_POST['status']
                    ]);
                    $success = "Faculty member added successfully!";
                    break;
                    
                case 'update_faculty':
                    $stmt = $conn->prepare("UPDATE faculty SET department_id = ?, name = ?, designation = ?, qualification = ?, specialization = ?, experience_years = ?, email = ?, phone = ?, image_url = ?, research_interests = ?, publications = ?, awards = ?, is_hod = ?, display_order = ?, status = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['department_id'],
                        $_POST['name'],
                        $_POST['designation'],
                        $_POST['qualification'],
                        $_POST['specialization'],
                        $_POST['experience_years'],
                        $_POST['email'],
                        $_POST['phone'],
                        $_POST['image_url'],
                        $_POST['research_interests'],
                        $_POST['publications'],
                        $_POST['awards'],
                        isset($_POST['is_hod']) ? 1 : 0,
                        $_POST['display_order'],
                        $_POST['status'],
                        $_POST['id']
                    ]);
                    $success = "Faculty member updated successfully!";
                    break;
                    
                case 'delete_faculty':
                    $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    $success = "Faculty member deleted successfully!";
                    break;
                    
                case 'toggle_status':
                    $stmt = $conn->prepare("UPDATE faculty SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    $success = "Faculty status updated successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Build query with filters
$where_conditions = [];
$params = [];

if (!empty($department_filter)) {
    $where_conditions[] = "f.department_id = ?";
    $params[] = $department_filter;
}

if (!empty($status_filter)) {
    $where_conditions[] = "f.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $where_conditions[] = "(f.name LIKE ? OR f.designation LIKE ? OR f.qualification LIKE ? OR f.specialization LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Fetch departments for dropdown
$dept_stmt = $conn->query("SELECT id, name, code FROM departments WHERE status = 'active' ORDER BY code");
$departments = $dept_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch faculty with department info and filters
$query = "SELECT f.*, d.name as dept_name, d.code as dept_code 
          FROM faculty f 
          LEFT JOIN departments d ON f.department_id = d.id 
          $where_clause 
          ORDER BY d.code, f.is_hod DESC, f.display_order ASC, f.name";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get faculty for editing if edit_id is provided
$edit_faculty = null;
if (isset($_GET['edit_id'])) {
    $edit_stmt = $conn->prepare("SELECT * FROM faculty WHERE id = ?");
    $edit_stmt->execute([$_GET['edit_id']]);
    $edit_faculty = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Faculty - Admin Panel</title>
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
                    <li><a href="manage-departments.php"><i class="fas fa-building"></i> Departments</a></li>
                    <li><a href="manage-faculty.php" class="active"><i class="fas fa-users"></i> Faculty</a></li>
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
                <h1>Manage Faculty</h1>
                <div class="admin-user">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                </div>
            </div>

            <div class="admin-content">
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
                <div class="faculty-filters">
                    <form method="GET" class="filters-form">
                        <div class="form-group">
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
                        
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select name="status" id="status">
                                <option value="">All Status</option>
                                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="search">Search:</label>
                            <input type="text" name="search" id="search" placeholder="Search faculty..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="manage-faculty.php" class="btn btn-outline">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>

                <div class="admin-actions">
                    <button class="btn btn-primary" onclick="showAddForm()">
                        <i class="fas fa-plus"></i> Add Faculty Member
                    </button>
                </div>

                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Qualification</th>
                                <th>Experience</th>
                                <th>HOD</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($faculty)): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No faculty members found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($faculty as $member): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=50&h=50&fit=crop&crop=face'); ?>" 
                                             alt="<?php echo htmlspecialchars($member['name']); ?>" 
                                             class="faculty-thumb">
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['name']); ?></strong>
                                        <?php if ($member['email']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($member['email']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="dept-badge"><?php echo htmlspecialchars($member['dept_code']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['designation']); ?></td>
                                    <td><?php echo htmlspecialchars($member['qualification']); ?></td>
                                    <td><?php echo $member['experience_years']; ?> years</td>
                                    <td>
                                        <?php if ($member['is_hod']): ?>
                                            <span class="status-badge status-active">Yes</span>
                                        <?php else: ?>
                                            <span class="status-badge status-inactive">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $member['status']; ?>">
                                            <?php echo ucfirst($member['status']); ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <button class="btn btn-sm btn-info" onclick="viewFaculty(<?php echo $member['id']; ?>)" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="?edit_id=<?php echo $member['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to toggle the status?')">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-secondary" title="Toggle Status">
                                                <i class="fas fa-toggle-<?php echo $member['status'] === 'active' ? 'on' : 'off'; ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this faculty member?')">
                                            <input type="hidden" name="action" value="delete_faculty">
                                            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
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
            </div>
        </main>
    </div>

    <!-- Add Faculty Modal -->
    <div id="addFacultyModal" class="modal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3>Add Faculty Member</h3>
                <span class="close" onclick="closeModal('addFacultyModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="add_faculty">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="department_id">Department *</label>
                        <select id="department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="designation">Designation *</label>
                        <input type="text" id="designation" name="designation" required>
                    </div>
                    <div class="form-group">
                        <label for="qualification">Qualification</label>
                        <input type="text" id="qualification" name="qualification">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <textarea id="specialization" name="specialization" rows="2"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="experience_years">Experience (Years)</label>
                        <input type="number" id="experience_years" name="experience_years" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image_url">Photo URL</label>
                    <input type="url" id="image_url" name="image_url">
                </div>
                
                <div class="form-group">
                    <label for="research_interests">Research Interests</label>
                    <textarea id="research_interests" name="research_interests" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="publications">Publications</label>
                    <textarea id="publications" name="publications" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="awards">Awards & Recognition</label>
                    <textarea id="awards" name="awards" rows="2"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" id="display_order" name="display_order" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="is_hod" name="is_hod">
                            Head of Department
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addFacultyModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Faculty Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Faculty Modal -->
    <div id="editFacultyModal" class="modal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3>Edit Faculty Member</h3>
                <span class="close" onclick="closeModal('editFacultyModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="update_faculty">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_department_id">Department *</label>
                        <select id="edit_department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_name">Full Name *</label>
                        <input type="text" id="edit_name" name="name" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_designation">Designation *</label>
                        <input type="text" id="edit_designation" name="designation" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_qualification">Qualification</label>
                        <input type="text" id="edit_qualification" name="qualification">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_specialization">Specialization</label>
                    <textarea id="edit_specialization" name="specialization" rows="2"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_experience_years">Experience (Years)</label>
                        <input type="number" id="edit_experience_years" name="experience_years" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email</label>
                        <input type="email" id="edit_email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="edit_phone">Phone</label>
                        <input type="tel" id="edit_phone" name="phone">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_image_url">Photo URL</label>
                    <input type="url" id="edit_image_url" name="image_url">
                </div>
                
                <div class="form-group">
                    <label for="edit_research_interests">Research Interests</label>
                    <textarea id="edit_research_interests" name="research_interests" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_publications">Publications</label>
                    <textarea id="edit_publications" name="publications" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_awards">Awards & Recognition</label>
                    <textarea id="edit_awards" name="awards" rows="2"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_display_order">Display Order</label>
                        <input type="number" id="edit_display_order" name="display_order" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_status">Status</label>
                        <select id="edit_status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="edit_is_hod" name="is_hod">
                            Head of Department
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editFacultyModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Faculty Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Faculty Modal -->
    <div id="viewFacultyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Faculty Details</h3>
                <span class="close" onclick="closeModal('viewFacultyModal')">&times;</span>
            </div>
            <div id="viewFacultyContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>

    <script src="admin-script.js"></script>
    <script>
        function showAddForm() {
            document.getElementById('addFacultyModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function viewFaculty(id) {
            fetch(`../api/faculty.php?action=get&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const faculty = data.faculty;
                        const content = `
                            <div class="faculty-details">
                                <div class="detail-row">
                                    <strong>Name:</strong> ${faculty.name}
                                </div>
                                <div class="detail-row">
                                    <strong>Department:</strong> ${faculty.department_name}
                                </div>
                                <div class="detail-row">
                                    <strong>Designation:</strong> ${faculty.designation}
                                </div>
                                <div class="detail-row">
                                    <strong>Qualification:</strong> ${faculty.qualification || 'Not specified'}
                                </div>
                                <div class="detail-row">
                                    <strong>Specialization:</strong> 
                                    <div class="detail-content">${faculty.specialization || 'Not specified'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Experience:</strong> ${faculty.experience_years} years
                                </div>
                                <div class="detail-row">
                                    <strong>Email:</strong> ${faculty.email || 'Not provided'}
                                </div>
                                <div class="detail-row">
                                    <strong>Phone:</strong> ${faculty.phone || 'Not provided'}
                                </div>
                                <div class="detail-row">
                                    <strong>Research Interests:</strong> 
                                    <div class="detail-content">${faculty.research_interests || 'Not specified'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Publications:</strong> 
                                    <div class="detail-content">${faculty.publications || 'Not specified'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Awards:</strong> 
                                    <div class="detail-content">${faculty.awards || 'Not specified'}</div>
                                </div>
                                <div class="detail-row">
                                    <strong>Head of Department:</strong> ${faculty.is_hod ? 'Yes' : 'No'}
                                </div>
                                <div class="detail-row">
                                    <strong>Status:</strong> <span class="status-badge status-${faculty.status}">${faculty.status}</span>
                                </div>
                                ${faculty.image_url ? `<div class="detail-row"><strong>Photo:</strong><br><img src="${faculty.image_url}" alt="${faculty.name}" style="max-width: 200px; height: auto; border-radius: 8px;"></div>` : ''}
                            </div>
                        `;
                        document.getElementById('viewFacultyContent').innerHTML = content;
                        document.getElementById('viewFacultyModal').style.display = 'block';
                    } else {
                        alert('Error loading faculty details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading faculty details');
                });
        }

        function editFaculty(faculty) {
            document.getElementById('edit_id').value = faculty.id;
            document.getElementById('edit_department_id').value = faculty.department_id;
            document.getElementById('edit_name').value = faculty.name;
            document.getElementById('edit_designation').value = faculty.designation;
            document.getElementById('edit_qualification').value = faculty.qualification || '';
            document.getElementById('edit_specialization').value = faculty.specialization || '';
            document.getElementById('edit_experience_years').value = faculty.experience_years;
            document.getElementById('edit_email').value = faculty.email || '';
            document.getElementById('edit_phone').value = faculty.phone || '';
            document.getElementById('edit_image_url').value = faculty.image_url || '';
            document.getElementById('edit_research_interests').value = faculty.research_interests || '';
            document.getElementById('edit_publications').value = faculty.publications || '';
            document.getElementById('edit_awards').value = faculty.awards || '';
            document.getElementById('edit_display_order').value = faculty.display_order;
            document.getElementById('edit_status').value = faculty.status;
            document.getElementById('edit_is_hod').checked = faculty.is_hod == 1;
            
            openModal('editFacultyModal');
        }

        function deleteFaculty(id) {
            if (confirm('Are you sure you want to delete this faculty member?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete_faculty">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Initialize edit form if edit_id is provided
        <?php if ($edit_faculty): ?>
            document.addEventListener('DOMContentLoaded', function() {
                editFaculty(<?php echo json_encode($edit_faculty); ?>);
            });
        <?php endif; ?>
    </script>
    </script>
</body>
</html>
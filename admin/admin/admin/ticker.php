<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$success_message = '';
$error_message = '';

// Check if ticker_items table exists and create it if it doesn't
try {
    $stmt = $conn->query("SHOW TABLES LIKE 'ticker_items'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        // Create the ticker_items table
        $createTable = "
        CREATE TABLE ticker_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            text VARCHAR(200) NOT NULL,
            priority INT DEFAULT 2,
            active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $conn->exec($createTable);
        
        // Insert sample data
        $sampleData = [
            ['🎓 Admissions open for Academic Year 2024-25 - Apply Now!', 4, 1],
            ['🏆 GPCET students win National Level Technical Competition', 3, 1],
            ['📚 New Research Lab inaugurated in Computer Science Department', 2, 1],
            ['🌟 Placement Drive 2024 - 95% students placed in top companies', 3, 1]
        ];
        
        $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
        foreach ($sampleData as $data) {
            $stmt->execute($data);
        }
        
        $success_message = "Ticker system initialized successfully with sample data!";
    }
} catch (PDOException $e) {
    $error_message = "Database setup error: " . $e->getMessage();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add_ticker':
                    $text = trim($_POST['text']);
                    $priority = (int)$_POST['priority'];
                    $active = isset($_POST['active']) ? 1 : 0;
                    
                    if (!empty($text)) {
                        $query = "INSERT INTO ticker_items (text, priority, active, created_at) VALUES (?, ?, ?, NOW())";
                        $stmt = $conn->prepare($query);
                        $stmt->execute([$text, $priority, $active]);
                        $success_message = "Ticker item added successfully!";
                    }
                    break;
                    
                case 'update_ticker':
                    $id = (int)$_POST['id'];
                    $text = trim($_POST['text']);
                    $priority = (int)$_POST['priority'];
                    $active = isset($_POST['active']) ? 1 : 0;
                    
                    if (!empty($text) && $id > 0) {
                        $query = "UPDATE ticker_items SET text = ?, priority = ?, active = ? WHERE id = ?";
                        $stmt = $conn->prepare($query);
                        $stmt->execute([$text, $priority, $active, $id]);
                        $success_message = "Ticker item updated successfully!";
                    }
                    break;
                    
                case 'delete_ticker':
                    $id = (int)$_POST['id'];
                    if ($id > 0) {
                        $query = "DELETE FROM ticker_items WHERE id = ?";
                        $stmt = $conn->prepare($query);
                        $stmt->execute([$id]);
                        $success_message = "Ticker item deleted successfully!";
                    }
                    break;
            }
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Get all ticker items
$ticker_items = [];
try {
    $query = "SELECT * FROM ticker_items ORDER BY priority DESC, created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $ticker_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Error loading ticker items: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticker Management - GPCET Admin</title>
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
                    <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                    <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                    <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                    <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                    <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                    <li><a href="ticker.php" class="active"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-bullhorn"></i> News Ticker Management</h1>
                <div class="admin-user">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                </div>
            </div>

            <div class="admin-content">
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <!-- Add New Ticker Item -->
                <div class="admin-section">
                    <h2><i class="fas fa-plus"></i> Add New Ticker Item</h2>
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="action" value="add_ticker">
                        
                        <div class="form-group">
                            <label for="text">Ticker Text *</label>
                            <input type="text" id="text" name="text" required maxlength="200" 
                                   placeholder="Enter ticker message...">
                            <small>Maximum 200 characters</small>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="priority">Priority</label>
                                <select id="priority" name="priority">
                                    <option value="1">Low</option>
                                    <option value="2" selected>Normal</option>
                                    <option value="3">High</option>
                                    <option value="4">Urgent</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="active" checked>
                                    Active
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Ticker Item
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Ticker Items List -->
                <div class="admin-section">
                    <h2><i class="fas fa-list"></i> Ticker Items</h2>
                    
                    <?php if (empty($ticker_items)): ?>
                        <div class="empty-state">
                            <i class="fas fa-bullhorn"></i>
                            <h3>No ticker items found</h3>
                            <p>Add your first ticker item using the form above.</p>
                        </div>
                    <?php else: ?>
                        <div class="admin-table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Text</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ticker_items as $item): ?>
                                        <tr class="<?php echo $item['active'] ? '' : 'inactive-row'; ?>">
                                            <td>
                                                <div class="ticker-text">
                                                    <?php echo htmlspecialchars($item['text']); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="priority priority-<?php echo $item['priority']; ?>">
                                                    <?php 
                                                        $priorities = [1 => 'Low', 2 => 'Normal', 3 => 'High', 4 => 'Urgent'];
                                                        echo $priorities[$item['priority']];
                                                    ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $item['active'] ? 'active' : 'inactive'; ?>">
                                                    <?php echo $item['active'] ? 'Active' : 'Inactive'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo date('M j, Y', strtotime($item['created_at'])); ?>
                                            </td>
                                            <td class="actions">
                                                <button class="btn btn-sm btn-warning edit-ticker" 
                                                        data-id="<?php echo $item['id']; ?>"
                                                        data-text="<?php echo htmlspecialchars($item['text']); ?>"
                                                        data-priority="<?php echo $item['priority']; ?>"
                                                        data-active="<?php echo $item['active']; ?>"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;" 
                                                      onsubmit="return confirm('Are you sure you want to delete this ticker item?')">
                                                    <input type="hidden" name="action" value="delete_ticker">
                                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Ticker Item</h3>
                <span class="close">&times;</span>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update_ticker">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label for="edit_text">Ticker Text *</label>
                    <input type="text" id="edit_text" name="text" required maxlength="200">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_priority">Priority</label>
                        <select id="edit_priority" name="priority">
                            <option value="1">Low</option>
                            <option value="2">Normal</option>
                            <option value="3">High</option>
                            <option value="4">Urgent</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="active" id="edit_active">
                            Active
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Ticker Item</button>
                </div>
            </form>
        </div>
    </div>

    <script src="admin-script.js"></script>
    <script>
        // Edit ticker functionality
        document.querySelectorAll('.edit-ticker').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const text = this.dataset.text;
                const priority = this.dataset.priority;
                const active = this.dataset.active === '1';
                
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_text').value = text;
                document.getElementById('edit_priority').value = priority;
                document.getElementById('edit_active').checked = active;
                
                document.getElementById('editModal').style.display = 'block';
            });
        });
        
        // Modal functionality
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        document.querySelector('.close').addEventListener('click', closeModal);
        
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
</body>
</html>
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

// Initialize ticker system if needed
try {
    // Check if table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'ticker_items'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        // Create table
        $conn->exec("
            CREATE TABLE ticker_items (
                id INT PRIMARY KEY AUTO_INCREMENT,
                text VARCHAR(200) NOT NULL,
                priority INT DEFAULT 2,
                active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        
        // Add sample data
        $samples = [
            ['🎓 Admissions open for Academic Year 2024-25 - Apply Now!', 4, 1],
            ['🏆 GPCET students win National Level Technical Competition', 3, 1],
            ['📚 New Research Lab inaugurated in Computer Science Department', 2, 1]
        ];
        
        $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
        foreach ($samples as $sample) {
            $stmt->execute($sample);
        }
        
        $success_message = "Ticker system initialized successfully!";
    }
} catch (Exception $e) {
    $error_message = "Setup error: " . $e->getMessage();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        switch ($_POST['action']) {
            case 'add_ticker':
                $text = trim($_POST['text']);
                $priority = (int)$_POST['priority'];
                $active = isset($_POST['active']) ? 1 : 0;
                
                if (!empty($text)) {
                    $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
                    $stmt->execute([$text, $priority, $active]);
                    $success_message = "Ticker item added successfully!";
                }
                break;
                
            case 'delete_ticker':
                $id = (int)$_POST['id'];
                if ($id > 0) {
                    $stmt = $conn->prepare("DELETE FROM ticker_items WHERE id = ?");
                    $stmt->execute([$id]);
                    $success_message = "Ticker item deleted successfully!";
                }
                break;
        }
    } catch (Exception $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}

// Get ticker items
$ticker_items = [];
try {
    $stmt = $conn->query("SELECT * FROM ticker_items ORDER BY priority DESC, created_at DESC");
    $ticker_items = $stmt->fetchAll();
} catch (Exception $e) {
    $error_message = "Error loading ticker items: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Ticker Management - GPCET Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-row {
            display: flex;
            gap: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .ticker-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .ticker-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticker-item.active {
            border-left: 4px solid #28a745;
        }
        .ticker-item.inactive {
            border-left: 4px solid #dc3545;
            opacity: 0.7;
        }
        .ticker-content {
            flex: 1;
        }
        .ticker-text {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .ticker-meta {
            font-size: 12px;
            color: #666;
        }
        .ticker-actions {
            display: flex;
            gap: 10px;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-label input {
            width: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-bullhorn"></i> News Ticker Management</h1>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Add New Ticker Item -->
        <div class="form-section">
            <h3><i class="fas fa-plus"></i> Add New Ticker Item</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_ticker">
                
                <div class="form-group">
                    <label for="text">Ticker Text *</label>
                    <input type="text" id="text" name="text" required maxlength="200" 
                           placeholder="Enter ticker message...">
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
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Ticker Item
                </button>
            </form>
        </div>

        <!-- Ticker Items List -->
        <div>
            <h3><i class="fas fa-list"></i> Current Ticker Items</h3>
            
            <?php if (empty($ticker_items)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-bullhorn" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>No ticker items found</h3>
                    <p>Add your first ticker item using the form above.</p>
                </div>
            <?php else: ?>
                <div class="ticker-items">
                    <?php foreach ($ticker_items as $item): ?>
                        <div class="ticker-item <?php echo $item['active'] ? 'active' : 'inactive'; ?>">
                            <div class="ticker-content">
                                <div class="ticker-text">
                                    <?php echo htmlspecialchars($item['text']); ?>
                                </div>
                                <div class="ticker-meta">
                                    Priority: <?php 
                                        $priorities = [1 => 'Low', 2 => 'Normal', 3 => 'High', 4 => 'Urgent'];
                                        echo $priorities[$item['priority']];
                                    ?> • 
                                    Status: <?php echo $item['active'] ? 'Active' : 'Inactive'; ?> • 
                                    Created: <?php echo date('M j, Y', strtotime($item['created_at'])); ?>
                                </div>
                            </div>
                            <div class="ticker-actions">
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this ticker item?')">
                                    <input type="hidden" name="action" value="delete_ticker">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
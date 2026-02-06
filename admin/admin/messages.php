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
                case 'update_status':
                    $query = "UPDATE contact_messages SET status = :status, admin_notes = :admin_notes WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':status', $_POST['status']);
                    $stmt->bindParam(':admin_notes', $_POST['admin_notes']);
                    
                    if ($stmt->execute()) {
                        $message = 'Message status updated successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'delete':
                    $query = "DELETE FROM contact_messages WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    
                    if ($stmt->execute()) {
                        $message = 'Message deleted successfully!';
                        $messageType = 'success';
                    }
                    break;
            }
        }
    } catch(PDOException $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get messages list
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$whereClause = '';
$params = [];

if (!empty($status_filter)) {
    $whereClause = 'WHERE status = :status';
    $params[':status'] = $status_filter;
}

$countQuery = "SELECT COUNT(*) as total FROM contact_messages " . $whereClause;
$countStmt = $conn->prepare($countQuery);
foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value);
}
$countStmt->execute();
$totalMessages = $countStmt->fetch()['total'];
$totalPages = ceil($totalMessages / $limit);

$messagesQuery = "SELECT * FROM contact_messages " . $whereClause . " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$messagesStmt = $conn->prepare($messagesQuery);
foreach ($params as $key => $value) {
    $messagesStmt->bindValue($key, $value);
}
$messagesStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$messagesStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$messagesStmt->execute();
$messagesList = $messagesStmt->fetchAll();

// Get single message for viewing
$viewMessage = null;
if (isset($_GET['view'])) {
    $viewQuery = "SELECT * FROM contact_messages WHERE id = :id";
    $viewStmt = $conn->prepare($viewQuery);
    $viewStmt->bindParam(':id', $_GET['view']);
    $viewStmt->execute();
    $viewMessage = $viewStmt->fetch();
    
    // Mark as read if it's new
    if ($viewMessage && $viewMessage['status'] == 'new') {
        $readQuery = "UPDATE contact_messages SET status = 'read' WHERE id = :id";
        $readStmt = $conn->prepare($readQuery);
        $readStmt->bindParam(':id', $_GET['view']);
        $readStmt->execute();
        $viewMessage['status'] = 'read';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - TechEng College Admin</title>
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
                <li><a href="departments.php"><i class="fas fa-building"></i> Departments</a></li>
                <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                <li><a href="messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Contact Messages</h1>
                <div class="header-actions">
                    <select onchange="filterByStatus(this.value)" class="status-filter">
                        <option value="">All Messages</option>
                        <option value="new" <?php echo $status_filter == 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="read" <?php echo $status_filter == 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="replied" <?php echo $status_filter == 'replied' ? 'selected' : ''; ?>>Replied</option>
                    </select>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($viewMessage): ?>
            <!-- Message Detail View -->
            <div class="admin-section">
                <div class="message-header">
                    <h2>Message Details</h2>
                    <a href="messages.php" class="btn btn-secondary">← Back to Messages</a>
                </div>
                
                <div class="message-detail">
                    <div class="message-info">
                        <div class="info-row">
                            <strong>From:</strong> <?php echo htmlspecialchars($viewMessage['name']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Email:</strong> 
                            <a href="mailto:<?php echo htmlspecialchars($viewMessage['email']); ?>">
                                <?php echo htmlspecialchars($viewMessage['email']); ?>
                            </a>
                        </div>
                        <div class="info-row">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($viewMessage['subject'] ?: 'No Subject'); ?>
                        </div>
                        <div class="info-row">
                            <strong>Date:</strong> <?php echo Utils::formatDate($viewMessage['created_at'], 'F j, Y g:i A'); ?>
                        </div>
                        <div class="info-row">
                            <strong>Status:</strong> 
                            <span class="status-badge status-<?php echo $viewMessage['status']; ?>">
                                <?php echo ucfirst($viewMessage['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="message-content">
                        <h4>Message:</h4>
                        <div class="message-text">
                            <?php echo nl2br(htmlspecialchars($viewMessage['message'])); ?>
                        </div>
                    </div>
                    
                    <div class="message-actions">
                        <form method="POST" class="status-form">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?php echo $viewMessage['id']; ?>">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status">
                                        <option value="new" <?php echo $viewMessage['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                        <option value="read" <?php echo $viewMessage['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                        <option value="replied" <?php echo $viewMessage['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="admin_notes">Admin Notes</label>
                                <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Add internal notes about this message..."><?php echo htmlspecialchars($viewMessage['admin_notes']); ?></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Update Status</button>
                                <a href="mailto:<?php echo htmlspecialchars($viewMessage['email']); ?>?subject=Re: <?php echo urlencode($viewMessage['subject'] ?: 'Your inquiry'); ?>" class="btn btn-secondary">
                                    <i class="fas fa-reply"></i> Reply via Email
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Messages List -->
            <div class="admin-section">
                <h2>Messages (<?php echo $totalMessages; ?>)</h2>
                
                <?php if (empty($messagesList)): ?>
                    <p>No messages found.</p>
                <?php else: ?>
                    <div class="messages-list">
                        <?php foreach ($messagesList as $msg): ?>
                        <div class="message-item <?php echo $msg['status']; ?>">
                            <div class="message-summary">
                                <div class="message-from">
                                    <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                                    <span class="message-email"><?php echo htmlspecialchars($msg['email']); ?></span>
                                    <span class="status-badge status-<?php echo $msg['status']; ?>">
                                        <?php echo ucfirst($msg['status']); ?>
                                    </span>
                                </div>
                                <div class="message-subject">
                                    <?php echo htmlspecialchars($msg['subject'] ?: 'No Subject'); ?>
                                </div>
                                <div class="message-preview">
                                    <?php echo htmlspecialchars(Utils::truncateText($msg['message'], 150)); ?>
                                </div>
                                <div class="message-meta">
                                    <span class="message-date">
                                        <i class="fas fa-clock"></i>
                                        <?php echo Utils::timeAgo($msg['created_at']); ?>
                                    </span>
                                    <div class="message-actions">
                                        <a href="?view=<?php echo $msg['id']; ?>" class="btn btn-sm btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-reply"></i> Reply
                                        </a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?page=<?php echo $i; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                                   class="<?php echo $i == $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        function filterByStatus(status) {
            const url = new URL(window.location);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            url.searchParams.delete('page'); // Reset to first page
            window.location.href = url.toString();
        }
    </script>
</body>
</html>
<?php
session_start();
require_once '../config/database.php';

// Simple authentication check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();

// Get dashboard statistics
try {
    // Count news
    $newsQuery = "SELECT COUNT(*) as count FROM news WHERE status = 'published'";
    $newsStmt = $conn->prepare($newsQuery);
    $newsStmt->execute();
    $newsCount = $newsStmt->fetch()['count'];
    
    // Count events
    $eventsQuery = "SELECT COUNT(*) as count FROM events WHERE status != 'cancelled'";
    $eventsStmt = $conn->prepare($eventsQuery);
    $eventsStmt->execute();
    $eventsCount = $eventsStmt->fetch()['count'];
    
    // Count departments
    $deptQuery = "SELECT COUNT(*) as count FROM departments WHERE status = 'active'";
    $deptStmt = $conn->prepare($deptQuery);
    $deptStmt->execute();
    $deptCount = $deptStmt->fetch()['count'];
    
    // Count newsletter subscribers
    $subQuery = "SELECT COUNT(*) as count FROM newsletter_subscriptions WHERE status = 'active'";
    $subStmt = $conn->prepare($subQuery);
    $subStmt->execute();
    $subCount = $subStmt->fetch()['count'];
    
    // Count contact messages
    $msgQuery = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'";
    $msgStmt = $conn->prepare($msgQuery);
    $msgStmt->execute();
    $msgCount = $msgStmt->fetch()['count'];
    
} catch(PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GPCET</title>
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
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="departments.php"><i class="fas fa-building"></i> Departments</a></li>
                <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages <?php if($msgCount > 0) echo "<span class='badge'>$msgCount</span>"; ?></a></li>
                <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user">
                    <span>Welcome, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $newsCount; ?></h3>
                        <p>Published News</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $eventsCount; ?></h3>
                        <p>Active Events</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $deptCount; ?></h3>
                        <p>Departments</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $subCount; ?></h3>
                        <p>Newsletter Subscribers</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="admin-section">
                <h2>Recent Activity</h2>
                <div class="activity-grid">
                    <!-- Recent News -->
                    <div class="activity-card">
                        <h3><i class="fas fa-newspaper"></i> Recent News</h3>
                        <div class="activity-list" id="recent-news">
                            <!-- Will be loaded via JavaScript -->
                        </div>
                        <a href="news.php" class="view-all">View All News</a>
                    </div>

                    <!-- Recent Events -->
                    <div class="activity-card">
                        <h3><i class="fas fa-calendar"></i> Upcoming Events</h3>
                        <div class="activity-list" id="recent-events">
                            <!-- Will be loaded via JavaScript -->
                        </div>
                        <a href="events.php" class="view-all">View All Events</a>
                    </div>

                    <!-- Recent Messages -->
                    <div class="activity-card">
                        <h3><i class="fas fa-envelope"></i> Recent Messages</h3>
                        <div class="activity-list" id="recent-messages">
                            <!-- Will be loaded via JavaScript -->
                        </div>
                        <a href="messages.php" class="view-all">View All Messages</a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="admin-script.js"></script>
</body>
</html>
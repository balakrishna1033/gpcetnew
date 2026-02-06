<?php
// Get current page name for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Get message count for badge
try {
    if (isset($conn)) {
        $msgQuery = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'";
        $msgStmt = $conn->prepare($msgQuery);
        $msgStmt->execute();
        $msgCount = $msgStmt->fetch()['count'];
    } else {
        $msgCount = 0;
    }
} catch (Exception $e) {
    $msgCount = 0;
}
?>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="admin-logo">
        <h2>GPCET Admin</h2>
    </div>
    <nav class="admin-nav">
        <ul>
            <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i> Dashboard
            </a></li>
            
            <li><a href="manage-departments.php" class="<?php echo $current_page == 'manage-departments.php' ? 'active' : ''; ?>">
                <i class="fas fa-building"></i> Departments
            </a></li>
            
            <li><a href="manage-faculty.php" class="<?php echo $current_page == 'manage-faculty.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Faculty
            </a></li>
            
            <li><a href="manage-labs.php" class="<?php echo $current_page == 'manage-labs.php' ? 'active' : ''; ?>">
                <i class="fas fa-flask"></i> Laboratories
            </a></li>
            
            <li><a href="news.php" class="<?php echo $current_page == 'news.php' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i> News
            </a></li>
            
            <li><a href="events.php" class="<?php echo $current_page == 'events.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar"></i> Events
            </a></li>
            
            <li><a href="banners.php" class="<?php echo $current_page == 'banners.php' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> Banners
            </a></li>
            
            <li><a href="ticker.php" class="<?php echo $current_page == 'ticker.php' ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> News Ticker
            </a></li>
            
            <li><a href="messages.php" class="<?php echo $current_page == 'messages.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Messages
                <?php if($msgCount > 0): ?>
                    <span class="badge"><?php echo $msgCount; ?></span>
                <?php endif; ?>
            </a></li>
            
            <li><a href="file-manager.php" class="<?php echo $current_page == 'file-manager.php' ? 'active' : ''; ?>">
                <i class="fas fa-folder"></i> File Manager
            </a></li>
            
            <li><a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a></li>
        </ul>
    </nav>
</aside>
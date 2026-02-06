<?php
$page_title = "Dashboard";
$page_heading = "Dashboard";
include 'includes/admin-header.php';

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

    <script>
        // Load recent activity via AJAX
        document.addEventListener('DOMContentLoaded', function() {
            // Load recent news
            fetch('../api/news.php?limit=5')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.news) {
                        const newsContainer = document.getElementById('recent-news');
                        newsContainer.innerHTML = data.news.map(item => `
                            <div class="activity-item">
                                <h4>${item.title}</h4>
                                <p>Published ${new Date(item.published_date).toLocaleDateString()}</p>
                            </div>
                        `).join('');
                    }
                })
                .catch(error => console.error('Error loading news:', error));
                
            // Load recent events
            fetch('../api/events.php?limit=5')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.events) {
                        const eventsContainer = document.getElementById('recent-events');
                        eventsContainer.innerHTML = data.events.map(item => `
                            <div class="activity-item">
                                <h4>${item.title}</h4>
                                <p>${new Date(item.start_date).toLocaleDateString()}</p>
                            </div>
                        `).join('');
                    }
                })
                .catch(error => console.error('Error loading events:', error));
        });
    </script>

<?php include 'includes/admin-footer.php'; ?>
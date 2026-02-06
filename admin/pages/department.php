<?php
require_once '../config/database.php';

// Get department code from URL parameter
$dept_code = isset($_GET['dept']) ? strtoupper(trim($_GET['dept'])) : '';

if (empty($dept_code)) {
    header('Location: ../index.html');
    exit;
}

try {
    // Fetch department details
    $stmt = $pdo->prepare("SELECT * FROM departments WHERE code = ? AND status = 'active'");
    $stmt->execute([$dept_code]);
    $department = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$department) {
        header('Location: ../index.html');
        exit;
    }
    
    // Fetch department vision & mission
    $stmt = $pdo->prepare("SELECT * FROM department_vision_mission WHERE department_id = ?");
    $stmt->execute([$department['id']]);
    $vision_mission = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Fetch faculty members
    $stmt = $pdo->prepare("SELECT * FROM faculty WHERE department_id = ? AND status = 'active' ORDER BY is_hod DESC, display_order ASC");
    $stmt->execute([$department['id']]);
    $faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch laboratories
    $stmt = $pdo->prepare("SELECT * FROM laboratories WHERE department_id = ? AND status = 'active' ORDER BY display_order ASC");
    $stmt->execute([$department['id']]);
    $laboratories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch program objectives (PEOs, POs, PSOs)
    $stmt = $pdo->prepare("SELECT * FROM program_objectives WHERE department_id = ? ORDER BY type, display_order ASC");
    $stmt->execute([$department['id']]);
    $objectives = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group objectives by type
    $peos = array_filter($objectives, function($obj) { return $obj['type'] == 'PEO'; });
    $pos = array_filter($objectives, function($obj) { return $obj['type'] == 'PO'; });
    $psos = array_filter($objectives, function($obj) { return $obj['type'] == 'PSO'; });
    
    // Fetch department statistics
    $stmt = $pdo->prepare("SELECT * FROM department_stats WHERE department_id = ? ORDER BY display_order ASC");
    $stmt->execute([$department['id']]);
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch quick links
    $stmt = $pdo->prepare("SELECT * FROM department_quick_links WHERE department_id = ? AND status = 'active' ORDER BY display_order ASC");
    $stmt->execute([$department['id']]);
    $quick_links = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch ticker items
    $stmt = $pdo->prepare("SELECT text FROM ticker_items WHERE active = 1 ORDER BY priority DESC, created_at DESC LIMIT 10");
    $stmt->execute();
    $ticker_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    header('Location: ../index.html');
    exit;
}

// Helper function to format features/equipment list
function formatList($text) {
    if (empty($text)) return [];
    return explode(',', $text);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($department['name']); ?> - GPCET</title>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link rel="stylesheet" href="../styles/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Two-Row Header Structure -->
    <header class="unified-header">
        <!-- Top Row: Accreditation, Contact, Social -->
        <div class="header-top-row">
            <div class="header-container">
                <div class="accreditation-logos">
                    <div class="accreditation-item">
                        <img src="../uploads/naac-logo.png" alt="NAAC Accredited" class="accreditation-logo">
                        <span class="accreditation-text">NAAC A+</span>
                    </div>
                    <div class="accreditation-item">
                        <img src="../uploads/nba-logo.png" alt="NBA Accredited" class="accreditation-logo">
                        <span class="accreditation-text">NBA</span>
                    </div>
                </div>
                <div class="header-contact-social">
                    <div class="header-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+91 123-456-7890</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@gpcet.edu</span>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Logo and Navigation -->
        <div class="header-bottom-row">
            <div class="header-container">
                <div class="nav-logo">
                    <img src="../uploads/gpcet-logo.png" alt="GPCET Logo" class="logo-img">
                    <h2><a href="../index.html" style="text-decoration: none; color: inherit;">GPCET</a></h2>
                </div>
                
                <nav class="header-nav">
                    <ul class="nav-menu">
                        <li><a href="../index.html" class="nav-link home-link">HOME</a></li>
                        <li><a href="about.html" class="nav-link">ABOUT US</a></li>
                        <li><a href="#academics" class="nav-link">ACADEMICS</a></li>
                        <li class="dropdown">
                            <a href="#departments" class="nav-link dropdown-toggle active">DEPARTMENTS <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="department.php?dept=CSE">Computer Science & Engineering</a></li>
                                <li><a href="department.php?dept=MECH">Mechanical Engineering</a></li>
                                <li><a href="department.php?dept=EEE">Electrical & Electronics Engineering</a></li>
                                <li><a href="department.php?dept=CIVIL">Civil Engineering</a></li>
                                <li><a href="department.php?dept=ECE">Electronics & Communication Engineering</a></li>
                                <li><a href="department.php?dept=CHEM">Chemical Engineering</a></li>
                            </ul>
                        </li>
                        <li><a href="#placements" class="nav-link">PLACEMENTS</a></li>
                        <li><a href="#research" class="nav-link">RESEARCH</a></li>
                        <li class="dropdown">
                            <a href="#student-resources" class="nav-link dropdown-toggle">STUDENT RESOURCES <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="news-events.html">News & Events</a></li>
                                <li><a href="#library">Library</a></li>
                                <li><a href="#hostel">Hostel</a></li>
                                <li><a href="#sports">Sports & Recreation</a></li>
                                <li><a href="#clubs">Student Clubs</a></li>
                                <li><a href="#calendar">Academic Calendar</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#contact" class="nav-link dropdown-toggle">CONTACT US <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="#contact">Contact Information</a></li>
                                <li><a href="#directions">Directions</a></li>
                                <li><a href="#admissions-contact">Admissions Office</a></li>
                                <li><a href="#faculty-contact">Faculty Directory</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>

                <!-- Mobile Hamburger -->
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </div>
    </header>

    <!-- News Ticker Marquee -->
    <div class="news-ticker">
        <div class="ticker-wrapper">
            <div class="ticker-label">
                <i class="fas fa-bullhorn"></i>
                <span>Latest News</span>
            </div>
            <div class="ticker-content">
                <div class="ticker-text" id="ticker-text">
                    <?php foreach ($ticker_items as $item): ?>
                        <span class="ticker-item"><?php echo htmlspecialchars($item['text']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="ticker-controls">
                <button class="ticker-pause" id="ticker-pause" title="Pause/Play">
                    <i class="fas fa-pause"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($department['name']); ?></h1>
            <p><?php echo htmlspecialchars($department['description']); ?></p>
        </div>
    </section>

    <!-- Department Navigation -->
    <section class="dept-navigation">
        <div class="container">
            <nav class="dept-nav">
                <ul class="dept-nav-menu">
                    <li><a href="#about" class="dept-nav-link active">About Department</a></li>
                    <?php if ($vision_mission): ?>
                    <li><a href="#vision-mission" class="dept-nav-link">Vision & Mission</a></li>
                    <?php endif; ?>
                    <?php if (!empty($peos) || !empty($pos) || !empty($psos)): ?>
                    <li><a href="#peo-po-pso" class="dept-nav-link">PEO's, PO's & PSO's</a></li>
                    <?php endif; ?>
                    <?php if (!empty($faculty)): ?>
                    <li><a href="#faculty" class="dept-nav-link">Faculty</a></li>
                    <?php endif; ?>
                    <?php if (!empty($laboratories)): ?>
                    <li><a href="#laboratories" class="dept-nav-link">Laboratories</a></li>
                    <?php endif; ?>
                    <li><a href="#events" class="dept-nav-link">Events</a></li>
                    <li><a href="#activities" class="dept-nav-link">Student Activities</a></li>
                    <li><a href="#resources" class="dept-nav-link">Online Resources</a></li>
                </ul>
            </nav>
        </div>
    </section>

    <!-- About Department Section -->
    <section id="about" class="dept-section">
        <div class="container">
            <div class="dept-content">
                <div class="dept-main">
                    <h2>About Department</h2>
                    <div class="dept-description">
                        <?php 
                        $description_parts = explode('.', $department['description']);
                        foreach ($description_parts as $part) {
                            if (trim($part)) {
                                echo '<p>' . htmlspecialchars(trim($part)) . '.</p>';
                            }
                        }
                        ?>
                        
                        <?php if ($department['head_name']): ?>
                        <p><strong>Head of Department:</strong> <?php echo htmlspecialchars($department['head_name']); ?></p>
                        <?php endif; ?>
                        
                        <?php if ($department['programs']): ?>
                        <p><strong>Programs Offered:</strong> <?php echo htmlspecialchars($department['programs']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="dept-highlights">
                        <div class="highlight-card">
                            <i class="fas fa-users"></i>
                            <h4><?php echo $department['student_count']; ?></h4>
                            <p>Students</p>
                        </div>
                        <div class="highlight-card">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h4><?php echo $department['faculty_count']; ?></h4>
                            <p>Faculty</p>
                        </div>
                        <div class="highlight-card">
                            <i class="fas fa-calendar-alt"></i>
                            <h4><?php echo $department['code']; ?></h4>
                            <p>Department</p>
                        </div>
                        <div class="highlight-card">
                            <i class="fas fa-award"></i>
                            <h4>AICTE</h4>
                            <p>Approved</p>
                        </div>
                    </div>
                </div>

                <div class="dept-sidebar">
                    <?php if (!empty($quick_links)): ?>
                    <div class="sidebar-card">
                        <h3>Quick Links</h3>
                        <ul class="quick-links">
                            <?php foreach ($quick_links as $link): ?>
                            <li><a href="<?php echo htmlspecialchars($link['url']); ?>"><i class="<?php echo htmlspecialchars($link['icon']); ?>"></i> <?php echo htmlspecialchars($link['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($stats)): ?>
                    <div class="sidebar-card">
                        <h3>Department Stats</h3>
                        <div class="stats-list">
                            <?php foreach ($stats as $stat): ?>
                            <div class="stat-item">
                                <span class="stat-label"><?php echo htmlspecialchars($stat['stat_name']); ?></span>
                                <span class="stat-value"><?php echo htmlspecialchars($stat['stat_value']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <?php if ($vision_mission): ?>
    <section id="vision-mission" class="dept-section bg-light">
        <div class="container">
            <div class="vision-mission-grid">
                <div class="vision-card">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Vision</h3>
                    <p><?php echo htmlspecialchars($vision_mission['vision']); ?></p>
                </div>
                <div class="mission-card">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Mission</h3>
                    <p><?php echo htmlspecialchars($vision_mission['mission']); ?></p>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- PEO, PO, PSO Section -->
    <?php if (!empty($peos) || !empty($pos) || !empty($psos)): ?>
    <section id="peo-po-pso" class="dept-section">
        <div class="container">
            <h2>Program Educational Objectives, Program Outcomes & Program Specific Outcomes</h2>
            
            <div class="peo-po-tabs">
                <div class="tab-buttons">
                    <?php if (!empty($peos)): ?>
                    <button class="tab-btn active" data-tab="peo">PEO's</button>
                    <?php endif; ?>
                    <?php if (!empty($pos)): ?>
                    <button class="tab-btn <?php echo empty($peos) ? 'active' : ''; ?>" data-tab="po">PO's</button>
                    <?php endif; ?>
                    <?php if (!empty($psos)): ?>
                    <button class="tab-btn <?php echo empty($peos) && empty($pos) ? 'active' : ''; ?>" data-tab="pso">PSO's</button>
                    <?php endif; ?>
                </div>

                <div class="tab-content">
                    <?php if (!empty($peos)): ?>
                    <div id="peo" class="tab-pane active">
                        <h3>Program Educational Objectives (PEOs)</h3>
                        <div class="objectives-list">
                            <?php foreach ($peos as $peo): ?>
                            <div class="objective-item">
                                <span class="obj-number"><?php echo htmlspecialchars($peo['objective_number']); ?></span>
                                <div>
                                    <?php if ($peo['title']): ?>
                                    <h4><?php echo htmlspecialchars($peo['title']); ?></h4>
                                    <?php endif; ?>
                                    <p><?php echo htmlspecialchars($peo['description']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($pos)): ?>
                    <div id="po" class="tab-pane <?php echo empty($peos) ? 'active' : ''; ?>">
                        <h3>Program Outcomes (POs)</h3>
                        <div class="outcomes-grid">
                            <?php foreach ($pos as $po): ?>
                            <div class="outcome-card">
                                <h4><?php echo htmlspecialchars($po['objective_number'] . ': ' . $po['title']); ?></h4>
                                <p><?php echo htmlspecialchars($po['description']); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($psos)): ?>
                    <div id="pso" class="tab-pane <?php echo empty($peos) && empty($pos) ? 'active' : ''; ?>">
                        <h3>Program Specific Outcomes (PSOs)</h3>
                        <div class="pso-list">
                            <?php foreach ($psos as $pso): ?>
                            <div class="pso-item">
                                <span class="pso-number"><?php echo htmlspecialchars($pso['objective_number']); ?></span>
                                <div>
                                    <?php if ($pso['title']): ?>
                                    <h4><?php echo htmlspecialchars($pso['title']); ?></h4>
                                    <?php endif; ?>
                                    <p><?php echo htmlspecialchars($pso['description']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Faculty Section -->
    <?php if (!empty($faculty)): ?>
    <section id="faculty" class="dept-section bg-light">
        <div class="container">
            <h2>Faculty Members</h2>
            <div class="faculty-grid">
                <?php foreach ($faculty as $member): ?>
                <div class="faculty-card">
                    <div class="faculty-image">
                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face'); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" loading="lazy">
                    </div>
                    <div class="faculty-info">
                        <h4><?php echo htmlspecialchars($member['name']); ?></h4>
                        <p class="designation"><?php echo htmlspecialchars($member['designation']); ?></p>
                        <?php if ($member['qualification']): ?>
                        <p class="qualification"><?php echo htmlspecialchars($member['qualification']); ?></p>
                        <?php endif; ?>
                        <?php if ($member['specialization']): ?>
                        <p class="specialization"><?php echo htmlspecialchars($member['specialization']); ?></p>
                        <?php endif; ?>
                        <?php if ($member['email']): ?>
                        <div class="faculty-contact">
                            <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($member['email']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Laboratories Section -->
    <?php if (!empty($laboratories)): ?>
    <section id="laboratories" class="dept-section">
        <div class="container">
            <h2>Laboratories</h2>
            <div class="labs-grid">
                <?php foreach ($laboratories as $lab): ?>
                <div class="lab-card">
                    <div class="lab-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($lab['name']); ?></h4>
                    <p><?php echo htmlspecialchars($lab['description']); ?></p>
                    <?php if ($lab['features']): ?>
                    <ul class="lab-features">
                        <?php foreach (formatList($lab['features']) as $feature): ?>
                        <li><?php echo htmlspecialchars(trim($feature)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>GPCET</h3>
                    <p>Pioneering Innovative Education - Empowering future engineers with quality education and innovation.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.html">About</a></li>
                        <li><a href="department.php?dept=<?php echo $dept_code; ?>">Departments</a></li>
                        <li><a href="#admissions">Admissions</a></li>
                        <li><a href="news-events.html">News & Events</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 GPCET. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/main.js"></script>
    <script>
        // Department page specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');
                    
                    // Remove active class from all buttons and panes
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));
                    
                    // Add active class to clicked button and corresponding pane
                    button.classList.add('active');
                    const targetPane = document.getElementById(targetTab);
                    if (targetPane) {
                        targetPane.classList.add('active');
                    }
                });
            });

            // Department navigation smooth scroll
            const deptNavLinks = document.querySelectorAll('.dept-nav-link');
            deptNavLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetId = link.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        // Remove active class from all nav links
                        deptNavLinks.forEach(navLink => navLink.classList.remove('active'));
                        // Add active class to clicked link
                        link.classList.add('active');
                        
                        // Smooth scroll to target section
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php
// Get section from URL parameter
$section = isset($_GET['section']) ? $_GET['section'] : 'introduction';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placements - GPCET</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/about-us.css">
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
                        <img src="uploads/naac-logo.png" alt="NAAC Accredited" class="accreditation-logo">
                        <span class="accreditation-text">NAAC A+</span>
                    </div>
                    <div class="accreditation-item">
                        <img src="uploads/nba-logo.png" alt="NBA Accredited" class="accreditation-logo">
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
                    <img src="uploads/gpcet-logo.png" alt="GPCET Logo" class="logo-img">
                    <h2>GPCET</h2>
                </div>

                <nav class="header-nav">
                    <ul class="nav-menu">
                        <li><a href="#home" class="nav-link home-link">HOME</a></li>
                        <li><a href="#about" class="nav-link">ABOUT US</a></li>
                        <li><a href="#academics" class="nav-link">ACADEMICS</a></li>
                        <li class="dropdown">
                            <a href="#departments" class="nav-link dropdown-toggle">DEPARTMENTS <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="pages/department-dynamic.php?dept=cse&section=home">Computer Science &
                                        Engineering</a></li>
                                <li><a href="pages/department-dynamic.php?dept=MECH&section=home">Mechanical
                                        Engineering</a></li>
                                <li><a href="pages/department-dynamic.php?dept=EEE&section=home">Electrical &
                                        Electronics Engineering</a></li>
                                <li><a href="pages/department-dynamic.php?dept=CIVIL&section=home">Civil Engineering</a>
                                </li>
                                <li><a href="pages/department-dynamic.php?dept=ECE&section=home">Electronics &
                                        Communication Engineering</a>
                                </li>

                            </ul>
                        </li>
                        <li><a href="#placements" class="nav-link">PLACEMENTS</a></li>
                        <li><a href="#research" class="nav-link">RESEARCH</a></li>
                        <li class="dropdown">
                            <a href="#student-resources" class="nav-link dropdown-toggle">STUDENT RESOURCES <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="pages/news-events.html">News & Events</a></li>
                                <li><a href="#library">Library</a></li>
                                <li><a href="#hostel">Hostel</a></li>
                                <li><a href="#sports">Sports & Recreation</a></li>
                                <li><a href="#clubs">Student Clubs</a></li>
                                <li><a href="#calendar">Academic Calendar</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#contact" class="nav-link dropdown-toggle">CONTACT US <i
                                    class="fas fa-chevron-down"></i></a>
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
    <!-- Placements Page Layout -->
    <div class="about-page">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Placements & Training</h1>
                <p class="subtitle">Building Careers, Shaping Futures</p>
            </div>

            <div class="about-content-wrapper">
                <!-- Left Sidebar Menu -->
                <aside class="about-sidebar">
                    <nav class="about-nav">
                        <ul>
                            <li>
                                <a href="?section=introduction" 
                                   class="<?php echo $section == 'introduction' ? 'active' : ''; ?>"
                                   data-section="introduction">
                                    <i class="fas fa-info-circle"></i> Introduction
                                </a>
                            </li>
                            <li>
                                <a href="?section=objectives" 
                                   class="<?php echo $section == 'objectives' ? 'active' : ''; ?>"
                                   data-section="objectives">
                                    <i class="fas fa-bullseye"></i> Objectives
                                </a>
                            </li>
                            <li>
                                <a href="?section=training" 
                                   class="<?php echo $section == 'training' ? 'active' : ''; ?>"
                                   data-section="training">
                                    <i class="fas fa-chalkboard-teacher"></i> Training Programs
                                </a>
                            </li>
                            <li>
                                <a href="?section=statistics" 
                                   class="<?php echo $section == 'statistics' ? 'active' : ''; ?>"
                                   data-section="statistics">
                                    <i class="fas fa-chart-bar"></i> Placement Statistics
                                </a>
                            </li>
                            <li>
                                <a href="?section=recruiters" 
                                   class="<?php echo $section == 'recruiters' ? 'active' : ''; ?>"
                                   data-section="recruiters">
                                    <i class="fas fa-building"></i> Top Recruiters
                                </a>
                            </li>
                            <li>
                                <a href="?section=process" 
                                   class="<?php echo $section == 'process' ? 'active' : ''; ?>"
                                   data-section="process">
                                    <i class="fas fa-tasks"></i> Placement Process
                                </a>
                            </li>
                            <li>
                                <a href="?section=team" 
                                   class="<?php echo $section == 'team' ? 'active' : ''; ?>"
                                   data-section="team">
                                    <i class="fas fa-users"></i> Placement Team
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>

                <!-- Right Content Area -->
                <main class="about-main-content">
                    <div id="content-area">
                        <?php include 'placements-sections/' . $section . '.php'; ?>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>G. Pullaiah College of Engineering and Technology</h3>
                    <p>Kurnool, Andhra Pradesh - 518002</p>
                    <p><i class="fas fa-phone"></i> +91-8555-277733</p>
                    <p><i class="fas fa-envelope"></i> info@gpcet.ac.in</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="../index.html">Home</a></li>
                        <li><a href="about-college.php">About College</a></li>
                        <li><a href="placements.php">Placements</a></li>
                        <li><a href="news-events.html">News & Events</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Departments</h3>
                    <ul>
                        <li><a href="department-dynamic.php?dept=cse">Computer Science</a></li>
                        <li><a href="department-dynamic.php?dept=ece">Electronics & Communication</a></li>
                        <li><a href="department-dynamic.php?dept=eee">Electrical & Electronics</a></li>
                        <li><a href="department-dynamic.php?dept=mech">Mechanical</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 G. Pullaiah College of Engineering and Technology. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/main.js"></script>
    <script src="../js/about-us.js"></script>
</body>
</html>

<?php
// Get section from URL parameter
$section = isset($_GET['section']) ? $_GET['section'] : 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - GPCET</title>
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

    <!-- About Us Page Layout -->
    <div class="about-page">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1>About GPCET</h1>
                <p class="subtitle">Pioneering Education, Engineering the Future</p>
            </div>

            <div class="about-content-wrapper">
                <!-- Left Sidebar Menu -->
                <aside class="about-sidebar">
                    <nav class="about-nav">
                        <ul>
                            <li>
                                <a href="?section=overview" 
                                   class="<?php echo $section == 'overview' ? 'active' : ''; ?>"
                                   data-section="overview">
                                    <i class="fas fa-info-circle"></i> Overview
                                </a>
                            </li>
                            <li>
                                <a href="?section=history" 
                                   class="<?php echo $section == 'history' ? 'active' : ''; ?>"
                                   data-section="history">
                                    <i class="fas fa-history"></i> History
                                </a>
                            </li>
                            <li>
                                <a href="?section=vision-mission" 
                                   class="<?php echo $section == 'vision-mission' ? 'active' : ''; ?>"
                                   data-section="vision-mission">
                                    <i class="fas fa-eye"></i> Vision & Mission
                                </a>
                            </li>
                            <li>
                                <a href="?section=management" 
                                   class="<?php echo $section == 'management' ? 'active' : ''; ?>"
                                   data-section="management">
                                    <i class="fas fa-users-cog"></i> Management
                                </a>
                            </li>
                            <li>
                                <a href="?section=principal" 
                                   class="<?php echo $section == 'principal' ? 'active' : ''; ?>"
                                   data-section="principal">
                                    <i class="fas fa-user-tie"></i> Principal's Desk
                                </a>
                            </li>
                            <li>
                                <a href="?section=accreditation" 
                                   class="<?php echo $section == 'accreditation' ? 'active' : ''; ?>"
                                   data-section="accreditation">
                                    <i class="fas fa-award"></i> Accreditation
                                </a>
                            </li>
                            <li>
                                <a href="?section=infrastructure" 
                                   class="<?php echo $section == 'infrastructure' ? 'active' : ''; ?>"
                                   data-section="infrastructure">
                                    <i class="fas fa-building"></i> Infrastructure
                                </a>
                            </li>
                            <li>
                                <a href="?section=facilities" 
                                   class="<?php echo $section == 'facilities' ? 'active' : ''; ?>"
                                   data-section="facilities">
                                    <i class="fas fa-cogs"></i> Facilities
                                </a>
                            </li>
                            <li>
                                <a href="?section=achievements" 
                                   class="<?php echo $section == 'achievements' ? 'active' : ''; ?>"
                                   data-section="achievements">
                                    <i class="fas fa-trophy"></i> Achievements
                                </a>
                            </li>
                            <li>
                                <a href="?section=placements" 
                                   class="<?php echo $section == 'placements' ? 'active' : ''; ?>"
                                   data-section="placements">
                                    <i class="fas fa-briefcase"></i> Placements
                                </a>
                            </li>
                            <li>
                                <a href="?section=campus-life" 
                                   class="<?php echo $section == 'campus-life' ? 'active' : ''; ?>"
                                   data-section="campus-life">
                                    <i class="fas fa-university"></i> Campus Life
                                </a>
                            </li>
                            <li>
                                <a href="?section=contact" 
                                   class="<?php echo $section == 'contact' ? 'active' : ''; ?>"
                                   data-section="contact">
                                    <i class="fas fa-map-marker-alt"></i> Contact Us
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>

                <!-- Right Content Area -->
                <main class="about-main-content">
                    <div id="content-area">
                        <?php include 'about-sections/' . $section . '.php'; ?>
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
                        <li><a href="about-us.php">About Us</a></li>
                        <li><a href="news-events.html">News & Events</a></li>
                        <li><a href="?section=contact">Contact</a></li>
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
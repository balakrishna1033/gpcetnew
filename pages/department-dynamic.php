<?php
// Get department code from URL parameter
$dept_code = isset($_GET['dept']) ? strtolower($_GET['dept']) : 'cse';
$section = isset($_GET['section']) ? $_GET['section'] : 'home';

// Department configuration
$departments = [
    'cse' => [
        'name' => 'Computer Science & Engineering',
        'code' => 'CSE',
        'color' => '#3498db'
    ],
    'ece' => [
        'name' => 'Electronics & Communication Engineering',
        'code' => 'ECE',
        'color' => '#3498db'
    ],
    'eee' => [
        'name' => 'Electrical & Electronics Engineering',
        'code' => 'EEE',
        'color' => '#3498db'
    ],
    'mech' => [
        'name' => 'Mechanical Engineering',
        'code' => 'MECH',
        'color' => '#3498db'
    ],
    'civil' => [
        'name' => 'Civil Engineering',
        'code' => 'CIVIL',
        'color' => '#3498db'
    ],
    'chem' => [
        'name' => 'Chemical Engineering',
        'code' => 'CHEM',
        'color' => '#3498db'
    ]
];

$current_dept = $departments[$dept_code] ?? $departments['cse'];

// Include database connection for dynamic content
require_once '../config/database.php';
$database = new Database();
$conn = $database->getConnection();

// Fetch department data
try {
    $stmt = $conn->prepare("SELECT * FROM departments WHERE code = ? LIMIT 1");
    $stmt->execute([$current_dept['code']]);
    $dept_data = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dept_data = null;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_dept['name']; ?> - GPCET</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/department-dynamic.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <!-- Top Header with NAAC and NBA -->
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
                        <li><a href="../index.html" class="nav-link home-link">HOME</a></li>
                        <li><a href="#about" class="nav-link">ABOUT US</a></li>
                        <li><a href="#academics" class="nav-link">ACADEMICS</a></li>
                        <li class="dropdown">
                            <a href="#departments" class="nav-link dropdown-toggle">DEPARTMENTS <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="department-dynamic.php?dept=cse&section=home">Computer Science &
                                        Engineering</a></li>
                                <li><a href="department-dynamic.php?dept=MECH&section=home">Mechanical
                                        Engineering</a></li>
                                <li><a href="department-dynamic.php?dept=EEE&section=home">Electrical &
                                        Electronics Engineering</a></li>
                                <li><a href="department-dynamic.php?dept=CIVIL&section=home">Civil Engineering</a>
                                </li>
                                <li><a href="department-dynamic.php?dept=ECE&section=home">Electronics &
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
    <br><br>
    <br>
    <br><br>


    <!-- Department Page Layout -->
    <div class="department-page">
        <div class="container">
            <!-- Department Header -->
            <div class="dept-header"
                style="background: linear-gradient(135deg, <?php echo $current_dept['color']; ?> 0%, <?php echo $current_dept['color']; ?>dd 100%);">
                <h1><?php echo $current_dept['name']; ?></h1>
                <p class="dept-code"><?php echo $current_dept['code']; ?></p>
            </div>

            <div class="dept-content-wrapper">
                <!-- Left Sidebar Menu -->
                <aside class="dept-sidebar">
                    <nav class="dept-nav">
                        <ul>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=home"
                                    class="<?php echo $section == 'home' ? 'active' : ''; ?>" data-section="home">
                                    <i class="fas fa-home"></i> Home
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=about"
                                    class="<?php echo $section == 'about' ? 'active' : ''; ?>" data-section="about">
                                    <i class="fas fa-info-circle"></i> About Department
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=vision-mission"
                                    class="<?php echo $section == 'vision-mission' ? 'active' : ''; ?>"
                                    data-section="vision-mission">
                                    <i class="fas fa-eye"></i> Vision & Mission
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=peo-po-pso"
                                    class="<?php echo $section == 'peo-po-pso' ? 'active' : ''; ?>"
                                    data-section="peo-po-pso">
                                    <i class="fas fa-bullseye"></i> PEO's, PO's & PSO's
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=bos"
                                    class="<?php echo $section == 'bos' ? 'active' : ''; ?>" data-section="bos">
                                    <i class="fas fa-users-cog"></i> Board of Studies
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=faculty"
                                    class="<?php echo $section == 'faculty' ? 'active' : ''; ?>" data-section="faculty">
                                    <i class="fas fa-chalkboard-teacher"></i> Faculty
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=laboratories"
                                    class="<?php echo $section == 'laboratories' ? 'active' : ''; ?>"
                                    data-section="laboratories">
                                    <i class="fas fa-flask"></i> Laboratories
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=events"
                                    class="<?php echo $section == 'events' ? 'active' : ''; ?>" data-section="events">
                                    <i class="fas fa-calendar-alt"></i> Events
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=activities"
                                    class="<?php echo $section == 'activities' ? 'active' : ''; ?>"
                                    data-section="activities">
                                    <i class="fas fa-running"></i> Student Activities
                                </a>
                            </li>
                            <li>
                                <a href="?dept=<?php echo $dept_code; ?>&section=resources"
                                    class="<?php echo $section == 'resources' ? 'active' : ''; ?>"
                                    data-section="resources">
                                    <i class="fas fa-book"></i> Online Resources
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>

                <!-- Right Content Area -->
                <main class="dept-main-content">
                    <div id="content-area">
                        <?php include 'department-sections/' . $section . '.php'; ?>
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
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="news-events.html">News & Events</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Departments</h3>
                    <ul>
                        <li><a href="?dept=cse">Computer Science</a></li>
                        <li><a href="?dept=ece">Electronics & Communication</a></li>
                        <li><a href="?dept=eee">Electrical & Electronics</a></li>
                        <li><a href="?dept=mech">Mechanical</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 G. Pullaiah College of Engineering and Technology. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/main.js"></script>
    <script src="../js/department-dynamic.js"></script>
</body>

</html>
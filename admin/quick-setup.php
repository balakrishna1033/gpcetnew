<?php
require_once '../config/database.php';

echo "<h2>Quick Database Setup for GPCET</h2>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        throw new Exception("Database connection failed!");
    }
    
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Create the essential tables first
    echo "<h3>Creating Essential Tables...</h3>";
    
    // Create ticker_items table
    $tickerTable = "
    CREATE TABLE IF NOT EXISTS ticker_items (
        id INT PRIMARY KEY AUTO_INCREMENT,
        text VARCHAR(200) NOT NULL,
        priority INT DEFAULT 2,
        active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $conn->exec($tickerTable);
    echo "<p>✓ ticker_items table created</p>";
    
    // Create departments table
    $deptTable = "
    CREATE TABLE IF NOT EXISTS departments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        code VARCHAR(10) UNIQUE NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        head_name VARCHAR(255),
        faculty_count INT DEFAULT 0,
        student_count INT DEFAULT 0,
        image_url VARCHAR(500),
        facilities TEXT,
        specializations TEXT,
        achievements TEXT,
        programs TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        status ENUM('active', 'inactive') DEFAULT 'active'
    )";
    
    $conn->exec($deptTable);
    echo "<p>✓ departments table created</p>";
    
    // Create faculty table
    $facultyTable = "
    CREATE TABLE IF NOT EXISTS faculty (
        id INT PRIMARY KEY AUTO_INCREMENT,
        department_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        designation VARCHAR(100) NOT NULL,
        qualification VARCHAR(255),
        specialization TEXT,
        experience_years INT DEFAULT 0,
        email VARCHAR(255),
        phone VARCHAR(20),
        image_url VARCHAR(500),
        research_interests TEXT,
        publications TEXT,
        awards TEXT,
        is_hod BOOLEAN DEFAULT FALSE,
        display_order INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
    )";
    
    $conn->exec($facultyTable);
    echo "<p>✓ faculty table created</p>";
    
    // Create laboratories table
    $labTable = "
    CREATE TABLE IF NOT EXISTS laboratories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        department_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        equipment TEXT,
        features TEXT,
        capacity INT DEFAULT 0,
        image_url VARCHAR(500),
        incharge_faculty_id INT,
        display_order INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
        FOREIGN KEY (incharge_faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
    )";
    
    $conn->exec($labTable);
    echo "<p>✓ laboratories table created</p>";
    
    // Insert sample departments if they don't exist
    $deptCheck = $conn->query("SELECT COUNT(*) as count FROM departments");
    $deptCount = $deptCheck->fetch()['count'];
    
    if ($deptCount == 0) {
        echo "<h3>Adding Sample Departments...</h3>";
        $sampleDepts = [
            ['CSE', 'Computer Science & Engineering', 'Leading the digital revolution with cutting-edge curriculum in AI, ML, and software development.'],
            ['MECH', 'Mechanical Engineering', 'Designing and manufacturing the machines that power our world.'],
            ['EEE', 'Electrical & Electronics Engineering', 'Powering the future with innovations in electronics and electrical systems.'],
            ['CIVIL', 'Civil Engineering', 'Building sustainable infrastructure for tomorrow\'s cities.'],
            ['ECE', 'Electronics & Communication Engineering', 'Connecting the world through advanced communication technologies.'],
            ['CHEM', 'Chemical Engineering', 'Transforming raw materials into valuable products through innovative processes.']
        ];
        
        $stmt = $conn->prepare("INSERT INTO departments (code, name, description, status) VALUES (?, ?, ?, 'active')");
        foreach ($sampleDepts as $dept) {
            $stmt->execute($dept);
        }
        echo "<p>✓ Sample departments added</p>";
    }
    
    // Insert sample ticker items if they don't exist
    $tickerCheck = $conn->query("SELECT COUNT(*) as count FROM ticker_items");
    $tickerCount = $tickerCheck->fetch()['count'];
    
    if ($tickerCount == 0) {
        echo "<h3>Adding Sample Ticker Items...</h3>";
        $sampleTickers = [
            ['🎓 Admissions open for Academic Year 2024-25 - Apply Now!', 4, 1],
            ['🏆 GPCET students win National Level Technical Competition', 3, 1],
            ['📚 New Research Lab inaugurated in Computer Science Department', 2, 1],
            ['🌟 Placement Drive 2024 - 95% students placed in top companies', 3, 1]
        ];
        
        $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
        foreach ($sampleTickers as $ticker) {
            $stmt->execute($ticker);
        }
        echo "<p>✓ Sample ticker items added</p>";
    }
    
    // Create admin_users table if it doesn't exist
    $adminTable = "
    CREATE TABLE IF NOT EXISTS admin_users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(100) UNIQUE NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP,
        status ENUM('active', 'inactive') DEFAULT 'active'
    )";
    
    $conn->exec($adminTable);
    echo "<p>✓ admin_users table created</p>";
    
    // Create admin user if it doesn't exist
    $adminCheck = $conn->prepare("SELECT COUNT(*) as count FROM admin_users WHERE username = 'admin'");
    $adminCheck->execute();
    $adminExists = $adminCheck->fetch()['count'] > 0;
    
    if (!$adminExists) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@gpcet.edu', $hashedPassword, 'System Administrator', 'super_admin']);
        echo "<p>✓ Admin user created (Username: admin, Password: admin123)</p>";
    }
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #c3e6cb;'>";
    echo "<h3 style='color: #155724;'>🎉 Quick Setup Complete!</h3>";
    echo "<p>Essential tables have been created. You can now test:</p>";
    echo "<ul>";
    echo "<li><a href='ticker.php'>News Ticker Management</a></li>";
    echo "<li><a href='manage-faculty.php'>Faculty Management</a></li>";
    echo "<li><a href='manage-labs.php'>Laboratory Management</a></li>";
    echo "<li><a href='login.php'>Admin Login</a> (admin/admin123)</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #f5c6cb;'>";
    echo "<h3 style='color: #721c24;'>❌ Setup Error</h3>";
    echo "<p style='color: #721c24;'>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3 {
    color: #2c3e50;
}
p {
    line-height: 1.6;
}
a {
    color: #3498db;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
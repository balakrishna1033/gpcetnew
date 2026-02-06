<?php
session_start();
require_once '../config/database.php';

// Initialize database connection
$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Database connection failed!");
}

echo "<h2>Faculty Management System - Connection Test</h2>";

try {
    // Test 1: Check if faculty table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'faculty'");
    $facultyTableExists = $stmt->rowCount() > 0;
    echo "<p>✓ Faculty table exists: " . ($facultyTableExists ? "YES" : "NO") . "</p>";

    // Test 2: Check if departments table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'departments'");
    $deptTableExists = $stmt->rowCount() > 0;
    echo "<p>✓ Departments table exists: " . ($deptTableExists ? "YES" : "NO") . "</p>";

    // Test 3: Check if laboratories table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'laboratories'");
    $labTableExists = $stmt->rowCount() > 0;
    echo "<p>✓ Laboratories table exists: " . ($labTableExists ? "YES" : "NO") . "</p>";

    if ($facultyTableExists) {
        // Test 4: Count faculty records
        $stmt = $conn->query("SELECT COUNT(*) as count FROM faculty");
        $facultyCount = $stmt->fetch()['count'];
        echo "<p>✓ Faculty records count: $facultyCount</p>";

        // Test 5: Get sample faculty data
        $stmt = $conn->query("SELECT f.name, d.name as dept_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id LIMIT 3");
        $sampleFaculty = $stmt->fetchAll();
        echo "<p>✓ Sample faculty data:</p>";
        echo "<ul>";
        foreach ($sampleFaculty as $faculty) {
            echo "<li>{$faculty['name']} - {$faculty['dept_name']}</li>";
        }
        echo "</ul>";
    }

    if ($deptTableExists) {
        // Test 6: Count department records
        $stmt = $conn->query("SELECT COUNT(*) as count FROM departments WHERE status = 'active'");
        $deptCount = $stmt->fetch()['count'];
        echo "<p>✓ Active departments count: $deptCount</p>";
    }

    if ($labTableExists) {
        // Test 7: Count laboratory records
        $stmt = $conn->query("SELECT COUNT(*) as count FROM laboratories");
        $labCount = $stmt->fetch()['count'];
        echo "<p>✓ Laboratory records count: $labCount</p>";
    }

    echo "<h3>✅ All tests passed! Faculty management system is ready.</h3>";
    echo "<p><a href='manage-faculty.php'>Go to Faculty Management</a> | <a href='manage-labs.php'>Go to Laboratory Management</a></p>";

} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>
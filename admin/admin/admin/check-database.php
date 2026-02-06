<?php
require_once '../config/database.php';

echo "<h2>GPCET Database Status Check</h2>";

try {
    // Initialize database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        throw new Exception("Database connection failed!");
    }
    
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Check if database exists
    $stmt = $conn->query("SELECT DATABASE() as db_name");
    $currentDb = $stmt->fetch()['db_name'];
    echo "<p>📊 Current database: <strong>$currentDb</strong></p>";
    
    // List all tables
    echo "<h3>Available Tables:</h3>";
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<p style='color: red;'>❌ No tables found in database. <a href='setup-database.php'>Run Database Setup</a></p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            try {
                $countStmt = $conn->query("SELECT COUNT(*) as count FROM `$table`");
                $count = $countStmt->fetch()['count'];
                echo "<li><strong>$table</strong> - $count records</li>";
            } catch (PDOException $e) {
                echo "<li><strong>$table</strong> - Error reading table</li>";
            }
        }
        echo "</ul>";
    }
    
    // Check required tables
    echo "<h3>Required Tables Check:</h3>";
    $requiredTables = [
        'departments' => 'Department information',
        'faculty' => 'Faculty members data',
        'laboratories' => 'Laboratory information',
        'news' => 'News articles',
        'events' => 'Events data',
        'banners' => 'Homepage banners',
        'ticker_items' => 'News ticker items',
        'contact_messages' => 'Contact form messages',
        'admin_users' => 'Admin user accounts'
    ];
    
    $missingTables = [];
    foreach ($requiredTables as $table => $description) {
        if (in_array($table, $tables)) {
            echo "<p style='color: green;'>✅ $table - $description</p>";
        } else {
            echo "<p style='color: red;'>❌ $table - $description (MISSING)</p>";
            $missingTables[] = $table;
        }
    }
    
    if (!empty($missingTables)) {
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>⚠️ Missing Tables Detected</h4>";
        echo "<p>The following tables are missing: " . implode(', ', $missingTables) . "</p>";
        echo "<p><strong>Solution:</strong> <a href='setup-database.php'>Run Database Setup</a> to create all required tables.</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>🎉 All Required Tables Present</h4>";
        echo "<p>Your database is properly set up and ready to use!</p>";
        echo "<p><a href='login.php'>Go to Admin Login</a></p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>❌ Database Error</h4>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Possible solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check database configuration in config/database.php</li>";
    echo "<li>Ensure the 'engineering_college' database exists</li>";
    echo "</ul>";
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
h2, h3, h4 {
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
ul {
    line-height: 1.8;
}
</style>
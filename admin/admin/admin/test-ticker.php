<?php
require_once '../config/database.php';

echo "<h2>Ticker System Test</h2>";

try {
    // Test database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        throw new Exception("Database connection failed!");
    }
    
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Check if ticker_items table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'ticker_items'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        echo "<p style='color: orange;'>⚠️ ticker_items table doesn't exist. Creating it now...</p>";
        
        // Create the ticker_items table
        $createTable = "
        CREATE TABLE ticker_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            text VARCHAR(200) NOT NULL,
            priority INT DEFAULT 2,
            active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $conn->exec($createTable);
        echo "<p style='color: green;'>✅ ticker_items table created successfully</p>";
        
        // Insert sample data
        $sampleData = [
            ['🎓 Admissions open for Academic Year 2024-25 - Apply Now!', 4, 1],
            ['🏆 GPCET students win National Level Technical Competition', 3, 1],
            ['📚 New Research Lab inaugurated in Computer Science Department', 2, 1],
            ['🌟 Placement Drive 2024 - 95% students placed in top companies', 3, 1],
            ['🚀 Startup Incubation Center now accepting applications', 3, 1]
        ];
        
        $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
        foreach ($sampleData as $data) {
            $stmt->execute($data);
        }
        echo "<p style='color: green;'>✅ Sample ticker data inserted</p>";
    } else {
        echo "<p style='color: green;'>✅ ticker_items table exists</p>";
    }
    
    // Test reading ticker items
    $query = "SELECT * FROM ticker_items ORDER BY priority DESC, created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $ticker_items = $stmt->fetchAll();
    
    echo "<h3>Current Ticker Items:</h3>";
    if (empty($ticker_items)) {
        echo "<p>No ticker items found.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Text</th><th>Priority</th><th>Active</th><th>Created</th></tr>";
        foreach ($ticker_items as $item) {
            $activeText = $item['active'] ? 'Yes' : 'No';
            echo "<tr>";
            echo "<td>{$item['id']}</td>";
            echo "<td>" . htmlspecialchars($item['text']) . "</td>";
            echo "<td>{$item['priority']}</td>";
            echo "<td>$activeText</td>";
            echo "<td>{$item['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test adding a new ticker item
    echo "<h3>Test Adding New Ticker Item:</h3>";
    $testText = "🧪 Test ticker item created at " . date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO ticker_items (text, priority, active) VALUES (?, ?, ?)");
    $stmt->execute([$testText, 2, 1]);
    echo "<p style='color: green;'>✅ Test ticker item added successfully</p>";
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #155724;'>🎉 Ticker System Test Complete!</h3>";
    echo "<p>The ticker system is working correctly. You can now:</p>";
    echo "<ul>";
    echo "<li><a href='ticker.php'>Go to Ticker Management</a></li>";
    echo "<li><a href='../index.html'>View Ticker on Homepage</a> (if integrated)</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #721c24;'>❌ Test Failed</h3>";
    echo "<p style='color: #721c24;'>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Troubleshooting:</strong></p>";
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
table {
    margin: 20px 0;
}
th, td {
    padding: 8px 12px;
    text-align: left;
}
th {
    background: #f8f9fa;
}
</style>
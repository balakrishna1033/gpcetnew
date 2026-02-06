<?php
session_start();
require_once '../config/database.php';

// Initialize database connection
$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Database connection failed!");
}

echo "<h2>GPCET Database Setup</h2>";
echo "<p>Setting up the database tables and initial data...</p>";

try {
    // Read the schema file
    $schemaFile = '../database/schema.sql';
    if (!file_exists($schemaFile)) {
        throw new Exception("Schema file not found: $schemaFile");
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Split the SQL into individual statements
    $statements = explode(';', $sql);
    
    $successCount = 0;
    $errorCount = 0;
    
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>Executing SQL Statements:</h3>";
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue; // Skip empty statements and comments
        }
        
        try {
            $conn->exec($statement);
            $successCount++;
            
            // Show table creation messages
            if (stripos($statement, 'CREATE TABLE') !== false) {
                preg_match('/CREATE TABLE\s+(\w+)/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo "<p style='color: green;'>✓ Created table: {$matches[1]}</p>";
                }
            } elseif (stripos($statement, 'INSERT INTO') !== false) {
                preg_match('/INSERT INTO\s+(\w+)/i', $statement, $matches);
                if (isset($matches[1])) {
                    echo "<p style='color: blue;'>✓ Inserted data into: {$matches[1]}</p>";
                }
            }
            
        } catch (PDOException $e) {
            $errorCount++;
            // Only show error if it's not about table already existing
            if (strpos($e->getMessage(), 'already exists') === false && 
                strpos($e->getMessage(), 'Duplicate entry') === false) {
                echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    echo "</div>";
    
    echo "<h3>Setup Summary:</h3>";
    echo "<p>✅ Successful operations: $successCount</p>";
    if ($errorCount > 0) {
        echo "<p>⚠️ Errors (mostly duplicates): $errorCount</p>";
    }
    
    // Verify important tables
    echo "<h3>Table Verification:</h3>";
    $requiredTables = [
        'departments', 'faculty', 'laboratories', 'news', 'events', 
        'banners', 'ticker_items', 'contact_messages', 'admin_users'
    ];
    
    foreach ($requiredTables as $table) {
        try {
            $stmt = $conn->query("SHOW TABLES LIKE '$table'");
            $exists = $stmt->rowCount() > 0;
            
            if ($exists) {
                // Get row count
                $countStmt = $conn->query("SELECT COUNT(*) as count FROM $table");
                $count = $countStmt->fetch()['count'];
                echo "<p style='color: green;'>✓ Table '$table' exists with $count records</p>";
            } else {
                echo "<p style='color: red;'>❌ Table '$table' does not exist</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
        }
    }
    
    // Create admin user if it doesn't exist
    echo "<h3>Admin User Setup:</h3>";
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM admin_users WHERE username = 'admin'");
        $stmt->execute();
        $adminExists = $stmt->fetch()['count'] > 0;
        
        if (!$adminExists) {
            // Create admin user with hashed password
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['admin', 'admin@gpcet.edu', $hashedPassword, 'System Administrator', 'super_admin']);
            echo "<p style='color: green;'>✓ Admin user created successfully</p>";
            echo "<p><strong>Login credentials:</strong><br>Username: admin<br>Password: admin123</p>";
        } else {
            echo "<p style='color: blue;'>ℹ️ Admin user already exists</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Error setting up admin user: " . $e->getMessage() . "</p>";
    }
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #c3e6cb;'>";
    echo "<h3 style='color: #155724;'>🎉 Database Setup Complete!</h3>";
    echo "<p>Your GPCET database has been set up successfully. You can now:</p>";
    echo "<ul>";
    echo "<li><a href='login.php'>Login to Admin Panel</a> (Username: admin, Password: admin123)</li>";
    echo "<li><a href='manage-faculty.php'>Manage Faculty</a></li>";
    echo "<li><a href='manage-labs.php'>Manage Laboratories</a></li>";
    echo "<li><a href='ticker.php'>Manage News Ticker</a></li>";
    echo "<li><a href='index.php'>Go to Dashboard</a></li>";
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
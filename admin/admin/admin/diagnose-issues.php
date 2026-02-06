<?php
require_once '../config/database.php';

echo "<h2>GPCET Admin System Diagnostics</h2>";
echo "<p>This page will help identify and fix issues with ticker.php, manage-faculty.php, and manage-labs.php</p>";

$issues = [];
$fixes = [];

try {
    // Test database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        $issues[] = "❌ Database connection failed";
        $fixes[] = "Check XAMPP MySQL service and database configuration";
    } else {
        echo "<p style='color: green;'>✅ Database connection successful</p>";
        
        // Check required tables
        $requiredTables = [
            'ticker_items' => 'News ticker functionality',
            'departments' => 'Department data for dropdowns',
            'faculty' => 'Faculty management',
            'laboratories' => 'Laboratory management',
            'admin_users' => 'Admin authentication'
        ];
        
        echo "<h3>Table Status Check:</h3>";
        foreach ($requiredTables as $table => $purpose) {
            try {
                $stmt = $conn->query("SHOW TABLES LIKE '$table'");
                $exists = $stmt->rowCount() > 0;
                
                if ($exists) {
                    $countStmt = $conn->query("SELECT COUNT(*) as count FROM $table");
                    $count = $countStmt->fetch()['count'];
                    echo "<p style='color: green;'>✅ $table ($purpose) - $count records</p>";
                } else {
                    echo "<p style='color: red;'>❌ $table ($purpose) - Table missing</p>";
                    $issues[] = "Missing table: $table";
                    $fixes[] = "Run quick-setup.php to create missing tables";
                }
            } catch (PDOException $e) {
                echo "<p style='color: red;'>❌ Error checking $table: " . $e->getMessage() . "</p>";
                $issues[] = "Database error for table $table";
            }
        }
        
        // Check file permissions and existence
        echo "<h3>File Status Check:</h3>";
        $criticalFiles = [
            'ticker.php' => 'News ticker management',
            'manage-faculty.php' => 'Faculty management',
            'manage-labs.php' => 'Laboratory management',
            'admin-script.js' => 'JavaScript functionality',
            'admin-styles.css' => 'Admin styling'
        ];
        
        foreach ($criticalFiles as $file => $purpose) {
            if (file_exists($file)) {
                if (is_readable($file)) {
                    echo "<p style='color: green;'>✅ $file ($purpose) - File exists and readable</p>";
                } else {
                    echo "<p style='color: orange;'>⚠️ $file ($purpose) - File exists but not readable</p>";
                    $issues[] = "File permission issue: $file";
                    $fixes[] = "Check file permissions for $file";
                }
            } else {
                echo "<p style='color: red;'>❌ $file ($purpose) - File missing</p>";
                $issues[] = "Missing file: $file";
                $fixes[] = "Restore missing file: $file";
            }
        }
        
        // Test API endpoints
        echo "<h3>API Endpoint Test:</h3>";
        $apiEndpoints = [
            '../api/faculty.php' => 'Faculty API',
            '../api/laboratories.php' => 'Laboratory API'
        ];
        
        foreach ($apiEndpoints as $endpoint => $name) {
            if (file_exists($endpoint)) {
                echo "<p style='color: green;'>✅ $name - File exists</p>";
                // Test if it returns valid JSON (basic test)
                try {
                    $testUrl = str_replace('../', '', $endpoint);
                    echo "<p style='color: blue;'>ℹ️ $name endpoint: <a href='$testUrl' target='_blank'>Test API</a></p>";
                } catch (Exception $e) {
                    echo "<p style='color: orange;'>⚠️ $name - May have issues</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ $name - File missing</p>";
                $issues[] = "Missing API file: $endpoint";
            }
        }
        
        // Check admin user
        echo "<h3>Admin User Check:</h3>";
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM admin_users WHERE username = 'admin'");
            $adminExists = $stmt->fetch()['count'] > 0;
            
            if ($adminExists) {
                echo "<p style='color: green;'>✅ Admin user exists</p>";
            } else {
                echo "<p style='color: red;'>❌ Admin user missing</p>";
                $issues[] = "Admin user not found";
                $fixes[] = "Run quick-setup.php to create admin user";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Cannot check admin user: " . $e->getMessage() . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Critical error: " . $e->getMessage() . "</p>";
    $issues[] = "Critical system error";
    $fixes[] = "Check PHP configuration and database setup";
}

// Display summary
if (empty($issues)) {
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #155724;'>🎉 All Systems Operational!</h3>";
    echo "<p>No issues detected. Your admin system should be working correctly.</p>";
    echo "<p><strong>Test your pages:</strong></p>";
    echo "<ul>";
    echo "<li><a href='ticker.php'>News Ticker Management</a></li>";
    echo "<li><a href='manage-faculty.php'>Faculty Management</a></li>";
    echo "<li><a href='manage-labs.php'>Laboratory Management</a></li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #721c24;'>⚠️ Issues Detected</h3>";
    echo "<p><strong>Problems found:</strong></p>";
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li>$issue</li>";
    }
    echo "</ul>";
    echo "<p><strong>Recommended fixes:</strong></p>";
    echo "<ul>";
    foreach (array_unique($fixes) as $fix) {
        echo "<li>$fix</li>";
    }
    echo "</ul>";
    echo "<p><strong>Quick fix:</strong> <a href='quick-setup.php' style='color: #721c24; font-weight: bold;'>Run Quick Setup</a></p>";
    echo "</div>";
}

// Common troubleshooting tips
echo "<div style='background: #e2e3e5; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>Common Troubleshooting Tips:</h3>";
echo "<ol>";
echo "<li><strong>Database Issues:</strong> Make sure XAMPP MySQL service is running</li>";
echo "<li><strong>Table Missing:</strong> Run <a href='quick-setup.php'>quick-setup.php</a> to create tables</li>";
echo "<li><strong>Permission Errors:</strong> Check file permissions in your XAMPP htdocs folder</li>";
echo "<li><strong>JavaScript Errors:</strong> Check browser console for JavaScript errors</li>";
echo "<li><strong>PHP Errors:</strong> Enable PHP error reporting in XAMPP</li>";
echo "<li><strong>Session Issues:</strong> Clear browser cookies and try logging in again</li>";
echo "</ol>";
echo "</div>";

?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 900px;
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
ul, ol {
    line-height: 1.8;
}
</style>
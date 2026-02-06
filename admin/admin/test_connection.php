<?php
/**
 * Database Connection Test Script
 */

require_once '../config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green;'>✓ Database connection successful!</p>";
        
        // Test if admin_users table exists
        $tableQuery = "SHOW TABLES LIKE 'admin_users'";
        $tableStmt = $conn->prepare($tableQuery);
        $tableStmt->execute();
        
        if ($tableStmt->fetch()) {
            echo "<p style='color: green;'>✓ admin_users table exists</p>";
            
            // Check if admin user exists
            $userQuery = "SELECT id, username, full_name, role, status FROM admin_users WHERE username = 'admin'";
            $userStmt = $conn->prepare($userQuery);
            $userStmt->execute();
            $user = $userStmt->fetch();
            
            if ($user) {
                echo "<p style='color: green;'>✓ Admin user found</p>";
                echo "<pre>";
                print_r($user);
                echo "</pre>";
                
                // Test password verification
                $testPassword = 'admin123';
                $hashQuery = "SELECT password_hash FROM admin_users WHERE username = 'admin'";
                $hashStmt = $conn->prepare($hashQuery);
                $hashStmt->execute();
                $hashResult = $hashStmt->fetch();
                
                if ($hashResult) {
                    $isValid = password_verify($testPassword, $hashResult['password_hash']);
                    echo "<p>Password verification test: " . ($isValid ? "<span style='color: green;'>✓ PASS</span>" : "<span style='color: red;'>✗ FAIL</span>") . "</p>";
                    
                    if (!$isValid) {
                        echo "<p style='color: orange;'>⚠ Password hash needs to be updated. <a href='create_admin.php'>Click here to fix</a></p>";
                    }
                }
            } else {
                echo "<p style='color: red;'>✗ Admin user not found. <a href='create_admin.php'>Click here to create</a></p>";
            }
        } else {
            echo "<p style='color: red;'>✗ admin_users table does not exist. Please run the database schema.</p>";
        }
        
        // Test other tables
        $tables = ['departments', 'news', 'events', 'newsletter_subscriptions', 'contact_messages'];
        foreach ($tables as $table) {
            $tableQuery = "SHOW TABLES LIKE '$table'";
            $tableStmt = $conn->prepare($tableQuery);
            $tableStmt->execute();
            
            if ($tableStmt->fetch()) {
                echo "<p style='color: green;'>✓ $table table exists</p>";
            } else {
                echo "<p style='color: red;'>✗ $table table missing</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>✗ Database connection failed</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/database.php</p>";
} catch(Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>← Back to Login</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
pre { background: #f5f5f5; padding: 10px; border-radius: 4px; }
</style>
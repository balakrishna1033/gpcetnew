<?php
/**
 * Admin User Creation Script
 * Run this once to create the default admin user
 */

require_once '../config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Check if admin user already exists
    $checkQuery = "SELECT id FROM admin_users WHERE username = 'admin'";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->execute();
    
    if ($checkStmt->fetch()) {
        echo "Admin user already exists. Updating password...\n";
        
        // Update existing admin user
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $updateQuery = "UPDATE admin_users SET password_hash = :password_hash WHERE username = 'admin'";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':password_hash', $password_hash);
        
        if ($updateStmt->execute()) {
            echo "Admin password updated successfully!\n";
        } else {
            echo "Failed to update admin password.\n";
        }
    } else {
        echo "Creating new admin user...\n";
        
        // Create new admin user
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insertQuery = "INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES ('admin', 'admin@techengcollege.edu', :password_hash, 'System Administrator', 'super_admin')";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':password_hash', $password_hash);
        
        if ($insertStmt->execute()) {
            echo "Admin user created successfully!\n";
        } else {
            echo "Failed to create admin user.\n";
        }
    }
    
    echo "\nLogin Credentials:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "\nGenerated password hash: " . password_hash('admin123', PASSWORD_DEFAULT) . "\n";
    
} catch(PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
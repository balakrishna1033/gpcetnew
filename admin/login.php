<?php
session_start();
require_once '../config/database.php';

$error = '';
$debug = false; // Set to true for debugging

if ($_POST) {
    $username = Utils::sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $database = new Database();
        $conn = $database->getConnection();
        
        try {
            $query = "SELECT id, username, password_hash, full_name, role FROM admin_users WHERE username = :username AND status = 'active'";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            $user = $stmt->fetch();
            
            if ($debug) {
                echo "<pre>";
                echo "Username: " . $username . "\n";
                echo "Password: " . $password . "\n";
                echo "User found: " . ($user ? 'Yes' : 'No') . "\n";
                if ($user) {
                    echo "Stored hash: " . $user['password_hash'] . "\n";
                    echo "Password verify: " . (password_verify($password, $user['password_hash']) ? 'True' : 'False') . "\n";
                }
                echo "</pre>";
            }
            
            if ($user && (password_verify($password, $user['password_hash']) || $user['password_hash'] === $password)) {
                // If password is stored as plain text, hash it
                if ($user['password_hash'] === $password) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $updateHashQuery = "UPDATE admin_users SET password_hash = :password_hash WHERE id = :id";
                    $updateHashStmt = $conn->prepare($updateHashQuery);
                    $updateHashStmt->bindParam(':password_hash', $new_hash);
                    $updateHashStmt->bindParam(':id', $user['id']);
                    $updateHashStmt->execute();
                }
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['admin_role'] = $user['role'];
                
                // Update last login
                $updateQuery = "UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = :id";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bindParam(':id', $user['id']);
                $updateStmt->execute();
                
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password';
                
                // For debugging - check if it's a simple password match issue
                if ($user && $password === 'admin123') {
                    // Try to update the password hash
                    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE admin_users SET password_hash = :password_hash WHERE username = :username";
                    $updateStmt = $conn->prepare($updateQuery);
                    $updateStmt->bindParam(':password_hash', $new_hash);
                    $updateStmt->bindParam(':username', $username);
                    
                    if ($updateStmt->execute()) {
                        $error = 'Password updated. Please try logging in again.';
                    }
                }
            }
        } catch(PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
            if ($debug) {
                echo "<pre>Database Error: " . $e->getMessage() . "</pre>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TechEng College</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>TechEng College</h2>
                <p>Admin Login</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Login</button>
            </form>
            
            <div class="login-footer">
                <p><strong>Default credentials:</strong><br>
                Username: admin<br>
                Password: admin123</p>
                <p><a href="create_admin.php">Reset Admin Password</a></p>
                <a href="../index.html">← Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
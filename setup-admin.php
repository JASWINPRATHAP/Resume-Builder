<?php
/**
 * Admin Password Setup Helper
 * Run this once to set/update admin password
 * 
 * Usage: http://localhost/resumebuilder/setup-admin.php
 * 
 * SECURITY: Delete this file after use!
 */

require_once 'db/connection.php';

// Only allow if database is accessible
try {
    $db = getDB();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? 'admin');
        $password = $_POST['password'] ?? '';
        $email = trim($_POST['email'] ?? 'admin@resumebuilder.com');
        
        if (empty($password)) {
            $error = 'Password is required';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if admin exists
            $stmt = $db->prepare("SELECT id FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Update existing
                $stmt = $db->prepare("UPDATE admin SET password = ?, email = ? WHERE username = ?");
                $stmt->execute([$hashed_password, $email, $username]);
                $message = "Admin password updated successfully!";
            } else {
                // Create new
                $stmt = $db->prepare("INSERT INTO admin (username, password, email) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $email]);
                $message = "Admin account created successfully!";
            }
        }
    }
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            background: #6366f1;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #4f46e5;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Password Setup</h1>
        
        <div class="warning">
            ⚠️ <strong>Security Notice:</strong> Delete this file after setting up your admin account!
        </div>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
                <br><br>
                <strong>Username:</strong> <?php echo htmlspecialchars($username); ?><br>
                <strong>Password:</strong> (hidden for security)
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="admin" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="admin@resumebuilder.com" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6">
            </div>
            
            <button type="submit">Set Admin Password</button>
        </form>
        
        <p style="margin-top: 20px; color: #666; font-size: 12px;">
            After setting up, login at: <a href="admin/admin-login.php">Admin Login</a>
        </p>
    </div>
</body>
</html>


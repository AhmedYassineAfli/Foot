<?php
session_start();
require_once('connexion.php');

// Verify token
if (!isset($_GET['token'])) {
    header('Location: login.php');
    exit();
}

$token = $_GET['token'];
$error = null;
$success = null;

try {
    $connection = new PDO($dsn, $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check token in client table
    $stmtClient = $connection->prepare("SELECT * FROM client WHERE reset_token = :token AND reset_expiry > NOW()");
    $stmtClient->execute([':token' => $token]);
    $user = $stmtClient->fetch(PDO::FETCH_ASSOC);
    $table = 'client';

    // If not found in client table, check admin table
    if (!$user) {
        $stmtAdmin = $connection->prepare("SELECT * FROM adminn WHERE reset_token = :token AND reset_expiry > NOW()");
        $stmtAdmin->execute([':token' => $token]);
        $user = $stmtAdmin->fetch(PDO::FETCH_ASSOC);
        $table = 'adminn';
    }

    if (!$user) {
        $error = "Invalid or expired reset link. Please request a new one.";
    }

    // Handle form submission
    if (isset($_POST['submit']) && !$error) {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            // Update password and clear reset token
            $stmt = $connection->prepare("UPDATE $table SET password = :password, reset_token = NULL, reset_expiry = NULL WHERE reset_token = :token");
            $stmt->execute([
                ':password' => $password,
                ':token' => $token
            ]);

            $success = "Password has been reset successfully. You can now login with your new password.";
        }
    }

} catch (PDOException $e) {
    $error = "An error occurred. Please try again later.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>New Password - Urbain_foot</title>
</head>
<body>
    <div class="container">
        <!-- Left Panel -->
        <div class="welcome-panel">
            <div class="welcome-content">
                <h1>Create<br>New Password</h1>
                <p>Your new password must be different from previously used passwords.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Right Panel - New Password Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2>New Password</h2>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <p><a href="register.php">Click here to login</a></p>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="input-group">
                        <input type="password" name="password" required 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               placeholder="New Password"
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                    </div>
                    <div class="input-group">
                        <input type="password" name="confirm_password" required 
                               placeholder="Confirm New Password">
                    </div>
                    <div class="button-group">
                        <button type="button" onclick="window.location.href='register.php'" class="btn-signup">Cancel</button>
                        <button type="submit" name="submit" class="btn-submit">Update Password</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 
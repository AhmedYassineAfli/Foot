<?php
session_start();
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
    <title>Reset Password - Urbain_foot</title>
</head>
<body>
    <div class="container">
        <!-- Left Panel -->
        <div class="welcome-panel">
            <div class="welcome-content">
                <h1>Reset<br>Password</h1>
                <p>Don't worry! It happens. Please enter the email address associated with your account.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Right Panel - Reset Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2>Forgot Password?</h2>
            </div>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <form action="reset_process.php" method="post">
                <div class="input-group">
                    <input type="email" name="email" required placeholder="Enter your email address"/>
                </div>
                <div class="button-group">
                    <button type="button" onclick="window.location.href='register.php'" class="btn-signup">Back to Login</button>
                    <button type="submit" onclick="window.location.href='forget_password.php'" name="reset" class="btn-submit">Reset Password</button>
                </div>
                <p class="register-link">
                    Remember your password? <a href="register.php">Login here</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html> 
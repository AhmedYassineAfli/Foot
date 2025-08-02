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
    <title>Sign In - My Urbain</title>
</head>
<body>
    <div class="container">
        <!-- Left Panel - Welcome Back -->
        <div class="welcome-panel">
            <div class="welcome-content">
                <h1>Welcome<br>Back</h1>
                <p>It's great to have you back, looking forward to your next booking</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Right Panel - Sign In Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2>Sign in</h2>
            </div>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <form action="" method="post">
                <div class="input-group">
                    <input type="email" name="email" required placeholder="Email"/>
                </div><br>
                <div class="input-group">
                    <input type="password" name="password" required placeholder="Password"/>
                </div><br>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forget_password.php" class="forgot-password">Forgot password?</a>
                </div>
                <div class="button-group">
                    <button type="button" onclick="window.location.href='inscrir.php'" class="btn-signup">Sign up</button>
                    <button type="submit" name="envoyer" class="btn-submit">Sign in</button>
                </div>
                <p class="register-link">
                    By signing in, you agree to our <a href="#">Terms and Conditions</a> & <a href="#">Privacy Policy</a>
                </p>
            </form>
        </div>
    </div>

    <?php
    require_once('config/db.php');

    try {
        if (isset($_POST['envoyer'])) {
            $email = trim($_POST['email']);
            $pass = trim($_POST['password']);

            $connection = getDBConnection();
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check in CLIENT table
            $stmtClient = $connection->prepare("SELECT * FROM client WHERE email = :email AND password = :password");
            $stmtClient->execute([
                ':email' => $email,
                ':password' => $pass
            ]);
            $client = $stmtClient->fetch(PDO::FETCH_ASSOC);

            if ($client) {
                $_SESSION['id'] = $client['id'];
                $_SESSION['firstname'] = $client['firstname'];
                $_SESSION['lastname'] = $client['lastname'];
                $_SESSION['email'] = $client['email'];
                $_SESSION['telephone'] = $client['telephone'];
                $_SESSION['role'] = 'client';
                header('Location: index.php');
                exit();
            }

            // Check in ADMINN table
            $stmtAdmin = $connection->prepare("SELECT * FROM adminn WHERE email = :email AND password = :password");
            $stmtAdmin->execute([
                ':email' => $email,
                ':password' => $pass
            ]);
            $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                $_SESSION['id_ad'] = $admin['id_ad'];
                $_SESSION['firstname_ad'] = $admin['firstname_ad'];
                $_SESSION['lastname'] = $admin['lastname'];
                $_SESSION['email'] = $admin['email'];
                $_SESSION['telephone'] = $admin['telephone'];
                $_SESSION['role'] = 'admin';
                header('Location: admin/admin_dashboard.php');
                exit();
            }

            $_SESSION['error'] = 'Invalid email or password';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Connection error: ' . $e->getMessage();
    }
    ?>
</body>
</html>

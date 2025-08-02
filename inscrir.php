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
    <title>Sign Up - My Urbain</title>
</head>
<body>
    <div class="container">
        <!-- Left Panel - Welcome Image -->
        <div class="welcome-panel">
            <div class="welcome-content">
                <h1>Join<br>Us Now</h1>
                <p>Create your account and start your journey with us today</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Right Panel - Sign Up Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2>Create Account</h2>
            </div>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <form action="register_book.php" method="post">
                <div class="form-row">
                    <div class="input-group">
                        <input type="text" name="firstname" required placeholder="First Name" 
                               pattern="[A-Za-z]{2,}" title="Please enter a valid first name"/>
                    </div>
                    <div class="input-group">
                        <input type="text" name="lastname" required placeholder="Last Name"
                               pattern="[A-Za-z]{2,}" title="Please enter a valid last name"/>
                    </div>
                </div>
                <div class="input-group">
                    <input type="email" name="email" required placeholder="Email Address"/>
                </div><br>
                <div class="input-group">
                    <input type="tel" name="telephone" required placeholder="Phone Number"
                           pattern="[0-9]{8}" title="Please enter a valid 10-digit phone number"/>
                </div><br>
                <div class="input-group">
                    <input type="password" name="password" required placeholder="Password"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Password must contain at least one number, one uppercase and lowercase letter, and at least 8 characters"/>
                </div><br>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" required>
                        <span>I agree to the Terms & Conditions</span>
                    </label>
                </div>
                <div class="button-group">
                    <button type="button" onclick="window.location.href='register.php'" class="btn-signup">Sign in</button>
                    <button type="submit" name="submit" class="btn-submit">Create Account</button>
                </div>
                <p class="register-link">
                    Already have an account? <a href="register.php">Sign in here</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
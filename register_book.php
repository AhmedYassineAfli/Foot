<?php
require_once('config/db.php');

try {
    $conn = getDBConnection();
    $errorMessage = '';

    if (isset($_POST['submit'])) {
        $firstname = secureInput($_POST['firstname']);
        $lastname = secureInput($_POST['lastname']);
        $email = secureInput($_POST['email']);
        $password = $_POST['password'];
        $telephone = secureInput($_POST['telephone']);

        // Validation des données
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = "Format d'email invalide";
        } elseif (strlen($password) < 8) {
            $errorMessage = "Le mot de passe doit contenir au moins 8 caractères";
        } elseif (!preg_match('/^[0-9]{8,15}$/', $telephone)) {
            $errorMessage = "Format de téléphone invalide";
        } else {
            // Vérifier si l'email existe déjà
            $stmt = $conn->prepare("SELECT COUNT(*) FROM client WHERE email = :email");
            $stmt->execute([':email' => $email]);
            
            if ($stmt->fetchColumn() > 0) {
                $errorMessage = "Cet email est déjà utilisé";
            } else {
                // Hacher le mot de passe
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // Insérer le nouvel utilisateur
                $stmt = $conn->prepare("INSERT INTO client (firstname, lastname, email, password, telephone) VALUES (:firstname, :lastname, :email, :password, :telephone)");
                $stmt->execute([
                    ':firstname' => $firstname,
                    ':lastname' => $lastname,
                    ':email' => $email,
                    ':password' => $hashedPassword,
                    ':telephone' => $telephone
                ]);

                $_SESSION['success'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                header('Location: register.php');
                exit();
            }
        }
    }
} catch (PDOException $e) {
    error_log("Erreur d'inscription : " . $e->getMessage());
    $errorMessage = "Une erreur est survenue lors de l'inscription";
}
?>

<form method="post" action="">
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-error">
            <?php echo $errorMessage; ?>
        </div>
    <?php endif; ?>
</form>

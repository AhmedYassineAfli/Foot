<?php
ob_start();

session_start();
require_once('config/db.php');
require_once('send_email.php');

if (isset($_POST['reset'])) {
    $email = secureInput($_POST['email']);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format d'email invalide";
        header('Location: forget_password.php');
        exit();
    }
    
    try {
        $conn = getDBConnection();

        // Vérifier dans la table client
        $stmt = $conn->prepare("SELECT * FROM client WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        $table = 'client';

        // Si non trouvé dans client, vérifier dans admin
        if (!$user) {
            $stmt = $conn->prepare("SELECT * FROM adminn WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            $table = 'adminn';
        }

        if ($user) {
            // Générer un token unique
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Stocker le token dans la base de données
            $stmt = $conn->prepare("UPDATE $table SET reset_token = :token, reset_expiry = :expiry WHERE email = :email");
            $stmt->execute([
                ':token' => $token,
                ':expiry' => $expiry,
                ':email' => $email
            ]);

            if ($stmt->rowCount() === 0) {
                error_log("Échec de la mise à jour du token pour l'email : " . $email);
                throw new Exception("Échec de la mise à jour de la base de données");
            }

            // Générer le lien de réinitialisation
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/new_password.php?token=" . $token;
            
            // Envoyer l'email
            if (sendPasswordResetEmail($email, $resetLink)) {
                $_SESSION['success'] = "Les instructions de réinitialisation ont été envoyées à votre email.";
                error_log("Email de réinitialisation envoyé avec succès à : " . $email);
            } else {
                error_log("Échec de l'envoi de l'email de réinitialisation à : " . $email);
                throw new Exception("Échec de l'envoi de l'email");
            }
        } else {
            $_SESSION['error'] = "Aucun compte trouvé avec cet email";
        }
    } catch (Exception $e) {
        error_log("Erreur dans le processus de réinitialisation : " . $e->getMessage());
        $_SESSION['error'] = "Une erreur est survenue. Veuillez réessayer plus tard.";
    }
    
    header('Location: forget_password.php');
    exit();
}
ob_end_flush();

?>

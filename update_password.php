<?php
session_start();
require_once('config/db.php');

if (isset($_POST['update'])) {
    $token = secureInput($_POST['token']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    try {
        if ($password !== $confirm_password) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas";
            header('Location: new_password.php?token=' . urlencode($token));
            exit();
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères";
            header('Location: new_password.php?token=' . urlencode($token));
            exit();
        }

        $conn = getDBConnection();

        // Vérifier le token dans la table client
        $stmt = $conn->prepare("SELECT * FROM client WHERE reset_token = :token AND reset_expiry > NOW()");
        $stmt->execute([':token' => $token]);
        $user = $stmt->fetch();
        $table = 'client';

        // Si non trouvé dans client, vérifier dans admin
        if (!$user) {
            $stmt = $conn->prepare("SELECT * FROM adminn WHERE reset_token = :token AND reset_expiry > NOW()");
            $stmt->execute([':token' => $token]);
            $user = $stmt->fetch();
            $table = 'adminn';
        }

        if ($user) {
            // Hacher le nouveau mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Mettre à jour le mot de passe et effacer le token
            $stmt = $conn->prepare("UPDATE $table SET password = :password, reset_token = NULL, reset_expiry = NULL WHERE reset_token = :token");
            $stmt->execute([
                ':password' => $hashedPassword,
                ':token' => $token
            ]);

            $_SESSION['success'] = "Votre mot de passe a été mis à jour avec succès. Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.";
            header('Location: register.php');
            exit();
        } else {
            $_SESSION['error'] = "Lien de réinitialisation invalide ou expiré";
            header('Location: forget_password.php');
            exit();
        }
    } catch (PDOException $e) {
        error_log("Erreur de mise à jour du mot de passe : " . $e->getMessage());
        $_SESSION['error'] = "Une erreur est survenue lors de la mise à jour du mot de passe";
        header('Location: new_password.php?token=' . urlencode($token));
        exit();
    }
} else {
    header('Location: register.php');
    exit();
} 
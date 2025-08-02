<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('config/db.php');
$conn = getDBConnection();

if (isset($_POST['envoyer'])) {
    $email = secureInput($_POST['email']);
    $password = $_POST['password'];

    try {
        // Vérifier dans la table client
        $stmt = $conn->prepare("SELECT * FROM client WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['telephone'] = $user['telephone'];
            $_SESSION['role'] = 'client';
            header('Location: index.php');
            exit();
        }

        // Vérifier dans la table admin
        $stmt = $conn->prepare("SELECT * FROM adminn WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['id_ad'] = $admin['id_ad'];
            $_SESSION['firstname_ad'] = $admin['firstname_ad'];
            $_SESSION['lastname'] = $admin['lastname'];
            $_SESSION['email'] = $admin['email'];
            $_SESSION['telephone'] = $admin['telephone'];
            $_SESSION['role'] = 'admin';
            header('Location: admin/admin_dashboard.php');
            exit();
        }

        $_SESSION['error'] = 'Email ou mot de passe incorrect';
    } catch (PDOException $e) {
        error_log("Erreur de connexion : " . $e->getMessage());
        $_SESSION['error'] = 'Une erreur est survenue lors de la connexion';
    }
}
?>
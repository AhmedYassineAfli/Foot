<?php
session_start();
require_once('../connexion.php');

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    header('Location: manage_unavailable_hours.php');
    exit();
}

try {
    // Supprimer la période non disponible
    $query = "DELETE FROM heures_non_disponibles WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':id' => $_GET['id']]);

    // Rediriger avec un message de succès
    header('Location: manage_unavailable_hours.php?success=1');
} catch (PDOException $e) {
    // Rediriger avec un message d'erreur
    header('Location: manage_unavailable_hours.php?error=1');
    error_log($e->getMessage());
}
?> 
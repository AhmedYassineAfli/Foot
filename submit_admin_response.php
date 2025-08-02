<?php
header('Content-Type: application/json');
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$id_avis = $_POST['avis_id'] ?? null;
$reponse = $_POST['reponse'] ?? '';

if (!$id_avis || $reponse === '') {
    echo json_encode(['success' => false, 'message' => 'Champs manquants']);
    exit;
}

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE avis_terrain SET reponse_admin = ?, date_reponse = NOW() WHERE id_avis = ?");
    $stmt->execute([$reponse, $id_avis]);
    echo json_encode(['success' => true]);
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
} 
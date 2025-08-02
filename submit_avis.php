<?php
header('Content-Type: application/json');
session_start();
require_once('config/db.php');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$id_client = $_SESSION['id'];
$id_terrain = $_POST['id_terrain'] ?? null;
$note = $_POST['note'] ?? null;
$commentaire = $_POST['commentaire'] ?? '';

if (!$id_terrain || !$note || $commentaire === '') {
    echo json_encode(['success' => false, 'message' => 'Champs manquants']);
    exit;
}

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO avis_terrain (id_client, id_terrain, note, commentaire, date_avis) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$id_client, $id_terrain, $note, $commentaire]);
    echo json_encode(['success' => true]);
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
} 
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require_once(__DIR__ . '/config/db.php');

// Récupérer les données JSON envoyées
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['date']) || !isset($data['terrain'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Données manquantes']);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Récupérer les réservations existantes pour la date et le terrain sélectionnés
    $query = "SELECT time_r FROM reservation 
              WHERE date_r = :date 
              AND id_terrain = :terrain 
              AND etat_reservation != 'annule'";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':date' => $data['date'],
        ':terrain' => $data['terrain']
    ]);
    
    $reservations = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Générer aussi les 2 heures suivantes pour chaque heure réservée
    $all_unavailable = [];
    foreach ($reservations as $heure) {
        $h = (int)substr($heure, 0, 2);
        for ($i = 0; $i <= 2; $i++) {
            $next_h = $h + $i;
            if ($next_h > 24) $next_h -= 24;
            $next_heure = ($next_h === 24 ? '00' : str_pad($next_h, 2, '0', STR_PAD_LEFT)) . ':00';
            $all_unavailable[] = $next_heure;
        }
    }
    $all_unavailable = array_unique($all_unavailable);

    echo json_encode([
        'unavailable_times' => $all_unavailable
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur de vérification des disponibilités : " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la vérification des disponibilités']);
} 
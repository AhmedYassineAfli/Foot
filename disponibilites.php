<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once('connexion.php');

header('Content-Type: application/json');

try {
    $connection = new PDO($dsn, $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les paramètres
    $date = $_POST['date'] ?? null;
    $time = $_POST['time'] ?? null;
    $id_terrain = $_POST['id_terrain'] ?? null;

    if (!$date || !$time || !$id_terrain) {
        throw new Exception('Paramètres manquants');
    }

    // Vérifier si le terrain est déjà réservé
    $query = "SELECT COUNT(*) FROM reservation 
              WHERE id_Terrain = :id_terrain 
              AND date_r = :date_r 
              AND time_r = :time_r 
              AND etat_reservation != 'annule'";
    
    $statement = $connection->prepare($query);
    $statement->bindParam(':id_terrain', $id_terrain);
    $statement->bindParam(':date_r', $date);
    $statement->bindParam(':time_r', $time);
    $statement->execute();
    
    $count = $statement->fetchColumn();

    // Vérifier la disponibilité du terrain
    $terrainQuery = "SELECT disponibilite FROM terrain WHERE id_terrain = :id_terrain";
    $terrainStmt = $connection->prepare($terrainQuery);
    $terrainStmt->bindParam(':id_terrain', $id_terrain);
    $terrainStmt->execute();
    $terrain = $terrainStmt->fetch(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'disponible' => ($count == 0 && $terrain['disponibilite'] === 'disponible'),
        'message' => ($count > 0) ? 'Ce terrain est déjà réservé à cette date et heure.' : 
                    ($terrain['disponibilite'] !== 'disponible' ? 'Ce terrain n\'est pas disponible.' : 'Le terrain est disponible.')
    ];

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 
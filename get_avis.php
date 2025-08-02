<?php
require_once('config/db.php');

// Set JSON header before any output
header('Content-Type: application/json');

if (!isset($_GET['id_terrain'])) {
    echo json_encode(['error' => 'ID du terrain manquant']);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Requête pour récupérer les avis avec les réponses admin
    $query = "SELECT a.*, c.firstname, c.lastname, 
              DATE_FORMAT(a.date_avis, '%d/%m/%Y') as date_avis,
              DATE_FORMAT(a.date_reponse, '%d/%m/%Y') as date_reponse
              FROM avis_terrain a 
              LEFT JOIN client c ON a.id_client = c.id 
              WHERE a.id_terrain = :id_terrain 
              ORDER BY a.date_avis DESC";
              
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_terrain', $_GET['id_terrain']);
    $stmt->execute();
    
    $avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($avis);
    
} catch (PDOException $e) {
    error_log("Erreur dans get_avis.php : " . $e->getMessage());
    echo json_encode(['error' => 'Erreur lors de la récupération des avis']);
}
?> 
<?php
// Désactiver l'affichage des erreurs
error_reporting(0);
ini_set('display_errors', 0);

// Démarrer la session si nécessaire
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Démarrer le buffer de sortie
ob_start();

try {
    require_once('connexion.php');

    // Définir le type de contenu
    header('Content-Type: application/json');

    // Vérifier la méthode de la requête
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception('Méthode non autorisée');
    }

    // Vérifier les paramètres requis
    if (!isset($_GET['date']) || empty($_GET['date'])) {
        throw new Exception('Date non spécifiée');
    }

    if (!isset($_GET['terrain_id']) || empty($_GET['terrain_id'])) {
        throw new Exception('Terrain non spécifié');
    }

    $date = $_GET['date'];
    $terrain_id = $_GET['terrain_id'];
    
    // Récupérer les heures non disponibles pour le terrain spécifique
    $query = "SELECT heure_debut, heure_fin 
              FROM heures_non_disponibles 
              WHERE date = :date 
              AND id_terrain = :terrain_id";
    $statement = $pdo->prepare($query);
    $statement->bindValue(':date', $date);
    $statement->bindValue(':terrain_id', $terrain_id);
    $statement->execute();
    $heures_non_disponibles = $statement->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les réservations existantes pour le terrain spécifique
    $query = "SELECT time_r 
              FROM reservation 
              WHERE date_r = :date 
              AND id_Terrain = :terrain_id 
              AND etat_reservation != 'annule'";
    $statement = $pdo->prepare($query);
    $statement->bindValue(':date', $date);
    $statement->bindValue(':terrain_id', $terrain_id);
    $statement->execute();
    $reservations = $statement->fetchAll(PDO::FETCH_ASSOC);

    // Convertir les réservations en périodes non disponibles
    foreach ($reservations as $reservation) {
        $heure = $reservation['time_r'];
        $heures_non_disponibles[] = [
            'heure_debut' => $heure,
            'heure_fin' => $heure
        ];
    }

    // Nettoyer le buffer
    ob_clean();
    
    // Envoyer la réponse JSON
    echo json_encode([
        'success' => true,
        'data' => $heures_non_disponibles
    ]);

} catch (Exception $e) {
    // Nettoyer le buffer
    ob_clean();
    
    // Envoyer l'erreur en JSON
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    // Nettoyer le buffer
    ob_clean();
    
    // Envoyer l'erreur en JSON
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données'
    ]);
} catch (Error $e) {
    // Nettoyer le buffer
    ob_clean();
    
    // Envoyer l'erreur en JSON
    echo json_encode([
        'success' => false,
        'message' => 'Erreur interne du serveur'
    ]);
}

// Envoyer la sortie et terminer
ob_end_flush();
exit();
?> 
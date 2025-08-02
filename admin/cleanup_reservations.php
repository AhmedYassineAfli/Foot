<?php
require_once(__DIR__ . '/../config/db.php');

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Calculer la date et l'heure limite (2 heures et 24 minutes avant maintenant)
    $date_limite = date('Y-m-d H:i:s', strtotime('-2 minutes'));
    
    // Supprimer les réservations annulées depuis plus de 2 minutes
    $stmt = $conn->prepare("
        SELECT r.*, t.Libelle_Terrain 
        FROM reservation r 
        LEFT JOIN terrain t ON r.id_terrain = t.id_terrain 
        WHERE r.etat_reservation = 'annule' AND r.annule_at IS NOT NULL AND r.annule_at < DATE_SUB(NOW(), INTERVAL 2 MINUTE)
    ");
    $stmt->execute();
    $reservations_to_delete = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Log pour le test
    $test_log = date('Y-m-d H:i:s') . " - Test de nettoyage - Date limite: " . $date_limite . "\n";
    $test_log .= "Nombre de réservations trouvées: " . count($reservations_to_delete) . "\n";
    file_put_contents(__DIR__ . '/test_cleanup_log.txt', $test_log, FILE_APPEND);
    
    // Supprimer les réservations et remettre les terrains en disponibilité
    foreach ($reservations_to_delete as $reservation) {
        // Log des détails de la réservation
        $reservation_log = "Réservation à supprimer:\n";
        $reservation_log .= "- ID: " . $reservation['id_reservation'] . "\n";
        $reservation_log .= "- Terrain: " . $reservation['Libelle_Terrain'] . "\n";
        $reservation_log .= "- Date: " . $reservation['date_r'] . "\n";
        $reservation_log .= "- Heure: " . $reservation['time_r'] . "\n";
        file_put_contents(__DIR__ . '/test_cleanup_log.txt', $reservation_log, FILE_APPEND);
        
        // Remettre le terrain en disponibilité si nécessaire
        if ($reservation['id_terrain']) {
            $update_terrain = $conn->prepare("UPDATE terrain SET disponibilite = 'disponible' WHERE id_terrain = ?");
            $update_terrain->execute([$reservation['id_terrain']]);
        }
        
        // Supprimer la réservation
        $delete_stmt = $conn->prepare("DELETE FROM reservation WHERE id_reservation = ?");
        $delete_stmt->execute([$reservation['id_reservation']]);
        
        // Envoyer un email d'information au client
        require_once(__DIR__ . '/../send_email.php');
        $subject = "Réservation expirée - Urbain_foot";
        $message = "
        Bonjour " . htmlspecialchars($reservation['nom']) . ",\n\n
        Votre réservation a été automatiquement annulée car elle n'a pas été confirmée dans le délai de 2h24.\n\n
        Détails de la réservation expirée :\n
        - Terrain : " . htmlspecialchars($reservation['Libelle_Terrain']) . "\n
        - Date : " . date('d/m/Y', strtotime($reservation['date_r'])) . "\n
        - Heure : " . date('H:i', strtotime($reservation['time_r'])) . "\n\n
        Si vous souhaitez effectuer une nouvelle réservation, n'hésitez pas à nous contacter.\n\n
        Cordialement,\n
        L'équipe Urbain_foot";
        
        sendReservationEmail($reservation['email'], $subject, $message);
    }
    
    // Log des actions effectuées
    $log_message = date('Y-m-d H:i:s') . " - " . count($reservations_to_delete) . " réservations expirées ont été supprimées\n";
    file_put_contents(__DIR__ . '/test_cleanup_log.txt', $log_message, FILE_APPEND);
    
} catch(PDOException $e) {
    // Log des erreurs
    $error_message = date('Y-m-d H:i:s') . " - Erreur: " . $e->getMessage() . "\n";
    file_put_contents(__DIR__ . '/test_cleanup_error_log.txt', $error_message, FILE_APPEND);
}
?> 
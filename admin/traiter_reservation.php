<?php
session_start();
require_once('../config/db.php');
$conn = getDBConnection();
require_once(__DIR__ . '/../send_email.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}

if (isset($_POST['reservation_id']) && isset($_POST['action'])) {
    $reservation_id = $_POST['reservation_id'];
    $action = $_POST['action'];
    
    try {
        // Get reservation details with terrain information
        $stmt = $conn->prepare("
            SELECT r.*, t.Libelle_Terrain 
            FROM reservation r 
            LEFT JOIN terrain t ON r.id_terrain = t.id_terrain 
            WHERE r.id_reservation = ?
        ");
        $stmt->execute([$reservation_id]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reservation) {
            $_SESSION['error'] = "Réservation non trouvée.";
            header("Location: reservations.php");
            exit();
        }

        if ($action === 'confirm') {
            // Vérifier si le terrain est disponible
            if ($reservation['id_terrain']) {
                $check_stmt = $conn->prepare("SELECT disponibilite FROM terrain WHERE id_terrain = ?");
                $check_stmt->execute([$reservation['id_terrain']]);
                $terrain = $check_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($terrain['disponibilite'] !== 'disponible') {
                    $_SESSION['error'] = "Ce terrain n'est plus disponible.";
                    header("Location: reservations.php");
                    exit();
                }
                
                // Mettre à jour la disponibilité du terrain
                $update_terrain = $conn->prepare("UPDATE terrain SET disponibilite = 'indisponible' WHERE id_terrain = ?");
                $update_terrain->execute([$reservation['id_terrain']]);
            }
            
            // Confirmer la réservation
            $update_stmt = $conn->prepare("UPDATE reservation SET etat_reservation = 'Confirme' WHERE id_reservation = ?");
            $update_stmt->execute([$reservation_id]);
            
            // Envoyer un email de confirmation avec plus de détails
            $subject = "Confirmation de réservation - Urbain_foot";
            $message = "
            Bonjour " . htmlspecialchars($reservation['nom']) . ",\n\n
            Votre réservation a été confirmée avec succès.\n\n
            Détails de votre réservation :\n
            - Terrain : " . htmlspecialchars($reservation['Libelle_Terrain']) . "\n
            - Date : " . date('d/m/Y', strtotime($reservation['date_r'])) . "\n
            - Heure : " . date('H:i', strtotime($reservation['time_r'])) . "\n
            - Statut : Confirmée\n\n
            Nous vous remercions de votre confiance et vous souhaitons une excellente expérience sur notre terrain.\n\n
            Cordialement,\n
            L'équipe Urbain_foot";
            
            sendReservationEmail($reservation['email'], $subject, $message);
            
            $_SESSION['success'] = "La réservation a été confirmée et un email a été envoyé au client.";
            
        } elseif ($action === 'cancel') {
            // Annuler la réservation
            $update_stmt = $conn->prepare("UPDATE reservation SET etat_reservation = 'annule' WHERE id_reservation = ?");
            $update_stmt->execute([$reservation_id]);
            
            // Remettre le terrain en disponibilité si nécessaire
            if ($reservation['id_terrain']) {
                $update_terrain = $conn->prepare("UPDATE terrain SET disponibilite = 'disponible' WHERE id_terrain = ?");
                $update_terrain->execute([$reservation['id_terrain']]);
            }
            
            // Envoyer un email d'annulation avec plus de détails
            $subject = "Annulation de réservation - Urbain_foot";
            $message = "
            Bonjour " . htmlspecialchars($reservation['nom']) . ",\n\n
            Nous vous informons que votre réservation a été annulée.\n\n
            Détails de la réservation annulée :\n
            - Terrain : " . htmlspecialchars($reservation['Libelle_Terrain']) . "\n
            - Date : " . date('d/m/Y', strtotime($reservation['date_r'])) . "\n
            - Heure : " . date('H:i', strtotime($reservation['time_r'])) . "\n
            - Statut : Annulée\n\n
            Si vous souhaitez effectuer une nouvelle réservation, n'hésitez pas à nous contacter.\n\n
            Cordialement,\n
            L'équipe Urbain_foot";
            
            sendReservationEmail($reservation['email'], $subject, $message);
            
            $_SESSION['success'] = "La réservation a été annulée et un email a été envoyé au client.";
        }
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "Erreur: " . $e->getMessage();
    }
    
    header("Location: reservations.php");
    exit();
}
?>

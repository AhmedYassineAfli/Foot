<?php
session_start();
require_once('../config/db.php');
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}

try {
    // Get all reservations with terrain details
    $stmt = $conn->prepare("
        SELECT r.*, t.Libelle_Terrain, t.disponibilite as terrain_disponibilite
        FROM reservation r 
        LEFT JOIN terrain t ON r.id_Terrain = t.id_terrain 
        ORDER BY r.date_r DESC, r.time_r DESC
    ");
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Erreur: " . $e->getMessage();
    $reservations = []; // Initialiser avec un tableau vide en cas d'erreur
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations - Urbain_foot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <link rel="stylesheet" href="reservations.css">
</head>
<body>
    <?php include 'nav_admin.php'; ?>
    <div class="main-center-wrapper">
        <div class="container">
            <h1>Gestion des Réservations</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Terrain</th>
                        <th>Disponibilité</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reservations)): ?>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['id_reservation']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['nom']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['email']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['Libelle_Terrain']); ?></td>
                                <td>
                                    <span class="availability <?php echo $reservation['terrain_disponibilite'] === 'disponible' ? 'available' : 'unavailable'; ?>">
                                        <?php echo $reservation['terrain_disponibilite']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($reservation['date_r']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['time_r']); ?></td>
                                <td>
                                    <span class="status status-<?php echo strtolower($reservation['etat_reservation']); ?>">
                                        <?php echo htmlspecialchars($reservation['etat_reservation']); ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <form action="traiter_reservation.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="reservation_id" value="<?php echo $reservation['id_reservation']; ?>">
                                        <?php if ($reservation['etat_reservation'] === 'en attente'): ?>
                                            <button type="submit" name="action" value="confirm" class="btn btn-confirm" 
                                                <?php if ($reservation['terrain_disponibilite'] !== 'disponible') echo 'disabled'; ?>>
                                                <i class="fas fa-check"></i> Confirmer
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($reservation['etat_reservation'] !== 'annule'): ?>
                                            <button type="submit" name="action" value="cancel" class="btn btn-cancel">
                                                <i class="fas fa-times"></i> Annuler
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 20px;">Aucune réservation trouvée</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
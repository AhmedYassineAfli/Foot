<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['firstname'])) {
    header('Location: register.php');
    exit();
}

require_once('config/db.php');

try {
    $connection = getDBConnection();

    // Récupérer les réservations de l'utilisateur
    $stmt = $connection->prepare("
        SELECT c.*, dc.quantite, p.nom_produit, p.photo, p.prix, t.Libelle_Terrain
        FROM commande c
        LEFT JOIN detail_commande dc ON c.id_commande = dc.id_commande
        LEFT JOIN product p ON dc.id_product = p.id_product
        LEFT JOIN reservation r ON c.id_reservation = r.id_reservation
        LEFT JOIN terrain t ON r.id_Terrain = t.id_terrain
        WHERE c.id = ? AND c.type_location = 'location'
        ORDER BY c.date_commande DESC
    ");
    $stmt->execute([$_SESSION['id']]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div>
        <?php include 'navbar.php'; ?>
    </div>

    <div class="container">
        <h1>Mes Réservations</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <span><?php echo $_SESSION['error']; ?></span>
                <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <span><?php echo $_SESSION['success']; ?></span>
                <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (empty($reservations)): ?>
            <p>Vous n'avez aucune réservation.</p>
        <?php else: ?>
            <div class="reservations-grid">
                <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <?php if (!empty($reservation['photo'])): ?>
                            <img src="img/<?php echo $reservation['photo']; ?>" alt="<?php echo $reservation['nom_produit']; ?>">
                        <?php endif; ?>
                        <div class="reservation-details">
                            <?php if (!empty($reservation['Libelle_Terrain'])): ?>
                                <h3>Terrain : <?php echo htmlspecialchars($reservation['Libelle_Terrain']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($reservation['nom_produit'])): ?>
                                <h4>Produit : <?php echo htmlspecialchars($reservation['nom_produit']); ?></h4>
                                <p><strong>Quantité :</strong> <?php echo $reservation['quantite']; ?></p>
                                <p><strong>Prix :</strong> <?php echo $reservation['prix']; ?> DT</p>
                            <?php endif; ?>
                            <p><strong>Date de début :</strong> <?php echo date('d/m/Y', strtotime($reservation['date_debut_location'])); ?></p>
                            <p><strong>Heure de début :</strong> <?php echo date('H:i', strtotime($reservation['heure_debut'])); ?></p>
                            <p><strong>Heure de fin :</strong> <?php echo date('H:i', strtotime($reservation['heure_fin'])); ?></p>
                            <p><strong>Statut :</strong> 
                                <span class="statut-<?php echo strtolower($reservation['statut']); ?>">
                                    <?php echo ucfirst($reservation['statut']); ?>
                                </span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <style>
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .reservations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .reservation-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .reservation-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .reservation-details {
            padding: 15px;
        }

        .reservation-details h3 {
            margin-top: 0;
            color: #333;
        }

        .reservation-details h4 {
            color: #666;
            margin: 10px 0;
        }

        .reservation-details p {
            margin: 5px 0;
            color: #666;
        }

        .statut-en_attente {
            color: #ff9800;
        }

        .statut-confirmee {
            color: #4caf50;
        }

        .statut-terminee {
            color: #2196f3;
        }

        .statut-annulee {
            color: #f44336;
        }
    </style>
</body>
</html> 
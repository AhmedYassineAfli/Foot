<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header('Location: register.php');
    exit();
}

require_once('config/db.php');

try {
    $connection = getDBConnection();

    // Récupérer l'historique des réservations
    $stmt = $connection->prepare("
        SELECT c.*, cl.firstname, cl.lastname, cl.email, t.Libelle_Terrain 
        FROM commande c 
        LEFT JOIN client cl ON c.id = cl.id 
        LEFT JOIN reservation r ON c.id_reservation = r.id_reservation
        LEFT JOIN terrain t ON r.id_Terrain = t.id_terrain
        WHERE c.id = ? AND c.type_location = 'location'
        ORDER BY c.date_commande DESC
    ");
    $stmt->execute([$_SESSION['id']]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Réservations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="heading" style="background: url(img/bach-1.png) no-repeat">
        <h1>Historique des Réservations</h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <span><?php echo $_SESSION['error']; ?></span>
            <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="container">
        <?php if (empty($reservations)): ?>
            <div class="no-reservations">
                <i class="fas fa-calendar-times"></i>
                <h2>Vous n'avez aucune réservation</h2>
                <p>Commencez à réserver des produits pour les voir apparaître ici.</p>
                <a href="products.php" class="btn">Voir les produits</a>
            </div>
        <?php else: ?>
            <div class="reservations-grid">
                <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <div class="reservation-header">
                            <h3>Réservation #<?php echo $reservation['id_commande']; ?></h3>
                            <span class="date"><?php echo date('d/m/Y', strtotime($reservation['date_commande'])); ?></span>
                        </div>
                        
                        <div class="reservation-info">
                            <div class="info-item">
                                <span class="label">Terrain :</span>
                                <span class="value"><?php echo htmlspecialchars($reservation['Libelle_Terrain']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Date de début :</span>
                                <span class="value"><?php echo date('d/m/Y', strtotime($reservation['date_debut_location'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Heure de début :</span>
                                <span class="value"><?php echo date('H:i', strtotime($reservation['heure_debut'])); ?></span>
                            </div>
                            
                        </div>

                        <div class="reservation-products">
                            <?php
                            $stmt = $connection->prepare("
                                SELECT dc.*, p.nom_produit, p.photo 
                                FROM detail_commande dc 
                                JOIN product p ON dc.id_product = p.id_product 
                                WHERE dc.id_commande = ?
                            ");
                            $stmt->execute([$reservation['id_commande']]);
                            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <?php foreach ($products as $product): ?>
                                <div class="product-item">
                                    <img src="img/<?php echo htmlspecialchars($product['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['nom_produit']); ?>">
                                    <div class="product-details">
                                        <h4><?php echo htmlspecialchars($product['nom_produit']); ?></h4>
                                        <p>Quantité : <?php echo htmlspecialchars($product['quantite']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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

        .no-reservations {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .no-reservations i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .no-reservations h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .no-reservations p {
            color: #666;
            margin-bottom: 20px;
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

        .reservation-header {
            padding: 15px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .reservation-header h3 {
            margin: 0;
            color: #333;
            font-size: 1.1rem;
        }

        .reservation-header .date {
            color: #666;
            font-size: 0.9rem;
        }

        .reservation-info {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .info-item .label {
            color: #666;
        }

        .info-item .value {
            color: #333;
            font-weight: 500;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status.en_attente {
            background: #fff3cd;
            color: #856404;
        }

        .status.confirmee {
            background: #d4edda;
            color: #155724;
        }

        .status.terminee {
            background: #cce5ff;
            color: #004085;
        }

        .status.annulee {
            background: #f8d7da;
            color: #721c24;
        }

        .reservation-products {
            padding: 15px;
        }

        .product-item {
            display: flex;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }

        .product-details h4 {
            margin: 0 0 5px 0;
            color: #333;
            font-size: 1rem;
        }

        .product-details p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }

        .btn {
            display: inline-block;
            background: #ff7831;
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background: #e66a2a;
        }
    </style>
</body>
</html>
    

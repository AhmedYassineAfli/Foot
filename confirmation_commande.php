<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: register.php');
    exit();
}

require_once('config/db.php');
$connection = getDBConnection();

try {
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['id'])) {
        header('Location: register.php');
        exit();
    }

    // Récupérer l'ID de réservation depuis l'URL ou la session
    $id_reservation = isset($_GET['id']) ? $_GET['id'] : (isset($_SESSION['last_reservation_id']) ? $_SESSION['last_reservation_id'] : null);
    
    error_log("Tentative de récupération de la réservation :");
    error_log("ID Réservation (URL): " . (isset($_GET['id']) ? $_GET['id'] : 'non défini'));
    error_log("ID Réservation (Session): " . (isset($_SESSION['last_reservation_id']) ? $_SESSION['last_reservation_id'] : 'non défini'));
    error_log("ID Utilisateur: " . $_SESSION['id']);
    
    if ($id_reservation) {
        // Récupérer les informations de la réservation
        $stmt = $connection->prepare("
            SELECT c.*, cl.firstname, cl.lastname, cl.email 
            FROM commande c 
            LEFT JOIN client cl ON c.id = cl.id 
            WHERE c.id_commande = ? AND c.id = ?
        ");
        $stmt->execute([$id_reservation, $_SESSION['id']]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        error_log("Résultat de la requête :");
        error_log("Réservation trouvée : " . ($reservation ? 'Oui' : 'Non'));
        if ($reservation) {
            error_log("Détails de la réservation :");
            error_log("ID: " . $reservation['id_commande']);
            error_log("Nom: " . $reservation['nom']);
            error_log("Statut: " . $reservation['statut']);
        }

        if (!$reservation) {
            $_SESSION['error'] = "Réservation non trouvée ou vous n'avez pas l'autorisation de la voir.";
            error_log("Réservation non trouvée - ID: " . $id_reservation . ", User ID: " . $_SESSION['id']);
        } else {
            // Récupérer les détails de la réservation
            $stmt = $connection->prepare("
                SELECT dc.*, p.nom_produit, p.photo 
                FROM detail_commande dc 
                JOIN product p ON dc.id_product = p.id_product 
                WHERE dc.id_commande = ?
            ");
            $stmt->execute([$id_reservation]);
            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);

            error_log("Nombre de détails trouvés : " . count($details));

            // Supprimer l'ID de réservation de la session après l'avoir utilisé
            unset($_SESSION['last_reservation_id']);
        }
    } else {
        $_SESSION['error'] = "Aucune réservation en cours de confirmation.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
    error_log("Erreur dans confirmation_commande.php : " . $e->getMessage());
}

// Ajouter des logs pour le débogage
error_log("Session ID: " . $_SESSION['id']);
error_log("ID Réservation (URL): " . (isset($_GET['id']) ? $_GET['id'] : 'non défini'));
error_log("ID Réservation (Session): " . (isset($_SESSION['last_reservation_id']) ? $_SESSION['last_reservation_id'] : 'non défini'));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Réservation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .confirmation {
            margin-top: 50px;
            padding: 20px;
            border-radius: 5px;
        }

        h1 {
            font-size: 30px;
            color: #ff7831;
        }

        p {
            font-size: 30px;
            margin: 10px 0;
        }
        a{
            color: #ff7831;
            
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="heading" style="background: url(img/bach-1.png) no-repeat">
        <h1>Confirmation de Réservation</h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <span><?php echo $_SESSION['error']; ?></span>
            <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="container">
        <?php if (isset($reservation) && $reservation): ?>
            <div class="confirmation-message">
                <i class="fas fa-check-circle"></i>
                <h2>Merci pour votre réservation !</h2>
                <p>Votre réservation a été enregistrée avec succès.</p>
                <div class="order-number">
                    Numéro de réservation : <span><?php echo htmlspecialchars($reservation['id_commande']); ?></span>
                </div>
            </div>

            <div class="order-details">
                <div class="section">
                    <h3>Informations de réservation</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Nom :</span>
                            <span class="value"><?php echo htmlspecialchars($reservation['firstname'] . ' ' . $reservation['lastname']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Email :</span>
                            <span class="value"><?php echo htmlspecialchars($reservation['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Téléphone :</span>
                            <span class="value"><?php echo htmlspecialchars($reservation['telephone']); ?></span>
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
                </div>

                <div class="section">
                    <h3>Produits réservés</h3>
                    <div class="order-items">
                        <?php foreach ($details as $detail): ?>
                            <div class="order-item">
                                <img src="img/<?php echo htmlspecialchars($detail['photo']); ?>" alt="<?php echo htmlspecialchars($detail['nom_produit']); ?>">
                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($detail['nom_produit']); ?></h4>
                                    <p>Quantité : <?php echo htmlspecialchars($detail['quantite']); ?></p>
                                    <p>Prix unitaire : <?php echo htmlspecialchars($detail['prix_unitaire']); ?> DT</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="products.php" class="btn">Continuer vos achats</a>
                <a href="mes_reservations.php" class="btn">Voir mes réservations</a>
            </div>
        <?php endif; ?>
    </div>

    <style>
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .confirmation-message {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .confirmation-message i {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .confirmation-message h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 10px;
        }

        .confirmation-message p {
            color: #666;
            margin-bottom: 20px;
        }

        .order-number {
            font-size: 1.2rem;
            color: #333;
        }

        .order-number span {
            font-weight: bold;
            color: #ff7831;
        }

        .order-details {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .section {
            margin-bottom: 30px;
        }

        .section h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .value {
            color: #333;
            font-weight: 500;
        }

        .order-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .order-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }

        .item-details h4 {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .item-details p {
            color: #666;
            margin: 5px 0;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            background: #ff7831;
            color: #fff;
            padding: 12px 25px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #e66a2a;
        }

        @media (max-width: 768px) {
            .actions {
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</body>

</html>

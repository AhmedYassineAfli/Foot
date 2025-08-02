<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin-login.php');
    exit();
}
require_once('../config/db.php');

if (!isset($_GET['id'])) {
    echo "Aucune commande sélectionnée.";
    exit();
}

$id_commande = $_GET['id'];

try {
        $conn = new PDO("mysql:host=localhost;dbname=urbain_db", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT c.*, cl.email, cl.firstname, cl.lastname
                           FROM commande c 
                           LEFT JOIN client cl ON c.id= cl.id
                           WHERE c.id_commande = ?");
    $stmt->execute([$id_commande]);
    $commande = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$commande) {
        echo "Commande introuvable.";
        exit();
    }

    // Récupérer les produits de la commande
    $stmtP = $conn->prepare("SELECT d.*, p.nom_produit, p.prix 
        FROM detail_commande d 
        JOIN product p ON d.id_product = p.id_product 
        WHERE d.id_commande = ?");
    $stmtP->execute([$id_commande]);
    $produits = $stmtP->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

include 'nav_admin.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail Commande</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .detail-card {
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255,255,255,0.97);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31,38,135,0.18);
            padding: 40px 30px;
            border: 1.5px solid rgba(255,255,255,0.45);
            backdrop-filter: blur(7px);
            font-size: 16px;
        }
        h2 {
            text-align: center;
            color: #ff7831;
            margin-bottom: 30px;
            font-size: 24px;
        }
        .info {
            margin-bottom: 20px;
            font-size: 16px;
            line-height: 1.6;
        }
        .info strong {
            color: #333;
            width: 140px;
            display: inline-block;
            font-weight: 600;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.07);
            font-size: 15px;
        }
        .products-table th, .products-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .products-table th {
            background: #ff7831;
            color: #fff;
            font-weight: 600;
        }
        .back-btn {
            display: block;
            margin: 30px auto 0 auto;
            background: #ff7831;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-size: 1em;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #e65c1f;
        }
    </style>
</head>
<body>
<div class="detail-card">
    <h2>Détail de la commande #<?= htmlspecialchars($commande['id_commande']) ?></h2>
    <div class="info"><strong>Nom :</strong> 
        <?= htmlspecialchars(($commande['firstname'] ?? '') ) ?>
    </div>
    <div class="info"><strong>Email :</strong> <?= htmlspecialchars($commande['email'] ? $commande['email'] : 'Non renseigné') ?></div>
    
    <?php if (!empty($commande['id_reservation'])): 
        $stmtR = $conn->prepare("SELECT date_r, time_r FROM reservation WHERE id_reservation = ?");
        $stmtR->execute([$commande['id_reservation']]);
        $res = $stmtR->fetch(PDO::FETCH_ASSOC);
        if ($res) {
            echo '<div class="info"><strong>Date et heure de réservation :</strong> ' . htmlspecialchars($res['date_r']) . ' à ' . htmlspecialchars($res['time_r']) . '</div>';
        }
    endif; ?>
    <div class="info"><strong>Produits :</strong></div>
    <table class="products-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Quantité</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($produits && count($produits) > 0) {
            foreach ($produits as $prod) {
                echo '<tr>
                    <td>' . htmlspecialchars($prod['nom_produit']) . '</td>
                    <td>' . htmlspecialchars($prod['quantite']) . '</td>
                    <td>' . htmlspecialchars($prod['prix_unitaire']) . ' DT</td>
                </tr>';
            }
        } else {
            echo '<tr><td colspan="3">Aucun produit</td></tr>';
        }
        ?>
        </tbody>
    </table>
    <a href="commande.php" class="back-btn">Retour à la liste</a>
</div>
</body>
</html>
<?php
require_once('../config/db.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "urbain_db";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}


try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les commandes
    $query = "SELECT c.*, cl.firstname, cl.lastname, cl.email
              FROM commande c
              LEFT JOIN client cl ON c.id = cl.id
              ORDER BY c.date_commande DESC";
    $stmt = $conn->query($query);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les dates distinctes pour le filtre
    $queryDates = "SELECT DISTINCT date_commande FROM commande ORDER BY date_commande DESC";
    $stmtDates = $conn->query($queryDates);
    $dates = $stmtDates->fetchAll(PDO::FETCH_COLUMN);

} catch(PDOException $e) {
    $_SESSION['error'] = "Erreur: " . $e->getMessage();
}

include 'nav_admin.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Urbain_foot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
        }
        .main-center-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .commande-card {
            width: 100%;
            max-width: 1100px;
            min-width: 320px;
            background: rgba(255,255,255,0.95);
            padding: 40px 30px 30px 30px;
            border-radius: 25px;
            box-shadow: 0 8px 32px 0 rgba(31,38,135,0.18);
            margin: 40px 10px;
            border: 1.5px solid rgba(255,255,255,0.45);
            backdrop-filter: blur(7px);
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .commande-card:hover {
            box-shadow: 0 20px 60px 0 rgba(31,38,135,0.22), 0 3px 16px 0 rgba(0,0,0,0.13);
            transform: translateY(-4px) scale(1.01);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: #ff7831;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s;
            margin: 0 5px;
        }
        .btn-details {
            background-color: #007bff;
            color: white;
        }
        .btn-details:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        @media (max-width: 900px) {
            .commande-card {
                padding: 20px 5px;
                max-width: 98vw;
            }
            table {
                font-size: 0.95em;
            }
        }
        .table-commandes {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            background: none;
        }
        .table-commandes th, .table-commandes td {
            background: #fff;
            padding: 18px 14px;
            border: none;
            font-size: 1em;
            vertical-align: middle;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .table-commandes th {
            background: #ff7831;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 8px 8px 0 0;
        }
        .table-commandes tr {
            transition: box-shadow 0.2s, background 0.2s;
        }
        .table-commandes tr:hover td {
            background: #fff7f0;
            box-shadow: 0 4px 16px rgba(255,120,49,0.08);
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.95em;
            font-weight: 600;
        }
        .badge.statut {
            background: #eee;
            color: #333;
        }
        .badge.statut.en {
            background: #ffe0b2;
            color: #ff9800;
        }
        .badge.statut.validée, .badge.statut.validee {
            background: #c8e6c9;
            color: #388e3c;
        }
        .badge.statut.annulée, .badge.statut.annulee {
            background: #ffcdd2;
            color: #c62828;
        }
        .badge.montant {
            background: #f5f5f5;
            color: #ff7831;
        }
        .client-info {
            line-height: 1.3;
        }
        .client-info i {
            color: #ff7831;
            margin-right: 6px;
        }
        .client-email {
            font-size: 0.92em;
            color: #888;
        }
        .btn.btn-details {
            background: #007bff;
            color: #fff;
            border-radius: 50%;
            padding: 10px 12px;
            font-size: 1.1em;
            transition: background 0.2s, transform 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn.btn-details:hover {
            background: #0056b3;
            transform: scale(1.08);
        }
        @media (max-width: 900px) {
            .table-commandes th, .table-commandes td {
                font-size: 0.95em;
                padding: 10px 6px;
            }
        }
    </style>
</head>
<body>
<div class="main-center-wrapper">
    <div class="commande-card">
        <h1>Gestion des Commandes</h1>
        <table class="table-commandes">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Produits</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td>#<?= htmlspecialchars($commande['id_commande']) ?></td>
                    <td>
                        <div class="client-info">
                            <i class="fas fa-user"></i>
                            <?= htmlspecialchars($commande['firstname'] ?? 'N/A') ?>
                            <br><span class="client-email"><?= htmlspecialchars($commande['email'] ?? '') ?></span>
                        </div>
                    </td>
                    <td>
                        <i class="fas fa-calendar-alt"></i>
                        <?= htmlspecialchars($commande['date_commande']) ?>
                    </td>
                    <td>
                        <span class="badge montant"><?= number_format($commande['montant_total'], 2) ?> DT</span>
                    </td>
                    <td>
                        <ul style="list-style:none;padding-left:0;margin:0;">
                            <?php
                            // Terrain
                            if (!empty($commande['id_reservation'])) {
                                $stmtT = $conn->prepare("SELECT t.Libelle_Terrain FROM reservation r JOIN terrain t ON r.id_terrain = t.id_terrain WHERE r.id_reservation = ?");
                                $stmtT->execute([$commande['id_reservation']]);
                                $terrain = $stmtT->fetchColumn();
                                if ($terrain) {
                                    echo '<li><i class="fas fa-futbol"></i> <b>Terrain:</b> ' . htmlspecialchars($terrain) . '</li>';
                                }
                            }
                            // Equipements
                            $stmtE = $conn->prepare("SELECT p.nom_produit, d.quantite FROM detail_commande d JOIN product p ON d.id_product = p.id_product WHERE d.id_commande = ?");
                            $stmtE->execute([$commande['id_commande']]);
                            $equipements = $stmtE->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($equipements as $eq) {
                                echo '<li><i class="fas fa-box"></i> ' . htmlspecialchars($eq['nom_produit']) . ' <span style="color:#888;">x' . intval($eq['quantite']) . '</span></li>';
                            }
                            ?>
                        </ul>
                    </td>
                    <td>
                        <a href="commande_detail.php?id=<?= $commande['id_commande'] ?>" class="btn btn-details" title="Voir détails">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

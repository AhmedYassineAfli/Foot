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

    // Vérifier si la table commande existe
    $stmt = $connection->query("SHOW TABLES LIKE 'commande'");
    if ($stmt->rowCount() === 0) {
        $connection->exec("CREATE TABLE commande (
            id_commande INT AUTO_INCREMENT PRIMARY KEY,
            id INT NOT NULL,
            date_commande DATETIME NOT NULL,
            statut VARCHAR(20) NOT NULL DEFAULT 'en attente',
            montant_total DECIMAL(10,2) NOT NULL,
            adresse_livraison VARCHAR(255),
            telephone VARCHAR(20) NOT NULL,
            notes TEXT,
            date_debut_location DATE,
            date_fin_location DATE,
            heure_debut TIME,
            heure_fin TIME,
            type_location ENUM('location', 'vente') NOT NULL DEFAULT 'vente',
            id_reservation INT NULL,
            FOREIGN KEY (id) REFERENCES client(id),
            FOREIGN KEY (id_reservation) REFERENCES reservation(id_reservation)
        )");
    }

    // Vérifier si la table detail_commande existe
    $stmt = $connection->query("SHOW TABLES LIKE 'detail_commande'");
    if ($stmt->rowCount() === 0) {
        $connection->exec("CREATE TABLE detail_commande (
            id_detail INT AUTO_INCREMENT PRIMARY KEY,
            id_commande INT NOT NULL,
            id_product INT NOT NULL,
            quantite INT NOT NULL,
            prix_unitaire DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (id_commande) REFERENCES commande(id_commande),
            FOREIGN KEY (id_product) REFERENCES product(id_product)
        )");
    }

    // Traiter la suppression de la réservation
    if (isset($_GET['supprimer_reservation'])) {
        unset($_SESSION['reservation']);
        $_SESSION['success'] = "Réservation retirée du panier avec succès.";
        header("Location: panier_validation.php");
        exit();
    }

    // Traiter la suppression d'un produit du panier
    if (isset($_GET['supprimer'])) {
        $id = $_GET['supprimer'];
        if (isset($_SESSION['panier'][$id])) {
            unset($_SESSION['panier'][$id]);
            $_SESSION['success'] = "Produit retiré du panier avec succès.";
        }
        header("Location: panier_validation.php");
        exit();
    }

    // Traiter la modification de la quantité
    if (isset($_POST['modifier_quantite'])) {
        $id = $_POST['id_product'];
        $quantite = $_POST['quantite'];
        if (isset($_SESSION['panier'][$id]) && $quantite > 0) {
            $_SESSION['panier'][$id] = $quantite;
            $_SESSION['success'] = "Quantité mise à jour avec succès.";
        }
        header("Location: panier_validation.php");
        exit();
    }

    // Récupérer les produits du panier
    $panier = array();
    $total_equipements = 0;
    $has_location = false;

    if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
        $ids = array_keys($_SESSION['panier']);
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        
        $stmt = $connection->prepare("SELECT * FROM product WHERE id_product IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as $product) {
            $quantite = $_SESSION['panier'][$product['id_product']];
            $panier[] = array(
                'product' => $product,
                'quantite' => $quantite,
                'total' => $product['prix'] * $quantite
            );
            $total_equipements += $product['prix'] * $quantite;
            
            if ($product['type_location'] === 'louer') {
                $has_location = true;
            }
        }
    }

    // Calculer le total incluant le terrain
    $total_reservation = isset($_SESSION['reservation']) ? floatval($_SESSION['reservation']['terrain_prix']) : 0;
    $total_general = $total_reservation + $total_equipements;

    // Traiter la validation de la commande
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['telephone'])) {
        if (!isset($_SESSION['reservation']) && empty($panier)) {
            throw new Exception("Aucune réservation ou équipement sélectionné.");
        }

        if (empty($_POST['telephone'])) {
            throw new Exception("Veuillez entrer votre numéro de téléphone.");
        }

        try {
            // Commencer une transaction
            $connection->beginTransaction();

            // Insérer d'abord la réservation si elle existe
            $reservation_id = null;
            if (isset($_SESSION['reservation'])) {
                $stmt = $connection->prepare("INSERT INTO reservation (id_clt, id_terrain, nom, email, phone, date_r, time_r, etat_reservation)
                                            VALUES (:id_clt, :id_terrain, :nom, :email, :phone, :date_r, :time_r, 'confirme')");
                $stmt->execute([
                    ':id_clt' => $_SESSION['id'],
                    ':id_terrain' => $_SESSION['reservation']['id_terrain'],
                    ':nom' => $_SESSION['reservation']['nom'],
                    ':email' => $_SESSION['reservation']['email'],
                    ':phone' => $_POST['telephone'],
                    ':date_r' => $_SESSION['reservation']['date_r'],
                    ':time_r' => $_SESSION['reservation']['time_r']
                ]);
                $reservation_id = $connection->lastInsertId();
            }

            // Calculer le montant total
            $montant_total = isset($_SESSION['reservation']) ? floatval($_SESSION['reservation']['terrain_prix']) : 0;
            foreach ($panier as $item) {
                $montant_total += $item['product']['prix'] * $item['quantite'];
            }

            // Insérer la commande uniquement s'il y a des équipements
            if (!empty($panier)) {
                $stmt = $connection->prepare("
                    INSERT INTO commande (
                        id,
                        date_commande,
                        statut,
                        montant_total,
                        telephone,
                        date_debut_location,
                        heure_debut,
                        type_location,
                        id_reservation
                    ) VALUES (
                        ?, NOW(), 'en attente', ?, ?, ?, ?, 'location', ?
                    )
                ");

                $stmt->execute([
                    $_SESSION['id'],
                    $montant_total,
                    $_POST['telephone'],
                    $_SESSION['reservation']['date_r'] ?? null,
                    $_SESSION['reservation']['time_r'] ?? null,
                    $reservation_id
                ]);

                $id_commande = $connection->lastInsertId();

                // Insérer les détails de la commande
                foreach ($panier as $item) {
                    $stmt = $connection->prepare("
                        INSERT INTO detail_commande (
                            id_commande,
                            id_product,
                            quantite,
                            prix_unitaire
                        ) VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $id_commande,
                        $item['product']['id_product'],
                        $item['quantite'],
                        $item['product']['prix']
                    ]);

                    // Mettre à jour la quantité disponible
                    $stmt = $connection->prepare("
                        UPDATE product 
                        SET quantite = quantite - ? 
                        WHERE id_product = ?
                    ");
                    $stmt->execute([$item['quantite'], $item['product']['id_product']]);
                }
            }

            // Valider la transaction
            $connection->commit();

            // Stocker l'ID de commande dans la session
            $_SESSION['last_commande_id'] = $id_commande;

            // Vider le panier et la réservation en cours
            unset($_SESSION['panier']);
            unset($_SESSION['reservation']);

            // Rediriger vers la page de confirmation
            header("Location: confirmation_commande.php?id=" . $id_commande);
            exit();

        } catch (Exception $e) {
            $connection->rollBack();
            $_SESSION['error'] = $e->getMessage();
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier et Validation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .panier-section, .form-container {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .panier-section h2, .form-container h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-cart i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-cart p {
            font-size: 20px;
            color: #666;
            margin-bottom: 30px;
        }

        .empty-cart .btn {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .empty-cart .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,120,49,0.3);
        }

        .reservation-summary {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #ff7831;
        }

        .reservation-summary h3 {
            font-size: 22px;
            color: #333;
            margin-bottom: 15px;
        }

        .reservation-details p {
            font-size: 16px;
            color: #555;
            margin: 10px 0;
        }

        .reservation-details p strong {
            color: #333;
        }

        .panier-items {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .panier-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
            transition: all 0.3s ease;
            position: relative;
        }

        .panier-item:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .item-image {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details {
            flex: 1;
        }

        .item-details h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        .price {
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }

        .price span {
            font-weight: 600;
            color: #333;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #ddd;
            background: #f8f8f8;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            background: #ff7831;
            color: white;
            border-color: #ff7831;
        }

        .quantity-control input {
            width: 60px;
            height: 36px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background: #fff;
        }

        .quantity-control input:focus {
            border-color: #ff7831;
            outline: none;
        }

        .total {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin: 10px 0;
        }

        .stock-info {
            font-size: 14px;
            color: #666;
        }

        .btn-delete {
            background: none;
            border: none;
            color: #ff4444;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.2s ease;
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .btn-delete:hover {
            color: #cc0000;
            transform: scale(1.1);
        }

        .panier-summary {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            text-align: right;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .summary-row:last-child {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input[type="tel"]:focus {
            border-color: #ff7831;
            outline: none;
            box-shadow: 0 0 5px rgba(255,120,49,0.2);
        }

        .form-group small {
            font-size: 12px;
            color: #666;
            display: block;
            margin-top: 5px;
        }

        .total-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .total-section h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
        }

        .total-section p {
            font-size: 16px;
            color: #555;
            margin: 10px 0;
        }

        .total-section .total {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #ff9f4d, #ff7831);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,120,49,0.3);
        }

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
        }

        .alert-error {
            background: #fff5f5;
            border-left: 4px solid #ff4444;
        }

        .alert-success {
            background: #f0fff4;
            border-left: 4px solid #48bb78;
        }

        .alert-icon {
            font-size: 24px;
        }

        .alert-error .alert-icon {
            color: #ff4444;
        }

        .alert-success .alert-icon {
            color: #48bb78;
        }

        .alert-close {
            background: none;
            border: none;
            color: #718096;
            cursor: pointer;
            padding: 5px;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        @keyframes slideOut {
            from { transform: translateX(0); }
            to { transform: translateX(100%); }
        }

        .removing {
            animation: fadeOut 0.3s ease-out, slideOut 0.3s ease-out;
        }

        @media (max-width: 768px) {
            .panier-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .item-image {
                width: 100%;
                height: 200px;
            }

            .btn-delete {
                top: 10px;
                right: 10px;
            }

            .container {
                padding: 0 15px;
            }

            .panier-section, .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="alert-content">
                    <h3>Attention</h3>
                    <p><?php echo htmlspecialchars($_SESSION['error']); ?></p>
                </div>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <div class="alert-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="alert-content">
                    <h3>Succès</h3>
                    <p><?php echo htmlspecialchars($_SESSION['success']); ?></p>
                </div>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="panier-section">
            <h2>Votre Panier</h2>
            <?php if (empty($panier) && !isset($_SESSION['reservation'])): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Votre panier est vide.</p>
                    <a href="products.php" class="btn">Continuer vos achats</a>
                </div>
            <?php else: ?>
                <?php if (isset($_SESSION['reservation'])): ?>
                    <div class="reservation-summary">
                        <h3>Réservation du terrain</h3>
                        <div class="reservation-details">
                            <p><strong>Terrain :</strong> <?php echo htmlspecialchars($_SESSION['reservation']['terrain_nom']); ?></p>
                            <p><strong>Date :</strong> <?php echo htmlspecialchars($_SESSION['reservation']['date_r']); ?></p>
                            <p><strong>Heure :</strong> <?php echo htmlspecialchars($_SESSION['reservation']['time_r']); ?></p>
                            <p><strong>Prix :</strong> <?php echo htmlspecialchars($_SESSION['reservation']['terrain_prix']); ?> DT</p>
                            <a href="?supprimer_reservation=1" class="btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer cette réservation ?');">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($panier)): ?>
                    <div class="panier-items">
                        <?php foreach ($panier as $item): ?>
                            <div class="panier-item" data-product-id="<?php echo $item['product']['id_product']; ?>">
                                <div class="item-image">
                                    <img src="img/<?php echo htmlspecialchars($item['product']['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product']['nom_produit']); ?>">
                                </div>
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['product']['nom_produit']); ?></h3>
                                    <p class="price">Prix unitaire : <span><?php echo number_format($item['product']['prix'], 2); ?></span> DT</p>
                                    <div class="quantity-control">
                                        <button class="quantity-btn minus" onclick="decrementQuantity(this)">-</button>
                                        <input type="number" 
                                               name="quantite" 
                                               value="<?php echo $item['quantite']; ?>" 
                                               min="1" 
                                               max="<?php echo $item['product']['quantite']; ?>"
                                               onchange="updateQuantity(this, <?php echo $item['product']['id_product']; ?>, <?php echo $item['product']['prix']; ?>, <?php echo $item['product']['quantite']; ?>)">
                                        <button class="quantity-btn plus" onclick="incrementQuantity(this)">+</button>
                                    </div>
                                    <p class="total">Total : <span class="item-total"><?php echo number_format($item['total'], 2); ?></span> DT</p>
                                    <p class="stock-info">Stock disponible : <span class="stock-count"><?php echo $item['product']['quantite']; ?></span></p>
                                </div>
                                <button class="btn-delete" onclick="return confirmDelete(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="panier-summary">
                        <div class="summary-row">
                            <span>Sous-total équipements :</span>
                            <span id="subtotal-equipements"><?php echo number_format($total_equipements, 2); ?> DT</span>
                        </div>
                        <?php if (isset($_SESSION['reservation'])): ?>
                            <div class="summary-row">
                                <span>Terrain :</span>
                                <span id="subtotal-terrain"><?php echo number_format($total_reservation, 2); ?> DT</span>
                            </div>
                        <?php endif; ?>
                        <div class="summary-row">
                            <span>Total :</span>
                            <span id="grand-total"><?php echo number_format($total_general, 2); ?> DT</span>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['reservation']) || !empty($panier)): ?>
            <div class="form-container">
                <h2>Validation de la commande</h2>
                <form method="post" id="validationForm">
                    <div class="form-group">
                        <label for="telephone">Numéro de téléphone :</label>
                        <input type="tel" id="telephone" name="telephone" required pattern="[0-9]{8}" value="<?php echo htmlspecialchars($_SESSION['reservation']['phone'] ?? ''); ?>">
                        <small>Format : 8 chiffres (ex. 12345678)</small>
                    </div>

                    <div class="total-section">
                        <h3>Récapitulatif</h3>
                        <?php if (isset($_SESSION['reservation'])): ?>
                            <p><strong>Terrain :</strong> <?php echo number_format($total_reservation, 2); ?> DT</p>
                        <?php endif; ?>
                        <?php if (!empty($panier)): ?>
                            <p><strong>Équipements :</strong> <span id="recap-equipements"><?php echo number_format($total_equipements, 2); ?></span> DT</p>
                        <?php endif; ?>
                        <p class="total"><strong>Total à payer :</strong> <span id="recap-total"><?php echo number_format($total_general, 2); ?></span> DT</p>
                    </div>

                    <button type="submit" name="valider_commande" class="btn-submit">Confirmer la commande</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Stocker le prix du terrain pour le JavaScript
        const terrainPrice = <?php echo json_encode($total_reservation); ?>;

        // Fonction de confirmation de suppression
        function confirmDelete(button) {
            if (confirm('Voulez-vous vraiment supprimer cet article du panier ?')) {
                removeItem(button);
            }
            return false;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('validationForm');

            if (form) {
                form.addEventListener('submit', function(e) {
                    const telephone = document.getElementById('telephone');
                    if (!telephone.value.match(/^[0-9]{8}$/)) {
                        e.preventDefault();
                        showNotification('Veuillez entrer un numéro de téléphone valide (8 chiffres).', 'error');
                    }
                });
            }
        });

        function incrementQuantity(button) {
            const input = button.parentElement.querySelector('input');
            if (!input) return;
            
            const max = parseInt(input.getAttribute('max'));
            const currentValue = parseInt(input.value);
            
            if (currentValue < max) {
                input.value = currentValue + 1;
                input.dispatchEvent(new Event('change'));
            }
        }

        function decrementQuantity(button) {
            const input = button.parentElement.querySelector('input');
            if (!input) return;
            
            const currentValue = parseInt(input.value);
            
            if (currentValue > 1) {
                input.value = currentValue - 1;
                input.dispatchEvent(new Event('change'));
            }
        }

        function updateQuantity(input, productId, prixUnitaire, stockDisponible) {
            if (!input) return;
            
            let quantite = parseInt(input.value);
            
            if (quantite > stockDisponible) {
                showNotification('La quantité ne peut pas dépasser le stock disponible', 'error');
                input.value = stockDisponible;
                quantite = stockDisponible;
            }

            const itemDetails = input.closest('.item-details');
            if (!itemDetails) return;

            const total = quantite * prixUnitaire;
            const itemTotal = itemDetails.querySelector('.item-total');
            if (itemTotal) {
                itemTotal.textContent = total.toFixed(2);
            }

            updateTotal();
            updateServerQuantity(productId, quantite);
        }

        function updateTotal() {
            let totalEquipements = 0;
            document.querySelectorAll('.item-total').forEach(function(element) {
                totalEquipements += parseFloat(element.textContent);
            });

            const totalGeneral = totalEquipements + terrainPrice;

            const subtotalEquipementsElement = document.getElementById('subtotal-equipements');
            const grandTotalElement = document.getElementById('grand-total');
            const recapEquipementsElement = document.getElementById('recap-equipements');
            const recapTotalElement = document.getElementById('recap-total');

            if (subtotalEquipementsElement) {
                subtotalEquipementsElement.textContent = totalEquipements.toFixed(2) + ' DT';
            }
            if (grandTotalElement) {
                grandTotalElement.textContent = totalGeneral.toFixed(2) + ' DT';
            }
            if (recapEquipementsElement) {
                recapEquipementsElement.textContent = totalEquipements.toFixed(2);
            }
            if (recapTotalElement) {
                recapTotalElement.textContent = totalGeneral.toFixed(2);
            }
        }

        function updateServerQuantity(productId, quantite) {
            fetch('update_quantity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id_product=${productId}&quantite=${quantite}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Réponse invalide:', text);
                        throw new Error('Réponse invalide du serveur');
                    }
                });
            })
            .then(data => {
                if (data.success) {
                    showNotification('Quantité mise à jour avec succès', 'success');
                    updateTotal();
                } else {
                    showNotification(data.message || 'Erreur lors de la mise à jour de la quantité', 'error');
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion: ' + error.message, 'error');
                location.reload();
            });
        }

        function removeItem(button) {
            const item = button.closest('.panier-item');
            if (!item) return;
            
            const productId = item.dataset.productId;
            if (!productId) return;
            
            item.classList.add('removing');
            
            setTimeout(() => {
                fetch('update_quantity.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id_product=${productId}&quantite=0`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        item.remove();
                        updateTotal();
                        showNotification('Produit retiré du panier', 'success');
                        
                        if (document.querySelectorAll('.panier-item').length === 0) {
                            location.reload();
                        }
                    } else {
                        showNotification(data.message || 'Erreur lors de la suppression du produit', 'error');
                        item.classList.remove('removing');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur de connexion', 'error');
                    item.classList.remove('removing');
                });
            }, 300);
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div class="alert-icon">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                </div>
                <div class="alert-content">
                    <p>${message}</p>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }

        const style = document.createElement('style');
        style.textContent = `
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateX(120%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: #f0fff4;
            border-left: 4px solid #48bb78;
        }

        .notification.error {
            background: #fff5f5;
            border-left: 4px solid #ff4444;
        }

        .notification .alert-icon {
            font-size: 24px;
        }

        .notification.success .alert-icon {
            color: #48bb78;
        }

        .notification.error .alert-icon {
            color: #ff4444;
        }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
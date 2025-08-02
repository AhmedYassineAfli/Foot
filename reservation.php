<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['firstname'])) {
    header('Location: register.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$productId = $_GET['id'];

try {
    $connection = new PDO('mysql:host=localhost;dbname=urbain_db', 'root', '');
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les informations du produit
    $stmt = $connection->prepare("SELECT * FROM product WHERE id_product = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product || $product['type_vente'] !== 'location') {
        $_SESSION['error'] = "Ce produit n'est pas disponible à la location.";
        header('Location: products.php');
        exit();
    }

    // Traitement du formulaire de réservation
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];

        // Vérifier les conflits de réservation
        $check_stmt = $connection->prepare("
            SELECT COUNT(*) FROM location 
            WHERE id_product = ? 
            AND statut IN ('en_attente', 'confirmee')
            AND (
                (date_debut BETWEEN ? AND ?)
                OR (date_fin BETWEEN ? AND ?)
                OR (? BETWEEN date_debut AND date_fin)
                OR (? BETWEEN date_debut AND date_fin)
            )
        ");
        $check_stmt->execute([$productId, $date_debut, $date_fin, $date_debut, $date_fin, $date_debut, $date_fin]);
        
        if ($check_stmt->fetchColumn() > 0) {
            $_SESSION['error'] = "Ce produit est déjà réservé pour cette période.";
        } else {
            // Insérer la réservation
            $insert_stmt = $connection->prepare("
                INSERT INTO location (id_product, id_user, date_debut, date_fin, heure_debut, heure_fin, statut)
                VALUES (?, ?, ?, ?, ?, ?, 'en_attente')
            ");
            $insert_stmt->execute([
                $productId,
                $_SESSION['id'],
                $date_debut,
                $date_fin,
                $heure_debut,
                $heure_fin
            ]);

            $_SESSION['success'] = "Votre réservation a été enregistrée avec succès!";
            header('Location: mes_reservations.php');
            exit();
        }
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div>
        <?php include 'navbar.php'; ?>
    </div>

    <div class="container">
        <h1>Réservation du produit : <?php echo $product['nom_produit']; ?></h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <span><?php echo $_SESSION['error']; ?></span>
                <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="product-info">
            <img src="img/<?php echo $product['photo']; ?>" alt="<?php echo $product['nom_produit']; ?>">
            <div class="details">
                <p><strong>Prix :</strong> <?php echo $product['prix']; ?> DT</p>
                <p><strong>Description :</strong> <?php echo $product['description']; ?></p>
                <p><strong>Disponible à partir du :</strong> <?php echo date('d/m/Y', strtotime($product['date_disponibilite'])); ?></p>
                <p><strong>Heure :</strong> <?php echo date('H:i', strtotime($product['heure_disponibilite'])); ?></p>
            </div>
        </div>

        <form method="POST" class="reservation-form">
            <div class="form-group">
                <label for="date_debut">Date de début :</label>
                <input type="date" id="date_debut" name="date_debut" required 
                    min="<?php echo $product['date_disponibilite']; ?>">
            </div>

            <div class="form-group">
                <label for="date_fin">Date de fin :</label>
                <input type="date" id="date_fin" name="date_fin" required>
            </div>

            <div class="form-group">
                <label for="heure_debut">Heure de début :</label>
                <input type="time" id="heure_debut" name="heure_debut" required>
            </div>

            <div class="form-group">
                <label for="heure_fin">Heure de fin :</label>
                <input type="time" id="heure_fin" name="heure_fin" required>
            </div>

            <button type="submit" class="btn-reserver">Réserver</button>
        </form>

        <div class="similar-products">
            <h2>Produits similaires</h2>
            <div class="products-container">
                <?php
                // Récupérer d'autres produits de la même catégorie
                $similar_stmt = $connection->prepare("
                    SELECT * FROM product 
                    WHERE type_vente = 'location' 
                    AND id_product != ? 
                    AND id_category = ? 
                    LIMIT 3
                ");
                $similar_stmt->execute([$productId, $product['id_category']]);
                $similar_products = $similar_stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($similar_products as $similar_product):
                ?>
                <div class="product-card">
                    <img src="img/<?php echo $similar_product['photo']; ?>" alt="<?php echo $similar_product['nom_produit']; ?>">
                    <h3><?php echo $similar_product['nom_produit']; ?></h3>
                    <p class="price"><?php echo $similar_product['prix']; ?> DT</p>
                    <p class="description"><?php echo substr($similar_product['description'], 0, 100) . '...'; ?></p>
                    <a href="reservation.php?id=<?php echo $similar_product['id_product']; ?>" class="btn-view">Voir détails</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <style>
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }

        .product-info {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .product-info img {
            width: 200px;
            height: 200px;
            object-fit: cover;
        }

        .details {
            flex: 1;
        }

        .reservation-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-reserver {
            background-color: #ff7831;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-reserver:hover {
            background-color: #e66a2a;
        }

        .similar-products {
            margin-top: 40px;
            padding: 20px 0;
        }

        .similar-products h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 0 20px;
        }

        .product-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card h3 {
            padding: 15px;
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .product-card .price {
            padding: 0 15px;
            font-size: 20px;
            font-weight: bold;
            color: #ff7831;
        }

        .product-card .description {
            padding: 0 15px 15px;
            color: #666;
            font-size: 14px;
        }

        .btn-view {
            display: block;
            text-align: center;
            padding: 10px;
            background-color: #ff7831;
            color: white;
            text-decoration: none;
            margin: 0 15px 15px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .btn-view:hover {
            background-color: #e66a2a;
        }

        @media (max-width: 768px) {
            .products-container {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        // Validation des dates
        document.getElementById('date_debut').addEventListener('change', function() {
            document.getElementById('date_fin').min = this.value;
        });
    </script>
</body>
</html> 
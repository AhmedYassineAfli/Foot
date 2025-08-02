<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

// Vérifier si l'utilisateur est un administrateur
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$message = '';
$error = '';

try {
    $connection = new PDO($dsn, $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Traiter le formulaire de retour
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['retourner'])) {
        $id_commande = $_POST['id_commande'];
        $id_product = $_POST['id_product'];
        $quantite = $_POST['quantite'];

        // Vérifier que la commande existe et n'est pas déjà retournée
        $stmt = $connection->prepare("
            SELECT dc.*, c.statut 
            FROM detail_commande dc 
            JOIN commande c ON dc.id_commande = c.id_commande 
            WHERE dc.id_commande = ? AND dc.id_product = ?
        ");
        $stmt->execute([$id_commande, $id_product]);
        $detail = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$detail) {
            throw new Exception("Commande ou produit non trouvé.");
        }

        if ($detail['statut'] === 'retourné') {
            throw new Exception("Cette commande a déjà été retournée.");
        }

        if ($quantite > $detail['quantite']) {
            throw new Exception("La quantité de retour ne peut pas être supérieure à la quantité commandée.");
        }

        // Démarrer une transaction
        $connection->beginTransaction();

        // Mettre à jour la quantité dans la base de données
        $stmt = $connection->prepare("UPDATE product SET quantite = quantite + ? WHERE id_product = ?");
        $stmt->execute([$quantite, $id_product]);

        // Mettre à jour le statut de la commande si tous les produits sont retournés
        $stmt = $connection->prepare("
            SELECT SUM(quantite) as total_retour 
            FROM detail_commande 
            WHERE id_commande = ? AND id_product = ?
        ");
        $stmt->execute([$id_commande, $id_product]);
        $total = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($total['total_retour'] >= $detail['quantite']) {
            $stmt = $connection->prepare("UPDATE commande SET statut = 'retourné' WHERE id_commande = ?");
            $stmt->execute([$id_commande]);
        }

        $connection->commit();
        $message = "Le produit a été retourné avec succès.";
    }

    // Récupérer les commandes en cours
    $stmt = $connection->prepare("
        SELECT c.id_commande, c.date_commande, c.statut, 
               p.id_product, p.nom_produit, p.image, 
               dc.quantite, dc.prix_unitaire
        FROM commande c
        JOIN detail_commande dc ON c.id_commande = dc.id_commande
        JOIN product p ON dc.id_product = p.id_product
        WHERE c.statut = 'en attente' OR c.statut = 'en cours'
        ORDER BY c.date_commande DESC
    ");
    $stmt->execute();
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Erreur de base de données : " . $e->getMessage();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retour de Produits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Retour de Produits</h1>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="commandes-list">
            <?php foreach ($commandes as $commande): ?>
                <div class="commande-card">
                    <div class="commande-header">
                        <h3>Commande #<?php echo $commande['id_commande']; ?></h3>
                        <span class="date"><?php echo date('d/m/Y', strtotime($commande['date_commande'])); ?></span>
                    </div>
                    
                    <div class="product-info">
                        <img src="<?php echo $commande['image']; ?>" alt="<?php echo $commande['nom_produit']; ?>">
                        <div class="details">
                            <h4><?php echo $commande['nom_produit']; ?></h4>
                            <p>Quantité: <?php echo $commande['quantite']; ?></p>
                            <p>Prix unitaire: <?php echo number_format($commande['prix_unitaire'], 2); ?> €</p>
                        </div>
                    </div>

                    <form method="POST" class="retour-form">
                        <input type="hidden" name="id_commande" value="<?php echo $commande['id_commande']; ?>">
                        <input type="hidden" name="id_product" value="<?php echo $commande['id_product']; ?>">
                        
                        <div class="form-group">
                            <label for="quantite_<?php echo $commande['id_commande']; ?>">Quantité à retourner:</label>
                            <input type="number" 
                                   name="quantite" 
                                   id="quantite_<?php echo $commande['id_commande']; ?>"
                                   min="1" 
                                   max="<?php echo $commande['quantite']; ?>"
                                   required>
                        </div>

                        <button type="submit" name="retourner" class="btn btn-primary">Valider le retour</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html> 
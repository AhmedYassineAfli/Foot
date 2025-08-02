<?php
session_start();
header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur non connecté']);
    exit();
}

// Vérifier si les paramètres nécessaires sont présents
if (!isset($_POST['id_product']) || !isset($_POST['quantite'])) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit();
}

$id_product = $_POST['id_product'];
$quantite = (int)$_POST['quantite'];

try {
    require_once('config/db.php');
    $connection = getDBConnection();
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Si la quantité est 0, supprimer l'article du panier
    if ($quantite === 0) {
        if (isset($_SESSION['panier'][$id_product])) {
            unset($_SESSION['panier'][$id_product]);
        }
        echo json_encode(['success' => true, 'message' => 'Article supprimé du panier']);
        exit();
    }

    // Vérifier la disponibilité du produit
    $stmt = $connection->prepare("SELECT quantite FROM product WHERE id_product = ?");
    $stmt->execute([$id_product]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
        exit();
    }

    if ($quantite > $product['quantite']) {
        echo json_encode(['success' => false, 'message' => 'Quantité non disponible']);
        exit();
    }

    // Mettre à jour la quantité dans le panier
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }

    $_SESSION['panier'][$id_product] = $quantite;

    echo json_encode(['success' => true, 'message' => 'Quantité mise à jour avec succès']);

} catch (PDOException $e) {
    error_log("Erreur PDO dans update_quantity.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
} catch (Exception $e) {
    error_log("Erreur dans update_quantity.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Une erreur est survenue']);
}
?> 
<?php

session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "urbain_db";

// Vérifier si l'utilisateur est connecté en tant qu'administrateur

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}

if (isset($_POST['commande_id'])) {
    $commande_id = $_POST['commande_id'];
    
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get command details
        $stmt = $conn->prepare("SELECT * FROM commande WHERE id_commande = ?");
        $stmt->execute([$commande_id]);
        $commande = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Decode products from JSON
        $produits = json_decode($commande['produits'], true);
        
        // Check product availability and update quantities
        foreach ($produits as $idProduit => $quantite) {
            // Check current quantity
            $check_stmt = $conn->prepare("SELECT quantite FROM product WHERE id_product = ?");
            $check_stmt->execute([$idProduit]);
            $current_quantity = $check_stmt->fetchColumn();
            
            if ($current_quantity < $quantite) {
                $_SESSION['error'] = "Le produit ID $idProduit n'est pas disponible en quantité suffisante.";
                header("Location: commande.php");
                exit();
            }
            
            // Update product quantity and availability in a single query
            $update_product = $conn->prepare("
                UPDATE product 
                SET quantite = quantite - ?,
                    disponibilite = CASE 
                        WHEN quantite - ? <= 0 THEN 'indisponible' 
                        ELSE 'disponible' 
                    END
                WHERE id_product = ?
            ");
            $update_product->execute([$quantite, $quantite, $idProduit]);
            
            // Verify the update was successful
            $verify_stmt = $conn->prepare("SELECT quantite, disponibilite FROM product WHERE id_product = ?");
            $verify_stmt->execute([$idProduit]);
            $result = $verify_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['quantite'] === $current_quantity) {
                $_SESSION['error'] = "Erreur lors de la mise à jour de la quantité du produit ID $idProduit.";
                header("Location: commande.php");
                exit();
            }
            
            // Log the update
            $_SESSION['success'] = "La quantité a été mise à jour. Nouvelle quantité: " . $result['quantite'] . 
                                 ", Disponibilité: " . $result['disponibilite'];
        }
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "Erreur: " . $e->getMessage();
    }
    
    header("Location: commande.php");
    exit();
}

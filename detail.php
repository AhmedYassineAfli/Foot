<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si la session est active
if (!isset($_SESSION['firstname'])) {
    // La session n'est pas active, rediriger vers la page de connexion
    header('Location: register.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="card.css">
    <!-- swipper css link -->
    
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
    <style>
        .alert {
            padding: 15px;
            margin: 20px auto;
            max-width: 600px;
            border-radius: 8px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideIn 0.5s ease-out;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
    <title>Document</title>
</head>
<body>

<?php
include 'navbar.php';
?>
<div class="card-dtl" >
<?php
require_once('connexion.php');

if (isset($_GET['afficher'])) {
    $id = $_GET['afficher'];

    try {
        $connection = new PDO('mysql:host=localhost;dbname=urbain_db', 'root', '');

        $query = "SELECT * FROM product WHERE id_product = '$id'";

        $stmt = $connection->query($query);
        $data = $stmt->fetch();

        echo '<div class="articled" align="center" >';
        echo '<h2>Détail product : '.$data['nom_produit'].'</h2>';
        echo '<img src="img/'.$data['photo'].'" width="400px" height="350px">';
        echo '<br>';
        echo '<h3>'.$data['nom_produit'].'</h3>';
        echo '<br>';
        echo '<h3>'.$data['prix'].' DT'. '</h3>';
        echo '<br>';
        echo '<div class="description">'.$data['description'].'</div>';
        echo '<p><strong>Disponibilité :</strong> ' . $data['disponibilite'] . '</p>';
        echo '<p><strong>Quantité en stock :</strong> ' . $data['quantite'] . '</p>';
        
        if ($data['quantite'] > 0 && $data['disponibilite'] === 'disponible') {
            echo '<form action="products.php?id='.$id.'" method="post">';
            echo '<button type="submit" name="ajouter" class="btnd">Ajouter au panier</button>';
            echo '</form>';
        } else {
            echo '<div class="alert alert-error">';
            echo '<span>Ce produit n\'est plus disponible en stock.</span>';
            echo '</div>';
        }
        echo '</div>';

    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
}
?>
</div>
</body>
</html>

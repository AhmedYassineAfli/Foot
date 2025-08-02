<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin-login.php');
    exit();
}


if (isset($_GET['id'])) {
    $produitId = $_GET['id'];

    // Supprimer le produit de la base de données
    try {
        $connection = new PDO('mysql:host=localhost;dbname=urbain_db', 'root', '');
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM product WHERE id_product = :id";
        $stmt = $connection->prepare($query);
        $stmt->bindParam(':id', $produitId);
        $stmt->execute();

        // Rediriger vers la page de succès ou une autre page d'administration
        header('Location: admin_success.php');
        exit();
    } catch (PDOException $e) {
        echo 'Erreur de connexion à la base de données : ' . $e->getMessage();
    }
}

// Récupérer tous les produits de la base de données
try {
    $connection = new PDO('mysql:host=localhost;dbname=urbain_db', 'root', '');
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM product";
    $stmt = $connection->query($query);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ajouter le chemin d'accès relatif à la colonne 'photo'
    foreach ($products as &$product) {
        $product['photo'] = 'img/' . $product['photo'];
    }
} catch (PDOException $e) {
    echo 'Erreur de connexion à la base de données : ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer les produits</title>
    <link rel="stylesheet" type="text/css" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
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
        .action-btn {
            background: #ff7831;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .action-btn:hover {
            background: #e65c1f;
        }
        .add-btn {
            display: block;
            margin: 20px auto;
            background: #ff7831;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s;
        }
        .add-btn:hover {
            background: #e65c1f;
        }
    </style>
</head>
<body>
<?php include 'nav_admin.php'; ?>
<div class="container">
    <h1>Admin connecté : <?php echo $_SESSION['firstname_ad']; ?></h1>
    <h2>Gestion des produits</h2>
    <table class="products-table">
        <tr>
            <th>Photo</th>
            <th>Nom du produit</th>
            <th>Prix</th>
            <th>Description</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($products as $product) : ?>
            <tr>
                <td><img src="<?php echo $product['photo']; ?>" width="100"></td>
                <td><?php echo $product['nom_produit']; ?></td>
                <td><?php echo $product['prix']; ?></td>
                <td><?php echo $product['description']; ?></td>
                <td><?php echo $product['category']; ?></td>
                <td>
                    <a href="gestion_produit.php?id=<?php echo $product['id_product']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                        <button  ><i class="fa-solid fa-trash"></i></button>
                    </a>
                    <a href="modifier.php?id=<?php echo $product['id_product']; ?>">
                        <button style="background-color: green;" ><i class="fa-solid fa-pen-to-square"></i></button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="admin.php" class="add-btn">Ajouter un produit</a>
</div>
</body>
</html>

<script >
    let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');



menu.onclick = ()  => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
};


window.onscroll = ()  => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
};

</script>

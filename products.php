<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['firstname'])) {
    header('Location: register.php');
    exit();
}

$panierCount = 0;
if (isset($_SESSION['panier'])) {
    $panierCount = count($_SESSION['panier']);
}

require_once('config/db.php');
$conn = getDBConnection();

// Vérifier si le formulaire d'ajout au panier a été soumis
if (isset($_POST['ajouter']) && isset($_GET['id'])) {
    $productId = $_GET['id'];

    try {
        $connection = $conn;
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Vérifier la disponibilité du produit
        $check_stmt = $connection->prepare("SELECT quantite, type_location FROM product WHERE id_product = ?");
        $check_stmt->execute([$productId]);
        $product_info = $check_stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier si le produit est déjà loué
        if ($product_info['type_location'] === 'louer') {
            $_SESSION['error'] = "Ce produit est déjà loué.";
            header('Location: products.php');
            exit();
        }

        // Vérifier si le panier existe dans la session, sinon le créer
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = array();
        }

        // Le produit existe déjà dans le panier, augmenter la quantité
        if (array_key_exists($productId, $_SESSION['panier'])) {
            $_SESSION['panier'][$productId]++;
        } else {
            // Le produit n'est pas encore dans le panier, l'ajouter avec une quantité de 1
            $_SESSION['panier'][$productId] = 1;
        }

        $_SESSION['success'] = "Produit ajouté au panier avec succès!";
        header('Location: products.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur de connexion à la base de données : " . $e->getMessage();
        header('Location: products.php');
        exit();
    }
}

// Récupérer la catégorie sélectionnée (s'il y a lieu)
$category = '';
if (isset($_GET['category'])) {
    $category = $_GET['category'];
}

// Récupérer le type sélectionné (s'il y a lieu)
$type = '';
if (isset($_GET['type'])) {
    $type = $_GET['type'];
}

// Récupérer le filtre par prix sélectionné (s'il y a lieu)
$priceFilter = '';
if (isset($_GET['price'])) {
    $priceFilter = $_GET['price'];
}

try {
    $connection = $conn;
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Préparer la requête SQL en fonction de la catégorie, le type et le filtre par prix sélectionnés
    $sql = "SELECT * FROM product WHERE 1=1";
    $params = array();
    if ($category && $category !== 'all') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    if ($type && $type !== 'all') {
        $sql .= " AND type = :type";
        $params[':type'] = $type;
    }

    // Ajouter le filtre par prix à la requête SQL
    switch ($priceFilter) {
        case 'asc':
            $sql .= " ORDER BY prix ASC";
            break;
        case 'desc':
            $sql .= " ORDER BY prix DESC";
            break;
        case '0-50':
            $sql .= " AND prix >= 0 AND prix <= 50";
            break;
        case '50-100':
            $sql .= " AND prix > 50 AND prix <= 100";
            break;
        case '100-150':
            $sql .= " AND prix > 100 AND prix <= 150";
            break;
        case '150-200':
            $sql .= " AND prix > 150 AND prix <= 200";
            break;
        case '200-500':
            $sql .= " AND prix > 200 AND prix <= 500";
            break;
        case '500+':
            $sql .= " AND prix > 500";
            break;
    }

    $statement = $connection->prepare($sql);
    $statement->execute($params);
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="card.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Nos Produits et Terrains</title>
</head>
<style>
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('img/bernabeu.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: #fff;
    font-family: 'Poppins', sans-serif;
}

.product {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.card:hover img {
    transform: scale(1.05);
}

.card .content {
    padding: 1.5rem;
}

.card .title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #fff;
}

.card .price {
    font-size: 1.3rem;
    color: #ff7831;
    font-weight: 600;
    margin-bottom: 1rem;
}

.card .description {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 1rem;
    font-size: 0.9rem;
    line-height: 1.4;
}

.card .btns {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btnd {
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 8px;
    background: #ff7831;
    color: white;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btnd:hover {
    background: #e66a25;
}

.btnd[disabled] {
    background: #666;
    cursor: not-allowed;
}

.heading {
    text-align: center;
    padding: 3rem 1rem;
    position: relative;
}

.heading h1 {
    font-size: 2.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin: 0;
    position: relative;
    display: inline-block;
}

.heading h1:after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 3px;
    background: #ff7831;
}

.cart-button {
    position: fixed;
    right: 2rem;
    top: 5rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 1rem;
    border-radius: 50%;
    color: white;
    text-decoration: none;
    transition: transform 0.3s ease;
    z-index: 100;
}

.cart-button:hover {
    transform: scale(1.1);
}

.disponibilite {
    background: rgba(255, 0, 0, 0.1);
    color: #ff4444;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    margin: 1rem 0;
    font-size: 0.9rem;
}
</style>
<body>
    <div>
        <?php include 'navbar.php'; ?>
        <a href="panier_validation.php" class="cart-button">
            <span class="cart-count" style="font-size: 15px; color: #ff7831; font-size: 15px; position: absolute; top: -5px; right: 4px;"><?php echo $panierCount; ?></span>
            <i class="fas fa-shopping-cart"></i>
        </a>
    </div>

    <div class="heading" style="background: url(img/bach-1.png) no-repeat">
        <h1>Urbain Store</h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="alert-content">
                <h3>Attention</h3>
                <p><?php echo $_SESSION['error']; ?></p>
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
                <p><?php echo $_SESSION['success']; ?></p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
        
    


    <section class="product">
        <?php foreach ($products as $product): ?>
            <div class="card">
                <img src="img/<?php echo $product['photo']; ?>" alt="<?php echo $product['nom_produit']; ?>">
                <div class="content">
                    <div class="title"><?php echo $product['nom_produit']; ?></div>
                    <div class="price"><?php echo $product['prix']; ?> DT</div>
                    <div class="description"><?php echo $product['description']; ?></div>
                    <?php if ($product['type_location'] === 'louer'): ?>
                        <div class="disponibilite">
                            <p>Ce produit est actuellement loué</p>
                        </div>
                    <?php endif; ?>
                    <div class="btns">
                        <form action="products.php?id=<?php echo $product['id_product']; ?>" method="post">
                            <button type="submit" name="ajouter" class="btnd" <?php echo $product['type_location'] === 'louer' ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </form>
                        <a href="detail.php?afficher=<?php echo $product['id_product']; ?>" class="btnd">Voir Détail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="footer">

<div class="box-container">
    <div class="box">
        <h3>Quick links</h3>
        <a href="index.php"> <i class="fas fa-angle-right"></i> Home</a>
        <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
        <a href="package.php"> <i class="fas fa-angle-right"></i> package</a>
        <a href="book_form.php"> <i class="fas fa-angle-right"></i> Book</a>
    </div>

    <div class="box">
        <h3>Extra links</h3>
        <a href="#"> <i class="fas fa-angle-right"></i> Ask questions</a>
        <a href="#"> <i class="fas fa-angle-right"></i> About us</a>
        <a href="#"> <i class="fas fa-angle-right"></i> Privacy policy</a>
        <a href="#"> <i class="fas fa-angle-right"></i> Term of use</a>
    </div>



    <div class="box">
        <h3>Contact info</h3>
        <a href="#"> <i class="fas fa-phone"></i> +216 70 115 247 </a>
        <a href="#"> <i class="fas fa-phone"></i> +216 79 845 254 </a>
        <a href="#"> <i class="fas fa-envelope"></i> Gestionterrain@gmail.com </a>
        <a href="#"> <i class="fas fa-map"></i> Ben Arous, Tunis </a>
       
    </div>


    <div class="box">
        <h3>Follow us</h3>
        <a href="#"> <i class="fab fa-facebook-f"></i> Facebook </a>
        <a href="#"> <i class="fab fa-instagram"></i> Instagram </a>
        <a href="#"> <i class="fab fa-twitter"></i> Twitter </a>
        <a href="#"> <i class="fab fa-linkedin"></i> Linkedin </a>
    </div>


</div>

<div class="credit">Created by <span>ISET RADES</span> all right reserved!</div>


</section>

    <script>
        // Fonction pour mettre à jour les filtres et recharger la page
        function updateFilters() {
            const category = getCheckedValue('category');
            const type = getCheckedValue('type');
            const price = getCheckedValue('price');
            
            let url = 'products.php';
            const params = [];
            
            if (category && category !== 'all') params.push(`category=${category}`);
            if (type && type !== 'all') params.push(`type=${type}`);
            if (price) params.push(`price=${price}`);
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            window.location.href = url;
        }

        // Fonction pour obtenir la valeur cochée d'un groupe de radio buttons
        function getCheckedValue(name) {
            const radios = document.querySelectorAll(`input[name="${name}"]`);
            for (const radio of radios) {
                if (radio.checked) {
                    return radio.value;
                }
            }
            return '';
        }

        // Fonction pour décocher les autres radios du même groupe
        function uncheckOthers(currentRadio) {
            const radios = document.querySelectorAll(`input[name="${currentRadio.name}"]`);
            radios.forEach(radio => {
                if (radio !== currentRadio) {
                    radio.checked = false;
                }
            });
        }

        // Ajouter les écouteurs d'événements pour tous les filtres
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    uncheckOthers(this);
                }
                updateFilters();
            });
        });
    </script>

    <style>
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 400px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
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

        .alert-content {
            flex: 1;
        }

        .alert-content h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .alert-content p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #4a5568;
        }

        .alert-close {
            background: none;
            border: none;
            color: #718096;
            cursor: pointer;
            padding: 5px;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .alert-close:hover {
            color: #2d3748;
        }
        

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .alert {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }
    </style>

</body>
</html>


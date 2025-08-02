<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique - Urbain Football</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .shop-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }

        .shop-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            color: #fff;
            font-size: 2.5em;
            margin-bottom: 50px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: #ff7831;
        }

        .shop-filters {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 25px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #ff7831;
            transform: translateY(-2px);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .product-image {
            position: relative;
            height: 300px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff7831;
            color: #fff;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
        }

        .product-info {
            padding: 20px;
            color: #fff;
        }

        .product-category {
            font-size: 0.9em;
            color: #ff7831;
            margin-bottom: 10px;
        }

        .product-title {
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 1.3em;
            font-weight: bold;
            color: #ff7831;
            margin-bottom: 15px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .add-to-cart {
            flex: 1;
            padding: 10px;
            background: #ff7831;
            border: none;
            border-radius: 25px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-to-cart:hover {
            background: #ff5a00;
            transform: translateY(-2px);
        }

        .wishlist-btn {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 50%;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .wishlist-btn:hover {
            background: #ff7831;
            transform: translateY(-2px);
        }

        .cart-icon {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff7831;
            color: #fff;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .cart-icon:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #fff;
            color: #ff7831;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8em;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count">0</span>
    </div>

    <section class="shop-section">
        <div class="shop-container">
            <h1 class="section-title">Boutique</h1>

            <div class="shop-filters">
                <button class="filter-btn active" data-filter="all">Tous</button>
                <button class="filter-btn" data-filter="maillots">Maillots</button>
                <button class="filter-btn" data-filter="chaussures">Chaussures</button>
                <button class="filter-btn" data-filter="accessoires">Accessoires</button>
            </div>

            <div class="products-grid">
                <!-- Produit 1 -->
                <div class="product-card" data-category="maillots">
                    <div class="product-image">
                        <img src="img/shop/jersey1.jpg" alt="Maillot Urbain Eagles">
                        <span class="product-badge">Nouveau</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Maillots</div>
                        <h3 class="product-title">Maillot Urbain Eagles 2024</h3>
                        <div class="product-price">89.99 €</div>
                        <div class="product-actions">
                            <button class="add-to-cart">Ajouter au panier</button>
                            <button class="wishlist-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 2 -->
                <div class="product-card" data-category="chaussures">
                    <div class="product-image">
                        <img src="img/shop/shoes1.jpg" alt="Chaussures de foot">
                        <span class="product-badge">-20%</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Chaussures</div>
                        <h3 class="product-title">Chaussures Pro Elite</h3>
                        <div class="product-price">129.99 €</div>
                        <div class="product-actions">
                            <button class="add-to-cart">Ajouter au panier</button>
                            <button class="wishlist-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 3 -->
                <div class="product-card" data-category="accessoires">
                    <div class="product-image">
                        <img src="img/shop/ball1.jpg" alt="Ballon de foot">
                    </div>
                    <div class="product-info">
                        <div class="product-category">Accessoires</div>
                        <h3 class="product-title">Ballon Pro Match</h3>
                        <div class="product-price">39.99 €</div>
                        <div class="product-actions">
                            <button class="add-to-cart">Ajouter au panier</button>
                            <button class="wishlist-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 4 -->
                <div class="product-card" data-category="maillots">
                    <div class="product-image">
                        <img src="img/shop/jersey2.jpg" alt="Maillot Urban Warriors">
                    </div>
                    <div class="product-info">
                        <div class="product-category">Maillots</div>
                        <h3 class="product-title">Maillot Urban Warriors 2024</h3>
                        <div class="product-price">89.99 €</div>
                        <div class="product-actions">
                            <button class="add-to-cart">Ajouter au panier</button>
                            <button class="wishlist-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Filtrage des produits
        const filterButtons = document.querySelectorAll('.filter-btn');
        const productCards = document.querySelectorAll('.product-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                const filter = button.getAttribute('data-filter');

                productCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Gestion du panier
        let cartCount = 0;
        const cartCountElement = document.querySelector('.cart-count');
        const addToCartButtons = document.querySelectorAll('.add-to-cart');

        addToCartButtons.forEach(button => {
            button.addEventListener('click', () => {
                cartCount++;
                cartCountElement.textContent = cartCount;
                
                // Animation du bouton
                button.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    button.style.transform = 'scale(1)';
                }, 100);
            });
        });

        // Gestion des favoris
        const wishlistButtons = document.querySelectorAll('.wishlist-btn');

        wishlistButtons.forEach(button => {
            button.addEventListener('click', () => {
                const icon = button.querySelector('i');
                icon.classList.toggle('far');
                icon.classList.toggle('fas');
                icon.style.color = icon.classList.contains('fas') ? '#ff7831' : '#fff';
            });
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html> 
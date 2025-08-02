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
    <title>Galerie Photos - Urbain Football</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gallery-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            min-height: 100vh;
        }

        .gallery-container {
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

        .gallery-filters {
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

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 1;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px;
            color: #fff;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        .gallery-title {
            font-size: 1.2em;
            margin-bottom: 5px;
        }

        .gallery-date {
            font-size: 0.9em;
            color: #ff7831;
        }

        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90vh;
            position: relative;
        }

        .lightbox-content img {
            max-width: 100%;
            max-height: 90vh;
            object-fit: contain;
        }

        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: #fff;
            font-size: 2em;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="gallery-section">
        <div class="gallery-container">
            <h1 class="section-title">Galerie Photos</h1>

            <div class="gallery-grid">
                <!-- Photo 1 -->
                <div class="gallery-item">
                    <img src="img/gallery/classico.jpg" alt="Match Real Madrid Vs FC Barcelone">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">Real Madrid Vs FC Barcelone</h3>
                        <p class="gallery-date">15 Mars 2024</p>
                    </div>
                </div>

                <!-- Photo 2 -->
                <div class="gallery-item">
                    <img src="img/gallery/entrain.jpg" alt="Entraînement Real Madrid">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">Champions League Real Madrid</h3>
                        <p class="gallery-date">10 Mars 2024</p>
                    </div>
                </div>

                <!-- Photo 3 -->
                <div class="gallery-item">
                    <img src="img/gallery/barc.jpg" alt="Cérémonie de remise des trophées">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">Copa Del Rey</h3>
                        <p class="gallery-date">22 Avril 2025</p>
                    </div>
                </div>

                <!-- Photo 4 -->
                <div class="gallery-item">
                    <img src="img/gallery/derby.jpg" alt="Derby Italia">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">Derby Italia</h3>
                        <p class="gallery-date">28 Avril 2025</p>
                    </div>
                </div>

                <!-- Photo 5 -->
                <div class="gallery-item">
                    <img src="img/gallery/inter.jpg" alt="Inter Milan">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">Inter Milan</h3>
                        <p class="gallery-date">25 Avril 2025</p>
                    </div>
                </div>

                <!-- Photo 6 -->
                <div class="gallery-item">
                    <img src="img/gallery/coppa.jpg" alt="Coppa Italia">
                    <div class="gallery-overlay">
                        <h3 class="gallery-title">AC Milan</h3>
                        <p class="gallery-date">20 Avril 2025</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="lightbox">
        <div class="lightbox-content">
            <span class="lightbox-close">&times;</span>
            <img src="" alt="">
        </div>
    </div>

    <script>
        // Filtrage des photos
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Mise à jour des boutons actifs
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                const filter = button.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Lightbox
        const lightbox = document.querySelector('.lightbox');
        const lightboxImg = lightbox.querySelector('img');
        const closeBtn = lightbox.querySelector('.lightbox-close');

        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const imgSrc = item.querySelector('img').src;
                lightboxImg.src = imgSrc;
                lightbox.classList.add('active');
            });
        });

        closeBtn.addEventListener('click', () => {
            lightbox.classList.remove('active');
        });

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                lightbox.classList.remove('active');
            }
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html> 
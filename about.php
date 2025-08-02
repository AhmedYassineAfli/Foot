<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Urbain Store</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/about-bg.jpg');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }

        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
        }

        .about-hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            animation: fadeInUp 1s ease 0.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .about-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 80px;
            align-items: center;
        }

        .about-section:nth-child(even) {
            direction: rtl;
        }

        .about-section:nth-child(even) .about-text {
            direction: ltr;
        }

        .about-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .about-image:hover {
            transform: translateY(-10px);
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-text {
            padding: 20px;
        }

        .about-text h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
            position: relative;
        }

        .about-text h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #ff7831;
        }

        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #666;
            margin-bottom: 20px;
        }

        .stats-section {
            background: #f8f9fa;
            padding: 80px 0;
            margin: 50px 0;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            padding: 0 20px;
        }

        .stat-item {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-item i {
            font-size: 2.5rem;
            color: #ff7831;
            margin-bottom: 15px;
        }

        .stat-item h3 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 10px;
        }

        .stat-item p {
            color: #666;
            font-size: 1.1rem;
        }

        .team-section {
            padding: 80px 0;
        }

        .team-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .team-member {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .team-member img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .team-info {
            padding: 20px;
            text-align: center;
        }

        .team-info h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 5px;
        }

        .team-info p {
            color: #666;
            margin-bottom: 15px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-links a {
            color: #666;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #ff7831;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .about-section {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-hero h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    

    

    <section class="home-about">

<div class="image">

    <img src="img/photo-about-1.png" alt="">

</div>

<div class="content">
    <h3>About us</h3>
    <p>Urbain Foot est une plateforme dédiée aux passionnés de football, amateurs comme professionnels. 
        Notre objectif est de rendre la pratique du foot plus accessible et agréable, 
        en permettant la réservation rapide de terrains directement en ligne. 
        En plus de cela, nous proposons la location d’accessoires indispensables comme des ballons, 
        crampons ou gants de gardien, pour que vous puissiez jouer sans contrainte, 
        même si vous avez oublié votre matériel. Avec des infrastructures modernes, 
        un service client réactif et une ambiance conviviale, 
        nous vous offrons une expérience foot unique, simple et 100% plaisir.</p>

</div>


<!-- about-2 -->

</section>

    </div>

    <div class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>1000+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-store"></i>
                <h3>5</h3>
                <p>Locations</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-trophy"></i>
                <h3>50+</h3>
                <p>Products</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-star"></i>
                <h3>4.8</h3>
                <p>Customer Rating</p>
            </div>
        </div>
    </div>

    <div class="team-section">
        <div class="team-container">
            <h2 style="text-align: center; margin-bottom: 50px;">Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="img/slimen.png" alt="Team Member">
                    <div class="team-info">
                        <h3>Bouthour Slimen</h3>
                        <p>Founder & CEO</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <img src="img/yassine.jpg" alt="Team Member">
                    <div class="team-info">
                        <h3>Afli Ahmed Yassine</h3>
                        <p>Founder & CEO</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <img src="img/anas.png" alt="Team Member">
                    <div class="team-info">
                        <h3>Ben Missoum Anas</h3>
                        <p>Founder & CEO</p>
                            <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html> 
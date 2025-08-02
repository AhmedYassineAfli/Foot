<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-section">
                <h3>Liens Rapides</h3>
                <ul>
                    <li><a href="index.php"><i class="fas fa-angle-right"></i> Accueil</a></li>
                    <li><a href="football.php"><i class="fas fa-angle-right"></i> Nos Équipes</a></li>
                    <li><a href="competition.php"><i class="fas fa-angle-right"></i> Compétitions</a></li>
                    <li><a href="shop.php"><i class="fas fa-angle-right"></i> Boutique</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Informations</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-angle-right"></i> À propos</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Contact</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Conditions d'utilisation</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Politique de confidentialité</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact</h3>
                <ul class="contact-info">
                    <li><i class="fas fa-phone"></i> +216 70 115 247</li>
                    <li><i class="fas fa-phone"></i> +216 79 845 254</li>
                    <li><i class="fas fa-envelope"></i> contact@urbainfootball.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Ben Arous, Tunis</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Suivez-nous</h3>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
                <div class="newsletter">
                    <h4>Newsletter</h4>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Votre email">
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 Urbain Football. Tous droits réservés.</p>
        </div>
    </div>

    <style>
        .footer {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #fff;
            padding: 60px 0 20px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            color: #ff7831;
            font-size: 1.2em;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: #ff7831;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-section ul li a:hover {
            color: #ff7831;
            transform: translateX(5px);
        }

        .contact-info li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: #ff7831;
            transform: translateY(-3px);
        }

        .newsletter h4 {
            margin-bottom: 15px;
            color: #fff;
        }

        .newsletter-form {
            display: flex;
            gap: 10px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .newsletter-form input::placeholder {
            color: #999;
        }

        .newsletter-form button {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 50%;
            background: #ff7831;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-form button:hover {
            background: #ff5a00;
            transform: translateY(-2px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #999;
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .social-links {
                justify-content: center;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .newsletter-form button {
                width: 100%;
                border-radius: 25px;
            }
        }
    </style>
</footer> 
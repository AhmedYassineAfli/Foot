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
    <title>Compétitions - Urbain Football</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .competition-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }

        .competition-container {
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

        .competition-tabs {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .competition-tab {
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 30px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1em;
        }

        .competition-tab:hover, .competition-tab.active {
            background: #ff7831;
            transform: translateY(-2px);
        }

        .bracket-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 50px;
            overflow-x: auto;
            padding: 20px;
        }

        .bracket-round {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .round-title {
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.2em;
            text-transform: uppercase;
        }

        .match-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            min-width: 300px;
            transition: transform 0.3s ease;
        }

        .match-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.1);
        }

        .match-teams {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .team {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }

        .team-logo {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #fff;
            padding: 2px;
        }

        .team-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .team-name {
            font-weight: 500;
        }

        .match-score {
            background: #ff7831;
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .match-info {
            display: flex;
            justify-content: space-between;
            color: #999;
            font-size: 0.9em;
        }

        .match-date {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .match-stadium {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .winner {
            color: #00ff87;
        }

        .loser {
            color: #ff4444;
        }

        .draw {
            color: #ffd700;
        }

        @media (max-width: 768px) {
            .bracket-container {
                flex-direction: column;
                align-items: center;
            }

            .match-card {
                min-width: 250px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="competition-section">
        <div class="competition-container">
            <h1 class="section-title">Compétitions</h1>

            <div class="competition-tabs">
                <button class="competition-tab active">Champions League</button>
                <button class="competition-tab">Coupe Urbain</button>
                <button class="competition-tab">Super Coupe</button>
            </div>

            <div class="bracket-container">
                <!-- Huitièmes de finale -->
                <div class="bracket-round">
                    <h3 class="round-title">Huitièmes de finale</h3>
                    
                    <div class="match-card">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo">
                                    <img src="img/real madrid.jpg" alt="Real Madrid">
                                </div>
                                <span class="team-name winner">Real Madrid</span>
                            </div>
                            <div class="match-score">3 - 1</div>
                            <div class="team">
                                <span class="team-name loser">Bayern Munchen</span>
                                <div class="team-logo">
                                    <img src="img/bayern.jpg" alt="Bayern Munchen">
                                </div>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-date">
                                <i class="far fa-calendar"></i>
                                15 Mars 2024
                            </div>
                            <div class="match-stadium">
                                <i class="fas fa-map-marker-alt"></i>
                                Stade Urbain
                            </div>
                        </div>
                    </div>

                    <div class="match-card">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo">
                                    <img src="img/Inter.jpg" alt="Inter Milan">
                                </div>
                                <span class="team-name winner">Inter Milan</span>
                            </div>
                            <div class="match-score">2 - 0</div>
                            <div class="team">
                                <span class="team-name loser">Barcelona</span>
                                <div class="team-logo">
                                    <img src="img/barça.jpg" alt="Barcelona">
                                </div>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-date">
                                <i class="far fa-calendar"></i>
                                16 Mars 2024
                            </div>
                            <div class="match-stadium">
                                <i class="fas fa-map-marker-alt"></i>
                                Arena Warriors
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quarts de finale -->
                <div class="bracket-round">
                    <h3 class="round-title">Quarts de finale</h3>
                    
                    <div class="match-card">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo">
                                    <img src="img/real madrid.jpg" alt="Real Madrid">
                                </div>
                                <span class="team-name winner">Real Madrid</span>
                            </div>
                            <div class="match-score">4 - 2</div>
                            <div class="team">
                                <span class="team-name loser">Barcelona</span>
                                <div class="team-logo">
                                    <img src="img/barça.jpg" alt="Barcelona">
                                </div>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-date">
                                <i class="far fa-calendar"></i>
                                22 Mars 2024
                            </div>
                            <div class="match-stadium">
                                <i class="fas fa-map-marker-alt"></i>
                                Stade Urbain
                            </div>
                        </div>
                    </div>

                    <div class="match-card">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo">
                                    <img src="img/City.jpg" alt="Manchester City">
                                </div>
                                <span class="team-name draw">Manchester City</span>
                            </div>
                            <div class="match-score">1 - 1</div>
                            <div class="team">
                                <span class="team-name draw">Bayern Munchen</span>
                                <div class="team-logo">
                                    <img src="img/bayern.jpg" alt="Bayern Munchen">
                                </div>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-date">
                                <i class="far fa-calendar"></i>
                                23 Mars 2024
                            </div>
                            <div class="match-stadium">
                                <i class="fas fa-map-marker-alt"></i>
                                Arena Warriors
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Demi-finales -->
                <div class="bracket-round">
                    <h3 class="round-title">Demi-finales</h3>
                    
                    <div class="match-card">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo">
                                    <img src="img/real madrid.jpg" alt="Real Madrid">
                                </div>
                                <span class="team-name">Real Madrid</span>
                            </div>
                            <div class="match-score">vs</div>
                            <div class="team">
                                <span class="team-name">Inter Milan</span>
                                <div class="team-logo">
                                    <img src="img/Inter.jpg" alt="Inter Milan">
                                </div>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-date">
                                <i class="far fa-calendar"></i>
                                29 Mars 2024
                            </div>
                            <div class="match-stadium">
                                <i class="fas fa-map-marker-alt"></i>
                                Stade Urbain
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const tabs = document.querySelectorAll('.competition-tab');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                // Ici, vous pouvez ajouter la logique pour changer le contenu des compétitions
            });
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html> 
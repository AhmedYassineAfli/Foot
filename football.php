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
    <title>Nos Équipes - Urbain Football</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .teams-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }

        .teams-container {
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

        .teams-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .team-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .team-banner {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .team-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.8));
        }

        .team-logo {
            width: 120px;
            height: 120px;
            background: #fff;
            border-radius: 50%;
            position: absolute;
            bottom: -60px;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .team-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .team-info {
            padding: 70px 20px 20px;
            text-align: center;
            color: #fff;
        }

        .team-name {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #ff7831;
        }

        .team-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.2em;
            font-weight: bold;
            color: #ff7831;
        }

        .stat-label {
            font-size: 0.8em;
            color: #999;
        }

        .team-squad {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }

        .squad-title {
            color: #ff7831;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .squad-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .player {
            background: rgba(255,255,255,0.1);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .teams-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        .player-star {
            margin: 0 auto 10px auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .player-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
            margin-bottom: 5px;
            border: 3px solid #ff7831;
            background: #fff;
        }
        .player-caption {
            color: #fff;
            font-size: 1em;
            font-weight: 600;
            margin-bottom: 10px;
            background: rgba(0,0,0,0.5);
            padding: 2px 10px;
            border-radius: 8px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="teams-section">
        <div class="teams-container">
            <h1 class="section-title">Nos Équipes</h1>
            
            <div class="teams-grid">
                <!-- Équipe 1 -->
                <div class="team-card">
                    <div class="team-banner" style="background-image: url('img/team1-bg.jpg');">
                        <div class="team-logo">
                            <img src="img/real madrid.jpg" alt="Real Madrid">
                        </div>
                    </div>
                    <div class="team-info">
                        <h2 class="team-name">Real Madrid </h2>
                        <div class="player-star">
                            <img src="img/mbappe.jpg" alt="Mbappé" class="player-img">
                            <div class="player-caption">K. Mbappé</div>
                        </div>
                        <p>Champions de la saison 2025</p>
                        <div class="team-stats">
                            <div class="stat-item">
                                <div class="stat-value">15</div>
                                <div class="stat-label">Victoires</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">45</div>
                                <div class="stat-label">Points</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">3</div>
                                <div class="stat-label">Titres</div>
                            </div>
                        </div>
                        <div class="team-squad">
                            <h3 class="squad-title">Meilleurs Joueurs</h3>
                        
                        </div>
                    </div>
                </div>

                <!-- Équipe 2 -->
                <div class="team-card">
                    <div class="team-banner" style="background-image: url('img/team2-bg.jpg');">
                        <div class="team-logo">
                            <img src="img/barça.jpg" alt="Barça">
                        </div>
                    </div>
                    <div class="team-info">
                        <h2 class="team-name">Barcelona </h2>
                        <div class="player-star">
                            <img src="img/yamal.jpg" alt="Yamal" class="player-img">
                            <div class="player-caption">L. Yamal</div>
                        </div>
                        <p>Finalistes 2025</p>
                        <div class="team-stats">
                            <div class="stat-item">
                                <div class="stat-value">12</div>
                                <div class="stat-label">Victoires</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">38</div>
                                <div class="stat-label">Points</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">2</div>
                                <div class="stat-label">Titres</div>
                            </div>
                        </div>
                        <div class="team-squad">
                            <h3 class="squad-title">Meilleurs Joueurs</h3>
                        
                        </div>
                    </div>
                </div>

                <!-- Équipe 3 -->
                <div class="team-card">
                    <div class="team-banner" style="background-image: url('img/team3-bg.jpg');">
                        <div class="team-logo">
                            <img src="img/real madrid.jpg" alt="Real Madrid">
                        </div>
                    </div>
                    <div class="team-info">
                        <h2 class="team-name">Real Madrid </h2>
                        <div class="player-star">
                            <img src="img/valverde.jpg" alt="Valverde" class="player-img">
                            <div class="player-caption">F. Valverde</div>
                        </div>
                        <p>Demi-finalistes 2025</p>
                        <div class="team-stats">
                            <div class="stat-item">
                                <div class="stat-value">10</div>
                                <div class="stat-label">Victoires</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">32</div>
                                <div class="stat-label">Points</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">1</div>
                                <div class="stat-label">Titres</div>
                            </div>
                        </div>
                        <div class="team-squad">
                            <h3 class="squad-title">Meilleurs Joueurs</h3>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html> 
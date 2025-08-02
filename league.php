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
    <title>Classement - Urbain Football</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .league-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }

        .league-container {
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

        .league-tabs {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .league-tab {
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 30px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1em;
        }

        .league-tab:hover, .league-tab.active {
            background: #ff7831;
            transform: translateY(-2px);
        }

        .standings-table {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 40px;
        }

        .standings-table th {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }

        .standings-table td {
            padding: 15px;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .standings-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .team-info {
            display: flex;
            align-items: center;
            gap: 15px;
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

        .stats {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            min-width: 200px;
        }

        .stat-value {
            font-size: 2em;
            color: #ff7831;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #fff;
            font-size: 0.9em;
        }

        .champions-league {
            color: #00ff87;
        }

        .europa-league {
            color: #ffd700;
        }

        .relegation {
            color: #ff4444;
        }

        @media (max-width: 768px) {
            .standings-table {
                font-size: 0.9em;
            }

            .standings-table th, .standings-table td {
                padding: 10px;
            }

            .league-tab {
                padding: 10px 20px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="league-section">
        <div class="league-container">
            <h1 class="section-title">Classement</h1>

            <div class="league-tabs">
                <button class="league-tab active">Ligue 1</button>
                <button class="league-tab">Coupe</button>
                <button class="league-tab">Champions League</button>
            </div>

            <table class="standings-table">
                <thead>
                    <tr>
                        <th>Pos</th>
                        <th>Équipe</th>
                        <th>J</th>
                        <th>G</th>
                        <th>N</th>
                        <th>P</th>
                        <th>BP</th>
                        <th>BC</th>
                        <th>Diff</th>
                        <th>Pts</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <div class="team-info">
                                <div class="team-logo">
                                    <img src="img/team1-logo.png" alt="Urbain Eagles">
                                </div>
                                <span class="team-name">Urbain Eagles</span>
                            </div>
                        </td>
                        <td>15</td>
                        <td>12</td>
                        <td>2</td>
                        <td>1</td>
                        <td>35</td>
                        <td>12</td>
                        <td>+23</td>
                        <td class="champions-league">38</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <div class="team-info">
                                <div class="team-logo">
                                    <img src="img/team2-logo.png" alt="Urban Warriors">
                                </div>
                                <span class="team-name">Urban Warriors</span>
                            </div>
                        </td>
                        <td>15</td>
                        <td>10</td>
                        <td>3</td>
                        <td>2</td>
                        <td>28</td>
                        <td>15</td>
                        <td>+13</td>
                        <td class="champions-league">33</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <div class="team-info">
                                <div class="team-logo">
                                    <img src="img/team3-logo.png" alt="City Lions">
                                </div>
                                <span class="team-name">City Lions</span>
                            </div>
                        </td>
                        <td>15</td>
                        <td>9</td>
                        <td>4</td>
                        <td>2</td>
                        <td>25</td>
                        <td>18</td>
                        <td>+7</td>
                        <td class="europa-league">31</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>
                            <div class="team-info">
                                <div class="team-logo">
                                    <img src="img/team4-logo.png" alt="Metro United">
                                </div>
                                <span class="team-name">Metro United</span>
                            </div>
                        </td>
                        <td>15</td>
                        <td>8</td>
                        <td>3</td>
                        <td>4</td>
                        <td>22</td>
                        <td>20</td>
                        <td>+2</td>
                        <td>27</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>
                            <div class="team-info">
                                <div class="team-logo">
                                    <img src="img/team5-logo.png" alt="Suburban FC">
                                </div>
                                <span class="team-name">Suburban FC</span>
                            </div>
                        </td>
                        <td>15</td>
                        <td>7</td>
                        <td>4</td>
                        <td>4</td>
                        <td>20</td>
                        <td>19</td>
                        <td>+1</td>
                        <td>25</td>
                    </tr>
                </tbody>
            </table>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-value">35</div>
                    <div class="stat-label">Buts marqués</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">12</div>
                    <div class="stat-label">Buts encaissés</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">+23</div>
                    <div class="stat-label">Différence</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">38</div>
                    <div class="stat-label">Points</div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const tabs = document.querySelectorAll('.league-tab');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                // Ici, vous pouvez ajouter la logique pour changer le contenu du tableau
            });
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html> 
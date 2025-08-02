<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// require_once '../config.php';
require_once('../config/db.php');
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: connexion.php');
    exit();
}

// Récupérer les statistiques
try {
    // Nombre total de produits
    $stmt = $conn->query("SELECT COUNT(*) FROM product");
    $totalProducts = $stmt->fetchColumn();

    // Nombre total de commandes
    $stmt = $conn->query("SELECT COUNT(*) FROM commande");
    $totalOrders = $stmt->fetchColumn();

    // Nombre total de réservations
    $stmt = $conn->query("SELECT COUNT(*) FROM reservation");
    $totalReservations = $stmt->fetchColumn();

    // Nombre total de contacts
    $stmt = $conn->query("SELECT COUNT(*) FROM contact");
    $totalContacts = $stmt->fetchColumn();

} catch(PDOException $e) {
    echo "Erreur: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin - Urbain Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .welcome-section h1 {
            color: #333;
            margin: 0;
            font-size: 2em;
        }

        .welcome-section p {
            color: #666;
            margin: 10px 0 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2.5em;
            color: #ff7831;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            color: #333;
            margin: 0;
            font-size: 1.8em;
        }

        .stat-card p {
            color: #666;
            margin: 5px 0 0;
            font-size: 1.1em;
        }

        .quick-actions {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .quick-actions h2 {
            color: #333;
            margin: 0 0 20px;
            font-size: 1.5em;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            border: 1px solid #ddd;
        }

        .action-card:hover {
            background: #ff7831;
            color: white;
            transform: translateY(-3px);
        }

        .action-card i {
            font-size: 2em;
            margin-bottom: 10px;
            color: #ff7831;
        }

        .action-card:hover i {
            color: white;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Styles pour la section des avis */
        .avis-section {
            margin-top: 30px;
            padding: 30px 20px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        }

        .avis-container {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 25px;
        }

        .chat-avis-item {
            display: flex;
            flex-direction: column;
            gap: 0;
            background: transparent;
            border-radius: 0;
            box-shadow: none;
            padding: 0;
            position: relative;
        }

        .chat-row {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            margin-bottom: 2px;
        }

        .chat-row.user {
            flex-direction: row;
        }

        .chat-row.admin {
            flex-direction: row-reverse;
        }

        .chat-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 2px 8px rgba(255,120,49,0.10);
        }

        .admin-avatar {
            background: #222;
            font-size: 1.2em;
        }

        .chat-bubble {
            background: #f8f9fa;
            border-radius: 14px 14px 14px 0;
            padding: 10px 16px;
            max-width: 70%;
            min-width: 120px;
            box-shadow: 0 2px 8px rgba(255,120,49,0.05);
            color: #333;
            font-size: 1em;
            position: relative;
        }

        .admin-bubble {
            background: #fff3e6;
            border-radius: 18px 18px 4px 18px;
            color: #ff7831;
        }

        .chat-name {
            font-weight: 600;
            font-size: 1em;
            margin-bottom: 2px;
        }

        .admin-name {
            color: #ff7831;
        }

        .chat-stars {
            color: #ffd700;
            font-size: 0.95em;
            margin-bottom: 2px;
        }

        .chat-message {
            margin-bottom: 2px;
            word-break: break-word;
        }

        .chat-date {
            font-size: 0.85em;
            color: #888;
            text-align: right;
            margin-top: 4px;
        }

        .chat-terrain {
            font-size: 0.9em;
            color: #888;
            margin-top: 2px;
        }

        .admin-response {
            margin: 8px 0 0 44px;
            border-top: none;
            padding-top: 0;
        }

        .response-form textarea {
            width: 100%;
            padding: 8px;
            border: 1.5px solid #ff7831;
            border-radius: 8px;
            margin-bottom: 8px;
            resize: vertical;
            font-size: 1em;
            background: #fff;
            transition: border 0.2s;
        }

        .response-form textarea:focus {
            border: 1.5px solid #ff9f4d;
            outline: none;
        }

        .btn-repondre {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
            transition: background 0.2s;
        }

        .btn-repondre:hover {
            background: linear-gradient(135deg, #ff9f4d, #ff7831);
        }

        .emoji-picker {
            display: flex;
            gap: 8px;
            margin-bottom: 4px;
        }

        .emoji-btn {
            cursor: pointer;
            font-size: 1.2em;
            transition: transform 0.2s;
        }

        .emoji-btn:hover {
            transform: scale(1.2);
        }

        @media (max-width: 600px) {
            .chat-bubble, .admin-bubble {
                max-width: 90vw;
                font-size: 0.98em;
                padding: 8px 10px;
            }
            .chat-avatar {
                width: 30px;
                height: 30px;
                font-size: 0.95em;
            }
        }
    </style>
</head>
<body>
    <?php include 'nav_admin.php'; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Réponse enregistrée avec succès !</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">Erreur lors de l'enregistrement de la réponse.</div>
    <?php endif; ?>

    <div class="dashboard-container">
        <div class="welcome-section">
           <center> <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['firstname_ad']); ?> !</h1>
            <h1>Voici un aperçu de votre tableau de bord administrateur.</h1></center>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-box"></i>
                <h3><?php echo $totalProducts; ?></h3>
                <p>Produits</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <h3><?php echo $totalOrders; ?></h3>
                <p>Commandes</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $totalReservations; ?></h3>
                <p>Réservations</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-envelope"></i>
                <h3><?php echo $totalContacts; ?></h3>
                <p>Messages</p>
            </div>
        </div>

        <div class="quick-actions">
            <h2>Actions Rapides</h2>
            <div class="actions-grid">
                <a href="admin.php" class="action-card">
                    <i class="fas fa-plus-circle"></i>
                    <h3>Ajouter un Produit</h3>
                </a>
                <a href="commande.php" class="action-card">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>Gérer les Commandes</h3>
                </a>
                <a href="reservations.php" class="action-card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>Gérer les Réservations</h3>
                </a>
                <a href="contact.php" class="action-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Messages</h3>
                </a>
            </div>
        </div>

        <!-- Section des avis clients -->
    <div class="avis-section">
            <h2>Avis des clients</h2>
        <div class="avis-container">
            <?php
            $avis_query = "SELECT a.*, c.firstname, c.lastname, t.Libelle_Terrain 
                           FROM avis_terrain a 
                           JOIN client c ON a.id_client = c.id 
                           JOIN terrain t ON a.id_terrain = t.id_terrain 
                           ORDER BY a.date_avis DESC";
                $avis_stmt = $conn->prepare($avis_query);
            $avis_stmt->execute();
            $avis = $avis_stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($avis as $avis_item):
            ?>
            <div class="chat-avis-item">
                <div class="chat-row user">
                    <div class="chat-avatar">
                        <?php
                        $initials = strtoupper(substr($avis_item['firstname'],0,1) . substr($avis_item['lastname'],0,1));
                        echo htmlspecialchars($initials);
                        ?>
                    </div>
                    <div class="chat-bubble">
                        <div class="chat-name"><?php echo htmlspecialchars($avis_item['firstname'] . ' ' . $avis_item['lastname']); ?></div>
                        <div class="chat-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $avis_item['note'] ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="chat-message"><?php echo nl2br(htmlspecialchars($avis_item['commentaire'])); ?></div>
                        <div class="chat-date"><?php echo date('d/m/Y H:i', strtotime($avis_item['date_avis'])); ?></div>
                        <div class="chat-terrain">Terrain : <span><?php echo htmlspecialchars($avis_item['Libelle_Terrain']); ?></span></div>
                    </div>
                </div>
                <?php if (!empty($avis_item['reponse_admin'])): ?>
                <div class="chat-row admin">
                    <div class="chat-avatar admin-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="chat-bubble admin-bubble">
                        <div class="chat-name admin-name">Admin</div>
                        <div class="chat-message"><?php echo nl2br(htmlspecialchars($avis_item['reponse_admin'])); ?></div>
                        <div class="chat-date"><?php echo date('d/m/Y H:i', strtotime($avis_item['date_reponse'])); ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="admin-response">
                        <form class="response-form" data-avis-id="<?php echo $avis_item['id_avis']; ?>" style="display: flex; gap: 8px; align-items: flex-end;">
                            <input type="text" name="reponse" placeholder="Votre réponse..." class="input-reponse" style="flex:1; padding:10px; border-radius:8px; border:1.5px solid #ff7831; font-size:1em;">
                            <div class="emoji-picker" style="display:flex; gap:4px;">
                            <span class="emoji-btn" data-emoji="👍">👍</span>
                            <span class="emoji-btn" data-emoji="❤️">❤️</span>
                            <span class="emoji-btn" data-emoji="😊">😊</span>
                            <span class="emoji-btn" data-emoji="🙏">🙏</span>
                        </div>
                            <button type="submit" class="btn-repondre" style="padding:10px 18px;">Envoyer</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
        let menu = document.querySelector('#menu-btn');
        let navbar = document.querySelector('.header .navbar');

        menu.onclick = () => {
            menu.classList.toggle('fa-times');
            navbar.classList.toggle('active');
        };

        window.onscroll = () => {
            menu.classList.remove('fa-times');
            navbar.classList.remove('active');
        };

        // Scripts pour la gestion des avis
document.querySelectorAll('.response-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const avisId = this.getAttribute('data-avis-id');
                const input = this.querySelector('input[name=\"reponse\"]');
                const formData = new FormData();
        formData.append('avis_id', avisId);
                formData.append('reponse', input.value);

                fetch('submit_admin_response.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur AJAX avis:', error);
            alert('Une erreur est survenue');
        });
    });
});

document.querySelectorAll('.emoji-btn').forEach(btn => {
    btn.addEventListener('click', function() {
                const input = this.closest('.response-form').querySelector('input[name=\"reponse\"]');
                if (input) {
                    input.value += this.getAttribute('data-emoji');
        }
    });
});
</script> 
</body>
</html> 
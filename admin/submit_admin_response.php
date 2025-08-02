<?php
session_start();
require_once('../config/db.php');

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_POST['avis_id']) || !isset($_POST['reponse'])) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit;
}

$avis_id = intval($_POST['avis_id']);
$reponse = trim($_POST['reponse']);
$date_reponse = date('Y-m-d H:i:s');

if (empty($reponse)) {
    echo json_encode(['success' => false, 'message' => 'Réponse vide']);
    exit;
}

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE avis_terrain SET reponse_admin = :reponse, date_reponse = :date_reponse WHERE id_avis = :avis_id");
    $stmt->execute([
        ':reponse' => $reponse,
        ':date_reponse' => $date_reponse,
        ':avis_id' => $avis_id
    ]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune modification']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur SQL']);
}
    exit;
?>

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
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .avis-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        .avis-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .avis-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .avis-card:hover {
            transform: translateY(-5px);
        }

        .avis-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .client-info {
            display: flex;
            flex-direction: column;
        }

        .client-name {
            font-weight: 600;
            color: #333;
        }

        .terrain-name {
            font-size: 0.9em;
            color: #666;
        }

        .note {
            color: #ffd700;
        }

        .avis-content {
            margin-bottom: 15px;
        }

        .commentaire {
            color: #444;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .date {
            font-size: 0.8em;
            color: #888;
        }

        .admin-response {
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .emoji-picker {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .emoji-btn {
            cursor: pointer;
            font-size: 1.2em;
            transition: transform 0.2s;
        }

        .emoji-btn:hover {
            transform: scale(1.2);
        }

        .response-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            resize: vertical;
        }

        .btn-repondre {
            background: #ff7831;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-repondre:hover {
            background: #e66a2a;
        }

        .reponse-admin {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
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
                <div class="avis-card">
                    <div class="avis-header">
                        <div class="client-info">
                            <span class="client-name"><?php echo htmlspecialchars($avis_item['firstname'] . ' ' . $avis_item['lastname']); ?></span>
                            <span class="terrain-name"><?php echo htmlspecialchars($avis_item['Libelle_Terrain']); ?></span>
                        </div>
                        <div class="note">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $avis_item['note'] ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="avis-content">
                        <p class="commentaire"><?php echo nl2br(htmlspecialchars($avis_item['commentaire'])); ?></p>
                        <span class="date"><?php echo date('d/m/Y H:i', strtotime($avis_item['date_avis'])); ?></span>
                    </div>
                    <div class="admin-response">
                        <?php if (!empty($avis_item['reponse_admin'])): ?>
                            <div class="reponse-admin">
                                <strong>Votre réponse :</strong>
                                <p><?php echo nl2br(htmlspecialchars($avis_item['reponse_admin'])); ?></p>
                                <?php if (!empty($avis_item['date_reponse'])): ?>
                                    <span class="date"><?php echo date('d/m/Y H:i', strtotime($avis_item['date_reponse'])); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <form method="post" action="submit_admin_response.php" style="margin-top:10px;">
                                <div class="emoji-picker">
                                    <span class="emoji-btn" data-emoji="👍">👍</span>
                                    <span class="emoji-btn" data-emoji="❤️">❤️</span>
                                    <span class="emoji-btn" data-emoji="😊">😊</span>
                                    <span class="emoji-btn" data-emoji="🙏">🙏</span>
                                </div>
                                <textarea name="reponse" placeholder="Votre réponse..." rows="2"></textarea>
                                <input type="hidden" name="avis_id" value="<?php echo $avis_item['id_avis']; ?>">
                                <button type="submit" class="btn-repondre">Répondre</button>
                            </form>
                        <?php endif; ?>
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
                const formData = new FormData(this);
                formData.append('avis_id', avisId);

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
                const emoji = this.getAttribute('data-emoji');
                const textarea = this.closest('.response-form').querySelector('textarea');
                textarea.value += emoji;
            });
        });
    </script>
</body>
</html> 
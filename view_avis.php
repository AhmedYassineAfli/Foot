<?php
require_once('config/db.php');

if (isset($_GET['terrain_id'])) {
    $terrain_id = $_GET['terrain_id'];
    
    // Récupérer le nom du terrain
    $terrain_query = "SELECT Libelle_Terrain FROM terrain WHERE id_terrain = ?";
    $terrain_stmt = $conn->prepare($terrain_query);
    $terrain_stmt->execute([$terrain_id]);
    $terrain = $terrain_stmt->fetch(PDO::FETCH_ASSOC);

    // Récupérer tous les avis pour ce terrain
    $avis_query = "SELECT a.*, c.firstname, c.lastname 
                   FROM avis_terrain a 
                   JOIN client c ON a.id_client = c.id 
                   WHERE a.id_terrain = ? 
                   ORDER BY a.date_avis DESC";
    $avis_stmt = $conn->prepare($avis_query);
    $avis_stmt->execute([$terrain_id]);
    $avis = $avis_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($terrain['Libelle_Terrain']); ?> - Avis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .modal-avis {
            background: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .modal-title {
            font-size: 1.2em;
            font-weight: 600;
            color: #333;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: #666;
        }

        .avis-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .avis-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }

        .avis-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .avis-date {
            font-size: 0.9em;
            color: #666;
        }

        .rating {
            color: #ffd700;
        }

        .avis-content {
            color: #444;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .admin-response {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            border-left: 3px solid #ff7831;
        }

        .response-header {
            color: #ff7831;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .response-date {
            font-size: 0.8em;
            color: #666;
        }

        .response-content {
            color: #555;
        }

        .heart-icon {
            color: #ff4d4d;
        }
    </style>
</head>
<body>
    <div class="modal-avis">
        <div class="modal-header">
            <h2 class="modal-title"><?php echo htmlspecialchars($terrain['Libelle_Terrain']); ?> - Avis</h2>
            <button class="close-btn" onclick="window.close()">&times;</button>
        </div>

        <div class="avis-list">
            <?php foreach ($avis as $item): ?>
            <div class="avis-item">
                <div class="avis-header">
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($item['firstname'] . ' ' . $item['lastname']); ?></span>
                        <span class="avis-date"><?php echo date('d/m/Y H:i', strtotime($item['date_avis'])); ?></span>
                    </div>
                    <div class="rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $item['note'] ? 'active' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="avis-content">
                    <?php echo nl2br(htmlspecialchars($item['commentaire'])); ?>
                </div>

                <?php if (!empty($item['reponse_admin'])): ?>
                <div class="admin-response">
                    <div class="response-header">
                        <span>Réponse De L'administrateur :</span>
                        <span class="heart-icon">❤️</span>
                    </div>
                    <div class="response-content">
                        <?php echo nl2br(htmlspecialchars($item['reponse_admin'])); ?>
                    </div>
                    <div class="response-date">
                        <?php echo date('d/m/Y H:i', strtotime($item['date_reponse'])); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Ajouter une classe active aux étoiles
        document.querySelectorAll('.rating i').forEach(star => {
            if (star.classList.contains('active')) {
                star.style.color = '#ffd700';
            } else {
                star.style.color = '#ddd';
            }
        });
    </script>
</body>
</html> 
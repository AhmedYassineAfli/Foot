<?php
session_start();
require_once('../connexion.php');

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Traitement de l'ajout d'une période non disponible
if (isset($_POST['add_unavailable'])) {
    try {
        $date = $_POST['date'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];
        $raison = $_POST['raison'];

        $query = "INSERT INTO heures_non_disponibles (date, heure_debut, heure_fin, raison) 
                 VALUES (:date, :heure_debut, :heure_fin, :raison)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':date' => $date,
            ':heure_debut' => $heure_debut,
            ':heure_fin' => $heure_fin,
            ':raison' => $raison
        ]);

        $success_message = "Période non disponible ajoutée avec succès.";
    } catch (PDOException $e) {
        $error_message = "Erreur lors de l'ajout de la période non disponible.";
        error_log($e->getMessage());
    }
}

// Récupérer toutes les périodes non disponibles
try {
    $query = "SELECT * FROM heures_non_disponibles ORDER BY date DESC, heure_debut ASC";
    $stmt = $pdo->query($query);
    $unavailable_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Erreur lors de la récupération des périodes non disponibles.";
    error_log($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des heures non disponibles</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 20px;
            background: #ff7831;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background: #e65c1f;
        }

        .unavailable-list {
            margin-top: 30px;
        }

        .unavailable-list table {
            width: 100%;
            border-collapse: collapse;
        }

        .unavailable-list th, .unavailable-list td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .unavailable-list th {
            background: #f5f5f5;
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>Gestion des heures non disponibles</h1>

        <?php if (isset($success_message)): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="date">Date :</label>
                <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="heure_debut">Heure de début :</label>
                <input type="time" id="heure_debut" name="heure_debut" required>
            </div>

            <div class="form-group">
                <label for="heure_fin">Heure de fin :</label>
                <input type="time" id="heure_fin" name="heure_fin" required>
            </div>

            <div class="form-group">
                <label for="raison">Raison :</label>
                <textarea id="raison" name="raison" rows="3" required></textarea>
            </div>

            <button type="submit" name="add_unavailable" class="btn">Ajouter une période non disponible</button>
        </form>

        <div class="unavailable-list">
            <h2>Périodes non disponibles</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Raison</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($unavailable_periods as $period): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($period['date'])); ?></td>
                        <td><?php echo $period['heure_debut']; ?></td>
                        <td><?php echo $period['heure_fin']; ?></td>
                        <td><?php echo htmlspecialchars($period['raison']); ?></td>
                        <td>
                            <a href="delete_unavailable.php?id=<?php echo $period['id']; ?>" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette période ?')"
                               class="btn">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Validation des heures
        document.querySelector('form').addEventListener('submit', function(e) {
            const heureDebut = document.getElementById('heure_debut').value;
            const heureFin = document.getElementById('heure_fin').value;

            if (heureDebut >= heureFin) {
                e.preventDefault();
                alert('L\'heure de fin doit être postérieure à l\'heure de début');
            }
        });
    </script>
</body>
</html> 
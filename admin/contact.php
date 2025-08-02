<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: connexion.php');
    exit();
}

// Traitement de la suppression
if (isset($_POST['delete_message'])) {
    $message_id = $_POST['message_id'];
    try {
        $stmt = $conn->prepare("DELETE FROM contact WHERE id_contact = ?");
        $stmt->execute([$message_id]);
        $_SESSION['success'] = "Le message a été supprimé avec succès.";
        header('Location: contact.php');
        exit();
    } catch(PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// Récupération des messages
try {
    $stmt = $conn->query("SELECT * FROM contact ORDER BY date_envoi DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la récupération des messages: " . $e->getMessage();
    $messages = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Messages - Urbain_foot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }
        .main-center-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .container {
            width: 100%;
            max-width: 900px;
            min-width: 320px;
            background: rgba(255,255,255,0.85);
            padding: 40px 24px 30px 24px;
            border-radius: 32px;
            box-shadow: 0 12px 40px 0 rgba(31,38,135,0.18), 0 1.5px 8px 0 rgba(0,0,0,0.10);
            margin: 40px 10px;
            border: 1.5px solid rgba(255,255,255,0.45);
            backdrop-filter: blur(7px);
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .container:hover {
            box-shadow: 0 20px 60px 0 rgba(31,38,135,0.22), 0 3px 16px 0 rgba(0,0,0,0.13);
            transform: translateY(-4px) scale(1.01);
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .message-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .message-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .message-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .message-date {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .message-sender {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .message-email {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .message-content {
            color: #444;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .message-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px 10px;
                margin: 20px 10px;
            }

            .message-grid {
                grid-template-columns: 1fr;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'nav_admin.php'; ?>
    
    <div class="main-center-wrapper">
        <div class="container">
            <h1>Messages de Contact</h1>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (empty($messages)): ?>
                <p class="empty-message">Aucun message reçu.</p>
            <?php else: ?>
                <div class="message-grid">
                    <?php foreach ($messages as $message): ?>
                        <div class="message-card">
                            <div class="message-header">
                                <div class="message-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo date('d/m/Y H:i', strtotime($message['date_envoi'])); ?>
                                </div>
                                <div class="message-sender">
                                    <i class="far fa-user"></i>
                                    <?php echo htmlspecialchars($message['nom']); ?>
                                </div>
                                <div class="message-email">
                                    <i class="far fa-envelope"></i>
                                    <?php echo htmlspecialchars($message['email']); ?>
                                </div>
                            </div>
                            <div class="message-content">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                            <div class="message-actions">
                                <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id_contact']; ?>">
                                    <button type="submit" name="delete_message" class="btn btn-delete">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

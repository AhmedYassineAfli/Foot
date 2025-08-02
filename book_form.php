<?php
// Activer la temporisation de sortie pour éviter les erreurs de redirection
ob_start();

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['firstname'])) {
    header('Location: register.php');
    exit();
}

// Inclure la connexion à la base de données
require_once('config/db.php');

try {
    $conn = getDBConnection();

    $query = "SELECT email, telephone FROM client WHERE id = :client_id";
    $statement = $conn->prepare($query);
    $statement->bindParam(':client_id', $_SESSION['id']);
    $statement->execute();
    $client = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        $_SESSION['error'] = "Impossible de récupérer les informations du client.";
        header('Location: book_form.php');
        exit();
    }

    $email = $client['email'];
    $phone = $client['telephone'];

    if (isset($_POST['send'])) {
        $date_r = $_POST['date'] ?? '';
        $time_r = $_POST['time'] ?? '';
        $id_terrain = $_POST['type'] ?? '';
        $etat = $_POST['etat_reservation'] ?? 'en attente';

        error_log("Données reçues : date=$date_r, time=$time_r, id_terrain=$id_terrain, etat=$etat");

        if (empty($date_r) || empty($time_r) || empty($id_terrain)) {
            $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
            header('Location: book_form.php');
            exit();
        }

        $currentDate = date('Y-m-d');
        $currentTime = date('H:i');
        $reservationTime = date('H:i', strtotime($time_r));

        if ($date_r < $currentDate) {
            $_SESSION['error'] = "Vous ne pouvez pas réserver une date antérieure à aujourd'hui.";
            header('Location: book_form.php');
            exit();
        }

        if ($date_r == $currentDate) {
            $oneHourLater = date('H:i', strtotime($currentTime . ' +1 hour'));
            if ($reservationTime < $oneHourLater) {
                $_SESSION['error'] = "Vous devez réserver au moins 1 heure à l'avance.";
                header('Location: book_form.php');
                exit();
            }
        }

        $checkQuery = "SELECT COUNT(*) FROM reservation 
                       WHERE id_terrain = :id_terrain 
                       AND date_r = :date_r 
                       AND time_r = :time_r 
                       AND etat_reservation != 'annule'";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':id_terrain', $id_terrain);
        $checkStmt->bindParam(':date_r', $date_r);
        $checkStmt->bindParam(':time_r', $time_r);
        $checkStmt->execute();
        $count = $checkStmt->fetchColumn();

        if ($count > 0) {
            $_SESSION['error'] = "Ce terrain est déjà réservé à cette date et heure.";
            header('Location: book_form.php');
            exit();
        }

        $terrainQuery = "SELECT disponibilite, Libelle_Terrain, prix FROM terrain WHERE id_terrain = :id_terrain";
        $terrainStmt = $conn->prepare($terrainQuery);
        $terrainStmt->bindParam(':id_terrain', $id_terrain);
        $terrainStmt->execute();
        $terrain = $terrainStmt->fetch(PDO::FETCH_ASSOC);

        if (!$terrain || $terrain['disponibilite'] !== 'disponible') {
            $_SESSION['error'] = "Ce terrain n'est pas disponible pour le moment.";
            header('Location: book_form.php');
            exit();
        }

        $_SESSION['reservation'] = [
            'id_terrain' => $id_terrain,
            'terrain_nom' => $terrain['Libelle_Terrain'],
            'terrain_prix' => $terrain['prix'],
            'nom' => $_SESSION['firstname'] . ' ' . $_SESSION['lastname'],
            'email' => $email,
            'phone' => $phone,
            'date_r' => $date_r,
            'time_r' => $time_r,
            'etat_reservation' => $etat
        ];

        error_log("Réservation ajoutée à la session : " . print_r($_SESSION['reservation'], true));

        $_SESSION['success'] = "Réservation ajoutée au panier ! Vous pouvez maintenant sélectionner des équipements.";

        header('Location: products.php');
        exit();
    }

    $id_terrain = isset($_GET['id_terrain']) ? intval($_GET['id_terrain']) : null;

    $avis_list = [];
    if ($id_terrain) {
        $avis_stmt = $conn->prepare("SELECT a.*, c.firstname, c.lastname FROM avis_terrain a JOIN client c ON a.id_client = c.id WHERE a.id_terrain = :id_terrain ORDER BY a.date_avis DESC");
        $avis_stmt->bindParam(':id_terrain', $id_terrain, PDO::PARAM_INT);
        $avis_stmt->execute();
        $avis_list = $avis_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    error_log("Erreur PDO : " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue : " . $e->getMessage();
    header('Location: book_form.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: url('img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .heading {
            text-align: center;
            padding: 50px 0;
            background: rgba(0, 0, 0, 0.7);
            margin-bottom: 0;
        }

        .heading h1 {
            color: white;
            font-size: 3em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .booking {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .book-form {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }

        .book-form .flex {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .book-form .inputBox {
            margin-bottom: 20px;
        }

        .book-form .inputBox span {
            display: block;
            margin-bottom: 10px;
            font-size: 1.2em;
            color: #333;
            font-weight: 600;
        }

        .book-form .inputBox input,
        .book-form .inputBox select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #fff;
        }

        .book-form .inputBox input:focus,
        .book-form .inputBox select:focus {
            border-color: #ff7831;
            outline: none;
            box-shadow: 0 0 5px rgba(255, 120, 49, 0.3);
        }

        .book-form .inputBox select option {
            padding: 10px;
        }

        .book-form .btn {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .book-form .btn:hover {
            background: linear-gradient(135deg, #ff9f4d, #ff7831);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 120, 49, 0.4);
        }

        .terrains-disponibles {
            padding: 40px 20px;
            background: rgba(255, 255, 255, 0.9);
        }

        .terrains-disponibles h2 {
            text-align: center;
            color: #333;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .terrains-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .terrain-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .terrain-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .terrain-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .terrain-info {
            padding: 20px;
        }

        .terrain-info h3 {
            margin: 0 0 10px;
            color: #333;
            font-size: 1.5em;
        }

        .terrain-info .description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .terrain-info .price {
            color: #ff7831;
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .stars {
            color: #ffd700;
        }

        .stars i {
            font-size: 18px;
            cursor: pointer;
        }

        .stars i.active {
            color: #ffd700;
        }

        .stars i:not(.active) {
            color: #ddd;
        }

        .note {
            font-weight: bold;
            color: #333;
        }

        .avis-count {
            color: #666;
            font-size: 14px;
        }

        .btn-avis {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(255, 120, 49, 0.3);
        }

        .btn-avis:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 120, 49, 0.4);
            background: linear-gradient(135deg, #ff9f4d, #ff7831);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            margin: 15% auto;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 24px;
            cursor: pointer;
        }

        .rating-input {
            margin-bottom: 20px;
        }

        .stars-input {
            display: inline-block;
            margin-left: 10px;
        }

        .stars-input i {
            font-size: 24px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s;
        }

        .stars-input i.active {
            color: #ffd700;
        }

        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
        }

        .btn-submit {
            background: #ff7831;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
        }

        .btn-submit:hover {
            background: #e66a2a;
        }

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .alert-error {
            background: #fff5f5;
            border-left: 4px solid #ff4444;
        }

        .alert-success {
            background: #f0fff4;
            border-left: 4px solid #48bb78;
        }

        .alert-icon {
            font-size: 24px;
        }

        .alert-error .alert-icon {
            color: #ff4444;
        }

        .alert-success .alert-icon {
            color: #48bb78;
        }

        .alert-close {
            background: none;
            border: none;
            color: #718096;
            cursor: pointer;
            padding: 5px;
        }

        .custom-time-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }

        .custom-time-item {
            padding: 10px 18px;
            border-radius: 6px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            cursor: pointer;
            font-size: 1.1em;
            transition: all 0.2s;
            user-select: none;
            position: relative;
        }

        .custom-time-item.selected {
            background: linear-gradient(135deg, #ff7831, #ff9f4d);
            color: #fff;
            border: 1.5px solid #ff7831;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(255,120,49,0.15);
        }

        .custom-time-item.unavailable {
            color: #aaa;
            background: #f9eaea;
            border: 1px solid #e57373;
            cursor: not-allowed;
            text-decoration: line-through;
            opacity: 0.7;
        }

        .custom-time-item.unavailable::after {
            content: '';
            position: absolute;
            left: 10%;
            right: 10%;
            top: 50%;
            height: 2px;
            background: #e57373;
            transform: rotate(-5deg);
        }

        #modern-chatbot .user-message {
            background: #ff7831;
            color: #fff;
            border-radius: 10px;
            margin-left: 20%;
            margin-bottom: 10px;
            padding: 10px;
            max-width: 80%;
            text-align: right;
        }
        #modern-chatbot .bot-message {
            background: #f8f9fa;
            color: #333;
            border-radius: 10px;
            margin-right: 20%;
            margin-bottom: 10px;
            padding: 10px;
            max-width: 80%;
            text-align: left;
        }
        #modern-chatbot .form-control:focus {
            box-shadow: none;
        }
        @media (max-width: 600px) {
            #modern-chatbot .chatbot-bubble {
                width: 98vw !important;
                min-width: 0 !important;
            }
        }

        .avis-section {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            padding: 40px 20px;
            margin: 40px auto;
            max-width: 800px;
        }
        .avis-section h2 {
            text-align: center;
            color: #ff7831;
            margin-bottom: 30px;
            font-size: 2.2em;
        }
        .avis-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        .avis-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(255,120,49,0.08);
            padding: 20px 25px;
            position: relative;
            border-left: 5px solid #ff7831;
        }
        .avis-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        .avis-nom {
            font-weight: bold;
            color: #333;
            font-size: 1.1em;
        }
        .avis-note .fa-star {
            color: #ddd;
        }
        .avis-note .fa-star.active {
            color: #ff7831;
        }
        .avis-date {
            color: #888;
            font-size: 0.95em;
            margin-left: auto;
        }
        .avis-commentaire {
            color: #222;
            font-size: 1.1em;
            margin-bottom: 10px;
        }
        .avis-reponse {
            background: #f8f9fa;
            border-left: 3px solid #ff7831;
            border-radius: 8px;
            padding: 10px 15px;
            margin-top: 8px;
            color: #444;
        }
        .avis-reponse-texte {
            color: #444;
            font-size: 1.1em;
        }
        .btn-voir-avis {
            background: #fff;
            color: #ff7831;
            border: 2px solid #ff7831;
            border-radius: 20px;
            padding: 8px 18px;
            margin-left: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .btn-voir-avis:hover {
            background: #ff7831;
            color: #fff;
        }

        .avis-modal {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0; top: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .avis-modal-content {
            background: #fff;
            border-radius: 18px;
            max-width: 500px;
            width: 95vw;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            padding: 30px 20px 20px 20px;
            position: relative;
            animation: popupIn 0.3s;
        }
        @keyframes popupIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .avis-modal-close {
            position: absolute;
            top: 12px; right: 18px;
            font-size: 2em;
            color: #ff7831;
            cursor: pointer;
            font-weight: bold;
        }
        .avis-modal-content h3 {
            text-align: center;
            color: #ff7831;
            margin-bottom: 18px;
        }
        .avis-modal .avis-card {
            background: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(255,120,49,0.08);
            padding: 15px 18px;
            margin-bottom: 18px;
            border-left: 4px solid #ff7831;
        }
        .avis-modal .avis-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }
        .avis-modal .avis-nom {
            font-weight: bold;
            color: #333;
            font-size: 1.05em;
        }
        .avis-modal .avis-note .fa-star {
            color: #ddd;
        }
        .avis-modal .avis-note .fa-star.active {
            color: #ff7831;
        }
        .avis-modal .avis-date {
            color: #888;
            font-size: 0.95em;
            margin-left: auto;
        }
        .avis-modal .avis-commentaire {
            color: #222;
            font-size: 1.08em;
            margin-bottom: 7px;
        }
        .avis-modal .avis-reponse {
            background: #fff3e6;
            border-left: 3px solid #ff7831;
            border-radius: 8px;
            padding: 8px 12px;
            margin-top: 6px;
            color: #444;
        }
        .avis-modal .avis-reponse strong {
            color: #ff7831;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="heading">
        <h1>Réserver maintenant</h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="alert-content">
                <h3>Erreur</h3>
                <p><?php echo htmlspecialchars($_SESSION['error']); ?></p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <div class="alert-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="alert-content">
                <h3>Succès</h3>
                <p><?php echo htmlspecialchars($_SESSION['success']); ?></p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <section class="terrains-disponibles">
        <h2>Terrains disponibles</h2>
        <div class="terrains-container">
            <?php
            $terrains_query = "SELECT * FROM terrain WHERE disponibilite = 'disponible'";
            $terrains_stmt = $conn->prepare($terrains_query);
            $terrains_stmt->execute();
            $terrains = $terrains_stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($terrains as $terrain):
            ?>
            <div class="terrain-card" data-id="<?php echo $terrain['id_terrain']; ?>" onclick="selectTerrain(this)">
                <img src="images/terrains/<?php echo htmlspecialchars($terrain['photo']); ?>" alt="<?php echo htmlspecialchars($terrain['Libelle_Terrain']); ?>">
                <div class="terrain-info">
                    <h3><?php echo htmlspecialchars($terrain['Libelle_Terrain']); ?></h3>
                    <p class="description"><?php echo htmlspecialchars($terrain['description']); ?></p>
                    <p class="price"><?php echo htmlspecialchars($terrain['prix']); ?> DT/Match</p>
                    <div class="terrain-features">
                        <div class="rating">
                            <span class="stars">
                                <?php
                                $note = $terrain['note'] ?? 0;
                                for ($i = 1; $i <= 5; $i++) {
                                    echo '<i class="fas fa-star ' . ($i <= $note ? 'active' : '') . '"></i>';
                                }
                                ?>
                            </span>
                            <span class="note"><?php echo number_format($note, 1); ?></span>
                            <span class="avis-count">(<?php echo $terrain['nombre_avis'] ?? 0; ?>)</span>
                        </div>
                        <br/>
                        <button class="btn-avis" onclick="event.stopPropagation(); showAvisForm(<?php echo $terrain['id_terrain']; ?>)">Donner votre avis</button>
                        <button class="btn-voir-avis" type="button" onclick="event.stopPropagation(); openAvisModal(<?php echo $terrain['id_terrain']; ?>, '<?php echo htmlspecialchars(addslashes($terrain['Libelle_Terrain'])); ?>')">Voir les avis</button>
                    </div>
                </div>
                <div class="avis-section" id="avis-section-<?php echo $terrain['id_terrain']; ?>" style="display:none;">
                    <h4>Avis pour ce terrain</h4>
                    <div class="avis-list">
                        <?php foreach ($avis_list as $avis): ?>
                            <div class="avis-card">
                                <div class="avis-header">
                                    <span class="avis-nom"><?php echo htmlspecialchars($avis['firstname'] . ' ' . $avis['lastname']); ?></span>
                                    <span class="avis-note">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $avis['note'] ? ' active' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </span>
                                    <span class="avis-date"><?php echo date('d/m/Y H:i', strtotime($avis['date_avis'])); ?></span>
                                </div>
                                <div class="avis-commentaire"><?php echo nl2br(htmlspecialchars($avis['commentaire'] ?? '')); ?></div>
                                <?php if (!empty($avis['reponse_admin'])): ?>
                                    <div class="avis-reponse">
                                        <strong>Réponse de l'admin :</strong>
                                        <div class="avis-reponse-texte"><?php echo nl2br(htmlspecialchars($avis['reponse_admin'] ?? '')); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($avis_list)): ?>
                            <div class="avis-card">Aucun avis pour ce terrain.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="booking">
        <form action="" method="post" class="book-form">
            <div class="flex">
                <div class="inputBox">
                    <span>Date :</span>
                    <input type="date" name="date" id="datePicker" required>
                </div>

                <div class="inputBox">
                    <span>Heure :</span>
                    <div id="custom-time-list" class="custom-time-list"></div>
                    <input type="hidden" name="time" id="selectedTime" required>
                    <div id="time-error" style="color: #e57373; font-size: 0.95em; display: none;">
                        Veuillez sélectionner une heure disponible.
                    </div>
                </div>

                <div class="inputBox">
                    <span>Terrain :</span>
                    <select name="type" required>
                        <option value="">Sélectionner un terrain</option>
                        <?php
                        $query = "SELECT id_terrain, Libelle_Terrain FROM terrain WHERE disponibilite = 'disponible'";
                        $result = $conn->query($query);
                        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            echo '<option value="' . $row['id_terrain'] . '">' . $row['Libelle_Terrain'] . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <input type="hidden" name="etat_reservation" value="en attente">
            </div>
            <input type="submit" value="Réserver" class="btn" name="send">
        </form>
    </section>

    <!-- Chatbot moderne -->
    <div id="modern-chatbot" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;">
        <div class="chatbot-bubble" style="background: linear-gradient(135deg, #ff7831, #ff9f4d); color: #fff; border-radius: 20px 20px 0 0; box-shadow: 0 8px 32px rgba(0,0,0,0.2); width: 350px; max-width: 90vw;">
            <div style="padding: 16px; font-weight: bold; font-size: 1.2em; border-bottom: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fas fa-robot"></i> Foot Reservation Bot</span>
                <button id="close-chatbot" style="background: none; border: none; color: #fff; font-size: 1.2em; cursor: pointer;">&times;</button>
            </div>
            <div class="chat-container" id="chat-container" style="height: 300px; overflow-y: auto; background: #fff; color: #333; padding: 16px; border-radius: 0 0 20px 20px;">
                <div class="message bot-message" style="background: #f8f9fa; color: #333; border-radius: 10px; margin-bottom: 10px; padding: 10px; max-width: 80%;">
                    Bonjour ! Je suis votre assistant pour les réservations de terrain. Comment puis-je vous aider ?
                </div>
            </div>
            <div class="input-group" id="chat-input" style="display: flex; border-top: 1px solid #eee; background: #fff; border-radius: 0 0 20px 20px;">
                <input type="text" class="form-control" id="user-input" placeholder="Tapez votre message..." style="flex: 1; border: none; padding: 12px; border-radius: 0 0 0 20px; outline: none;">
                <button class="btn btn-primary" style="background: #ff7831; border: none; border-radius: 0 0 20px 0; color: #fff; padding: 0 20px; font-weight: bold;" onclick="sendMessage()">Envoyer</button>
            </div>
        </div>
        <button id="open-chatbot" style="display: none; position: absolute; bottom: 0; right: 0; background: linear-gradient(135deg, #ff7831, #ff9f4d); color: #fff; border: none; border-radius: 50%; width: 60px; height: 60px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); font-size: 2em; cursor: pointer; align-items: center; justify-content: center;"><i class="fas fa-comment-dots"></i></button>
    </div>

    <div id="avisModal" class="modal">
        <div class="modal-content">
            <span class="close">×</span>
            <h2>Donner votre avis</h2>
            <form id="avisForm" method="POST">
                <input type="hidden" name="id_terrain" id="id_terrain_avis">
                <div class="rating-input">
                    <span>Note :</span>
                    <div class="stars-input">
                        <i class="fas fa-star" data-value="1"></i>
                        <i class="fas fa-star" data-value="2"></i>
                        <i class="fas fa-star" data-value="3"></i>
                        <i class="fas fa-star" data-value="4"></i>
                        <i class="fas fa-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="note" id="note_value">
                </div>
                <div class="form-group">
                    <label for="commentaire">Commentaire :</label>
                    <textarea name="commentaire" id="commentaire" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Envoyer l'avis</button>
            </form>
        </div>
    </div>

    <!-- Modal pour afficher les avis -->
    <div id="avisModalPopup" class="avis-modal">
        <div class="avis-modal-content">
            <span class="avis-modal-close" onclick="closeAvisModal()">&times;</span>
            <h3 id="avisModalTitle"></h3>
            <div id="avisModalList"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('datePicker');
            const terrainSelect = document.querySelector('select[name="type"]');
            const timeList = document.getElementById('custom-time-list');
            const selectedTimeInput = document.getElementById('selectedTime');
            const timeError = document.getElementById('time-error');

            function generateTimeSlots(unavailableTimes = []) {
                timeList.innerHTML = '';
                for (let h = 8; h <= 24; h++) {
                    let heure = (h === 24) ? '00:00' : (h < 10 ? '0' : '') + h + ':00';
                    const item = document.createElement('div');
                    item.className = 'custom-time-item';
                    item.textContent = heure;
                    item.dataset.value = heure;
                    if (unavailableTimes.includes(heure)) {
                        item.classList.add('unavailable');
                    }
                    timeList.appendChild(item);
                }
            }

            function updateTimeSlots() {
                const today = new Date();
                const selectedDate = new Date(dateInput.value);
                const isToday = selectedDate.toDateString() === today.toDateString();
                let unavailable = [];

                if (isToday) {
                    const currentHour = today.getHours();
                    for (let h = 8; h <= currentHour + 1 && h <= 24; h++) {
                        let heure = (h === 24) ? '00:00' : (h < 10 ? '0' : '') + h + ':00';
                        unavailable.push(heure);
                    }
                }

                fetch('check_availability.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        date: dateInput.value,
                        terrain: terrainSelect.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.unavailable_times) {
                        unavailable = unavailable.concat(data.unavailable_times);
                    }
                    generateTimeSlots(unavailable);
                    if (selectedTimeInput.value && !unavailable.includes(selectedTimeInput.value)) {
                        selectTime(selectedTimeInput.value);
                    } else {
                        selectedTimeInput.value = '';
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    generateTimeSlots(unavailable);
                });
            }

            timeList.addEventListener('click', function(e) {
                if (e.target.classList.contains('custom-time-item') && !e.target.classList.contains('unavailable')) {
                    selectTime(e.target.dataset.value);
                    timeError.style.display = 'none';
                }
            });

            function selectTime(value) {
                Array.from(timeList.children).forEach(item => {
                    item.classList.remove('selected');
                    if (item.dataset.value === value) {
                        item.classList.add('selected');
                    }
                });
                selectedTimeInput.value = value;
            }

            document.querySelector('.book-form').addEventListener('submit', function(e) {
                if (!selectedTimeInput.value) {
                    e.preventDefault();
                    timeError.style.display = 'block';
                }
            });

            dateInput.addEventListener('change', updateTimeSlots);
            terrainSelect.addEventListener('change', updateTimeSlots);
            updateTimeSlots();

            // Gestion des avis
            function selectTerrain(card) {
                const terrainId = card.getAttribute('data-id');
                const select = document.querySelector('select[name="type"]');
                
                for (let option of select.options) {
                    if (option.value === terrainId) {
                        option.selected = true;
                        break;
                    }
                }

                document.querySelectorAll('.terrain-card').forEach(c => {
                    c.style.border = '2px solid transparent';
                });
                card.style.border = '2px solid #ff7831';
                updateTimeSlots();
            }

            window.selectTerrain = selectTerrain;

            function showAvisForm(terrainId) {
                const modal = document.getElementById('avisModal');
                document.getElementById('id_terrain_avis').value = terrainId;
                modal.style.display = 'block';
            }

            window.showAvisForm = showAvisForm;

            document.querySelector('.close').onclick = function() {
                document.getElementById('avisModal').style.display = 'none';
            };

            const stars = document.querySelectorAll('.stars-input i');
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    document.getElementById('note_value').value = value;
                    
                    stars.forEach(s => {
                        if (s.getAttribute('data-value') <= value) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
            });

            document.getElementById('avisForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                fetch('submit_avis.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Votre avis a été enregistré avec succès !');
                        document.getElementById('avisModal').style.display = 'none';
                        location.reload();
                    } else {
                        alert('Une erreur est survenue : ' . data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue lors de l\'envoi de l\'avis.');
                });
            });

            function addMessage(message, isUser) {
                const chatContainer = document.getElementById('chat-container');
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
                messageDiv.textContent = message;
                chatContainer.appendChild(messageDiv);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            window.sendMessage = function() {
                const userInput = document.getElementById('user-input');
                const message = userInput.value.trim();
                if (message) {
                    addMessage(message, true);
                    userInput.value = '';
                    fetch('chat.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: message })
                    })
                    .then(response => response.json())
                    .then(data => { addMessage(data.response, false); })
                    .catch(error => { addMessage('Désolé, une erreur est survenue.', false); });
                }
            }

            document.getElementById('user-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') sendMessage();
            });

            // Gestion ouverture/fermeture du chatbot
            const chatbotBubble = document.querySelector('#modern-chatbot .chatbot-bubble');
            const openBtn = document.getElementById('open-chatbot');
            const closeBtn = document.getElementById('close-chatbot');
            closeBtn.onclick = function() {
                chatbotBubble.style.display = 'none';
                openBtn.style.display = 'flex';
            };
            openBtn.onclick = function() {
                chatbotBubble.style.display = 'block';
                openBtn.style.display = 'none';
            };
        });

        function toggleAvis(id_terrain) {
            var avisSection = document.getElementById('avis-section-' + id_terrain);
            if (avisSection.style.display === 'none' || avisSection.style.display === '') {
                avisSection.style.display = 'block';
            } else {
                avisSection.style.display = 'none';
            }
        }

        function closeAvisModal() {
            document.getElementById('avisModalPopup').style.display = 'none';
        }

        function openAvisModal(id_terrain, nom_terrain) {
            document.getElementById('avisModalTitle').textContent = "Avis Pour Terrain " + nom_terrain;
            const avisListDiv = document.getElementById('avisModalList');
            avisListDiv.innerHTML = '<div style="text-align:center;color:#ff7831;">Chargement...</div>';

            fetch('get_avis.php?id_terrain=' + id_terrain)
                .then(response => response.json())
                .then(data => {
                    let html = '';
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(avis => {
                            html += `
                                <div class="avis-card">
                                    <div class="avis-header">
                                        <span class="avis-nom">${avis.firstname ? avis.firstname + ' ' + avis.lastname : 'Utilisateur'}</span>
                                        <span class="avis-note">
                                            ${[1,2,3,4,5].map(i => `<i class="fas fa-star${i <= avis.note ? ' active' : ''}"></i>`).join('')}
                                        </span>
                                        <span class="avis-date">${avis.date_avis || ''}</span>
                                    </div>
                                    <div class="avis-commentaire">${avis.commentaire ? avis.commentaire.replace(/\n/g, '<br>') : ''}</div>
                                    ${avis.reponse_admin ? `
                                        <div class="avis-reponse">
                                            <strong>Réponse de l'admin :</strong>
                                            <div class="avis-reponse-texte">${avis.reponse_admin.replace(/\n/g, '<br>')}</div>
                                        </div>
                                    ` : ''}
                                </div>
                            `;
                        });
                    } else {
                        html = `<div class="avis-card" style="background:#f8f9fa;color:#333;">Aucun Avis Pour Ce Terrain.</div>`;
                    }
                    avisListDiv.innerHTML = html;
                })
                .catch(() => {
                    avisListDiv.innerHTML = '<div class="avis-card" style="background:#fff3e6;color:#ff7831;">Erreur lors du chargement des avis.</div>';
                });

            document.getElementById('avisModalPopup').style.display = 'flex';
        }

        // Fermer le modal si on clique en dehors du contenu
        window.onclick = function(event) {
            var modal = document.getElementById('avisModalPopup');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
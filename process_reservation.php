<?php
session_start();
require_once('config/db.php');

if (!isset($_SESSION['id'])) {
    header('Location: register.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn = getDBConnection();
        
        // Récupérer et valider les données du formulaire
        $terrain_id = $_POST['terrain_id'] ?? null;
        $date = $_POST['date'] ?? null;
        $time = $_POST['time'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $user_id = $_SESSION['id'];

        if (!$terrain_id || !$date || !$time || !$phone) {
            throw new Exception("Tous les champs sont obligatoires.");
        }

        // Vérifier si le terrain est disponible
        $stmt = $conn->prepare("SELECT disponibilite FROM terrain WHERE id_terrain = ?");
        $stmt->execute([$terrain_id]);
        $terrain = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$terrain || $terrain['disponibilite'] !== 'disponible') {
            throw new Exception("Ce terrain n'est plus disponible.");
        }

        // Vérifier si le terrain n'est pas déjà réservé pour cette date et heure
        $stmt = $conn->prepare("SELECT * FROM reservation WHERE id_terrain = ? AND date_r = ? AND time_r = ? AND etat_reservation != 'annule'");
        $stmt->execute([$terrain_id, $date, $time]);
        if ($stmt->rowCount() > 0) {
            throw new Exception("Ce terrain est déjà réservé pour cette date et heure.");
        }

        // Créer la réservation
        $stmt = $conn->prepare("INSERT INTO reservation (id_terrain, nom, email, phone, date_r, time_r, id_clt, etat_reservation) VALUES (?, ?, ?, ?, ?, ?, ?, 'en attente')");
        $stmt->execute([
            $terrain_id,
            $_SESSION['firstname'] . ' ' . $_SESSION['lastname'],
            $_SESSION['email'],
            $phone,
            $date,
            $time,
            $user_id
        ]);

        // Stocker l'ID de réservation dans la session
        $_SESSION['current_reservation_id'] = $conn->lastInsertId();
        
        // Rediriger vers products.php pour choisir les équipements
        header('Location: products.php?reservation=true');
        exit();

    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        header('Location: book_form.php');
        exit();
    }
} else {
    header('Location: book_form.php');
    exit();
}
?> 
<?php
require_once('config/db.php'); // adapte le chemin si besoin

// Récupérer le message de l'utilisateur
$json = file_get_contents('php://input');
$data = json_decode($json, true);
$userMessage = strtolower(trim($data['message'] ?? ''));

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT question, reponse FROM faq_bot");
    $stmt->execute();
    $faq = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $bestMatchIndex = -1;
    $bestScore = 0;
    $botResponse = "Je suis désolé, je n'ai pas compris votre demande. Pouvez-vous reformuler ?";

    foreach ($faq as $row) {
        similar_text($userMessage, strtolower($row['question']), $percent);
        if ($percent > $bestScore) {
            $bestScore = $percent;
            $botResponse = $row['reponse'];
        }
    }

    // Seuil de similarité
    $seuil = 40;
    if ($bestScore < $seuil) {
        $botResponse = "Je suis désolé, je n'ai pas compris votre demande. Pouvez-vous reformuler ?";
    }
} catch (Exception $e) {
    $botResponse = "Erreur serveur : " . $e->getMessage();
}

// Renvoyer la réponse au format JSON
header('Content-Type: application/json');
echo json_encode(['response' => $botResponse]); 
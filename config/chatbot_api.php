<?php
// Vérification de l'autoload
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("ERREUR: Le fichier autoload.php n'existe pas à l'emplacement: " . $autoloadPath);
}
require_once $autoloadPath;

// Vérification de la classe
if (!class_exists('Google\\Cloud\\Dialogflow\\V2\\SessionsClient')) {
    die("ERREUR: La classe SessionsClient n'existe pas. Vérifiez l'installation de google/cloud-dialogflow.");
}

use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\QueryInput;
use Google\Cloud\Dialogflow\V2\TextInput;

// Configuration des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chemin vers le fichier JSON de service
$credentialsPath = __DIR__ . '/../footreservationbot-ad4568459ef6.json';
if (!file_exists($credentialsPath)) {
    die("ERREUR: Le fichier de credentials n'existe pas à l'emplacement: " . $credentialsPath);
}
putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

$projectId = 'footreservationbot';
$sessionId = session_id();

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $message = $input['message'] ?? '';

    if (!$message) {
        echo json_encode(['reply' => "Je n'ai pas compris votre question."]);
        exit;
    }

    // Détection automatique de la langue
    $languageCode = 'fr';
    if (preg_match('/[a-zA-Z]/', $message) && !preg_match('/[àâçéèêëîïôûùüÿñæœ]/i', $message)) {
        $languageCode = 'en';
    }
    if (preg_match('/[\x{0600}-\x{06FF}]/u', $message)) {
        $languageCode = 'ar';
    }

    $sessionsClient = new SessionsClient();
    $session = $sessionsClient->sessionName($projectId, $sessionId);

    $textInput = new TextInput();
    $textInput->setText($message);
    $textInput->setLanguageCode($languageCode);

    $queryInput = new QueryInput();
    $queryInput->setText($textInput);

    $response = $sessionsClient->detectIntent($session, $queryInput);
    $fulfillmentText = $response->getQueryResult()->getFulfillmentText();

    echo json_encode(['reply' => $fulfillmentText]);

} catch (Exception $e) {
    error_log("Erreur Dialogflow : " . $e->getMessage());
    echo json_encode(['reply' => "Désolé, une erreur s'est produite. Veuillez réessayer."]);
}
?>
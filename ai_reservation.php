<?php
require_once 'vendor/autoload.php'; // si installé via Composer
require_once 'Text/LanguageDetect.php'; // si installé via PEAR

session_start();
require_once('connexion.php');

header('Content-Type: application/json');

try {
    $user_message = $_POST['message'] ?? '';

    // Détection de la langue
    $ld = new Text_LanguageDetect();
    $ld->setNameMode(2); // ISO 639-1 (ex: 'fr', 'en', 'ar')
    $detected_lang = $ld->detectSimple($user_message);

    // Exemple de réponse multilingue
    $responses = [
        'fr' => "Bonjour ! Je peux vous aider à réserver un terrain. Veuillez entrer une date et une heure.",
        'en' => "Hello! I can help you book a field. Please enter a date and time.",
        'ar' => "مرحبًا! يمكنني مساعدتك في حجز ملعب. الرجاء إدخال التاريخ والوقت."
    ];

    // Choisir la réponse selon la langue détectée, sinon défaut français
    $response = $responses[$detected_lang] ?? $responses['fr'];

    echo json_encode([
        'success' => true,
        'message' => $response,
        'lang' => $detected_lang
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 
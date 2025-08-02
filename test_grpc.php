<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérifier si l'extension gRPC est chargée
if (!extension_loaded('grpc')) {
    die("L'extension gRPC n'est pas installée. Veuillez l'installer et l'activer dans php.ini");
}

// Vérifier si l'autoload de Composer fonctionne
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die("Le fichier autoload.php n'existe pas. Exécutez 'composer install'");
}

require_once __DIR__ . '/vendor/autoload.php';

// Vérifier si la classe SessionsClient existe
if (!class_exists('Google\\Cloud\\Dialogflow\\V2\\SessionsClient')) {
    die("La classe SessionsClient n'existe pas. Vérifiez l'installation de google/cloud-dialogflow");
}

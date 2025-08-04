<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

if ($action === 'login') {
    // Traitement de la connexion
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    // [Code de vérification des identifiants]
    
} elseif ($action === 'register') {
    // Traitement de l'inscription
    $firstname = $data['firstname'] ?? '';
    $lastname = $data['lastname'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    // [Code d'enregistrement du nouvel utilisateur]
}

// [Ajouter les réponses JSON appropriées]
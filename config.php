<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'airtel_tchad');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/valentin/');  // MODIFIEZ SELON VOTRE DOSSIER
define('TIMEZONE', 'Africa/Ndjamena');

// Démarrer la session
session_start();

// Définir le fuseau horaire
date_default_timezone_set(TIMEZONE);

// Connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Variable pour le titre de la page
$page_title = isset($page_title) ? $page_title : 'Accueil';
?>
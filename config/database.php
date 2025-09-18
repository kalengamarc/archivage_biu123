<?php
/**
 * Configuration de la base de données
 */

// Charger la configuration de l'application
$config = require __DIR__ . '/app.php';

// Configuration de la base de données
if (!defined('DB_HOST')) define('DB_HOST', $config['db']['host'] ?? 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', $config['db']['name'] ?? 'archivage');
if (!defined('DB_USER')) define('DB_USER', $config['db']['user'] ?? 'root');
if (!defined('DB_PASS')) define('DB_PASS', $config['db']['pass'] ?? '');

// Connexion à la base de données
$pdo = null;
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    if (defined('APP_DEBUG') && APP_DEBUG) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    } else {
        die("Erreur de connexion à la base de données. Veuillez réessayer plus tard.");
    }
}

// Fonction pour exécuter une requête SQL
if (!function_exists('query')) {
    function query($sql, $params = []) {
        global $pdo;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

// Fonction pour récupérer un seul enregistrement
if (!function_exists('fetch')) {
    function fetch($sql, $params = []) {
        return query($sql, $params)->fetch();
    }
}

// Fonction pour récupérer plusieurs enregistrements
if (!function_exists('fetchAll')) {
    function fetchAll($sql, $params = []) {
        return query($sql, $params)->fetchAll();
    }
}

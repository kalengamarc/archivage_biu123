<?php
/**
 * Point d'entrée de l'application
 */

// Définir le chemin racine
define('ROOT_PATH', dirname(__DIR__));

// Charger le fichier d'amorçage
require ROOT_PATH . '/bootstrap.php';

try {
    // Créer une instance du routeur
    $router = new \App\Router();

    // Charger les routes
    require ROOT_PATH . '/routes/web.php';

    // Démarrer le routeur
    $router->dispatch();
        
} catch (Exception $e) {
    // Gestion des erreurs
    header('HTTP/1.1 500 Internal Server Error');
    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo '<h1>Une erreur est survenue</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        echo '<h1>Une erreur est survenue</h1>';
        echo '<p>Veuillez réessayer plus tard.</p>';
    }
}

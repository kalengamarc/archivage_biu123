<?php
/**
 * Fichier d'amorçage de l'application
 */

// Charger la configuration de l'application
$config = require __DIR__ . '/config/app.php';

// Définir les constantes de configuration
define('APP_NAME', $config['name']);
define('BASE_URL', $config['url']);
define('APP_DEBUG', $config['debug']);

// Définir le fuseau horaire
date_default_timezone_set($config['timezone']);

// Configuration des erreurs
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charger les fonctions utilitaires
require __DIR__ . '/config/functions.php';

// Définir les répertoires principaux
$appDir = __DIR__ . '/app/';
$modelsDir = $appDir . 'Models/';
$controllersDir = $appDir . 'Controllers/';

// Chargement des classes principales
$coreFiles = [
    'Router' => 'Router.php',
    'Controllers/Controller' => 'Controllers/Controller.php',
    'Controllers/HomeController' => 'Controllers/HomeController.php'
];

// Chargement des modèles
$modelFiles = [
    'Document' => 'Document.php',
    'TypeDocument' => 'TypeDocument.php',
    'Module' => 'Module.php',
    'Utilisateur' => 'Utilisateur.php'
];

// Charger les fichiers principaux
foreach ($coreFiles as $class => $filename) {
    $fullPath = $appDir . $filename;
    if (file_exists($fullPath)) {
        require_once $fullPath;
        error_log("Chargement de $class réussi depuis: $fullPath");
    } else {
        error_log("ERREUR: Impossible de charger $class. Fichier introuvable: $fullPath");
    }
}

// Charger automatiquement les contrôleurs
$controllerFiles = glob($controllersDir . '*.php');
foreach ($controllerFiles as $controllerFile) {
    $className = 'App\\Controllers\\' . basename($controllerFile, '.php');
    if (!class_exists($className)) {
        require_once $controllerFile;
        error_log("Chargement du contrôleur: $className");
    }
}

// Charger les modèles
foreach ($modelFiles as $model => $filename) {
    $fullPath = $modelsDir . $filename;
    if (file_exists($fullPath)) {
        require_once $fullPath;
        error_log("Chargement de $model réussi depuis: $fullPath");
    } else {
        error_log("ERREUR: Impossible de charger $model. Fichier introuvable: $fullPath");
    }
}

// Connexion à la base de données (déjà inclus par index.php)
if (!isset($pdo)) {
    require __DIR__ . '/config/database.php';
}

// Initialiser les modèles avec la connexion PDO
if (isset($pdo)) {
    \App\Models\Document::init($pdo);
    \App\Models\TypeDocument::init($pdo);
    \App\Models\Module::init($pdo);
    \App\Models\Utilisateur::init($pdo);
}

// Fonction pour obtenir l'URL de base de l'application
if (!function_exists('base_url')) {
    function base_url($path = '') {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

// Définir le chemin des vues
define('VIEWS_PATH', __DIR__ . '/views');

// Fonction pour inclure une vue avec des variables

// Fonction pour générer une URL complète
if (!function_exists('url')) {
    function url($path = '') {
        $baseUrl = rtrim(BASE_URL, '/');
        $path = ltrim($path, '/');
        return $baseUrl . '/' . $path;
    }
}

// Fonction pour rediriger vers une URL
if (!function_exists('redirect')) {
    function redirect($path) {
        header('Location: ' . url($path));
        exit;
    }
}

// Fonction pour afficher une page d'erreur
if (!function_exists('abort')) {
    function abort($code = 404, $message = 'Page non trouvée') {
        http_response_code($code);
        if (file_exists(VIEWS_PATH . "/errors/{$code}.php")) {
            extract(['message' => $message]);
            require VIEWS_PATH . "/errors/{$code}.php";
        } else {
            echo "<h1>{$code} - {$message}</h1>";
        }
        exit;
    }
}

if (!function_exists('view')) {
    function view($view, $data = []) {
        static $rendered = [];
        
        // Vérifier si la vue commence par 'layouts/'
        if (strpos($view, 'layouts/') === 0) {
            $viewFile = VIEWS_PATH . '/' . $view . '.php';
        } else {
            $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        }
        
        if (!file_exists($viewFile)) {
            throw new \Exception("La vue '{$view}' n'a pas été trouvée dans le chemin : " . $viewFile);
        }
        
        // Vérifier si cette vue a déjà été rendue pour éviter la duplication
        if (in_array($view, $rendered)) {
            return '';
        }
        
        // Marquer cette vue comme rendue
        $rendered[] = $view;
        
        // Extraction des données pour les rendre disponibles dans la vue
        extract($data);
        
        // Démarrage de la mise en tampon de sortie
        ob_start();
        
        try {
            // Inclusion du fichier de vue
            include $viewFile;
            return ob_get_clean();
        } catch (\Exception $e) {
            ob_end_clean();
            throw $e;
        }
    }
}

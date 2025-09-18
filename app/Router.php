<?php

namespace App;

class Router {
    private $routes = [];
    private $notFoundCallback;
    
    public function __construct() {
        // Définir les routes par défaut
        $this->routes = [
            'GET' => [],
            'POST' => [],
            'PUT' => [],
            'DELETE' => []
        ];
    }
    
    /**
     * Ajoute une route GET
     */
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }
    
    /**
     * Ajoute une route POST
     */
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }
    
    /**
     * Définit le gestionnaire pour les routes non trouvées
     */
    public function notFound($callback) {
        $this->notFoundCallback = $callback;
        return $this;
    }
    
    /**
     * Traite la requête et appelle le gestionnaire approprié
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $path = '/' . ltrim(str_replace($basePath, '', $path), '/');
        
        // Vérifier si la route existe pour la méthode HTTP actuelle
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            
            if (is_callable($handler)) {
                $response = call_user_func($handler);
                // Si la réponse est une chaîne, l'afficher
                if (is_string($response)) {
                    echo $response;
                }
                return;
            } elseif (is_string($handler) && strpos($handler, '@') !== false) {
                list($controller, $method) = explode('@', $handler);
                $controllerFile = ROOT_PATH . "/app/Controllers/" . $controller . ".php";
                
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controllerClass = "\\App\\Controllers\\" . $controller;
                    $controllerInstance = new $controllerClass();
                    
                    if (method_exists($controllerInstance, $method)) {
                        $response = call_user_func([$controllerInstance, $method]);
                        // Si la réponse est une chaîne, l'afficher
                        if (is_string($response)) {
                            echo $response;
                        }
                        return;
                    }
                }
            }
        }
        
        // Aucune route trouvée
        $this->handleNotFound();
    }
    
    /**
     * Gère les routes non trouvées
     */
    private function handleNotFound() {
        header("HTTP/1.0 404 Not Found");
        
        if ($this->notFoundCallback) {
            call_user_func($this->notFoundCallback);
        } else {
            echo "<h1>404 Page non trouvée</h1>";
        }
    }
}

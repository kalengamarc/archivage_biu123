<?php

namespace App\Controllers;

class Controller {
    /**
     * Affiche une vue avec le layout
     */
    protected function view($view, $data = []) {
        // Empêcher l'envoi de sortie avant les en-têtes
        if (headers_sent()) {
            throw new \Exception('Headers already sent');
        }
        
        // Extraire les données pour les rendre disponibles dans la vue
        extract($data);
        
        // Déterminer si on utilise un layout
        $useLayout = !isset($data['_no_layout']) || $data['_no_layout'] !== true;
        
        // Si on n'utilise pas de layout, on renvoie directement le contenu de la vue
        if (!$useLayout) {
            unset($data['_no_layout']);
            ob_start();
            include VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
            return ob_get_clean();
        }
        
        // Démarrer la mise en mémoire tampon pour la vue
        ob_start();
        include VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        $content = ob_get_clean();
        
        // Déterminer le layout à utiliser
        $layout = $data['layout'] ?? 'layouts/app';
        
        // Inclure le layout avec le contenu de la vue
        $layoutFile = VIEWS_PATH . '/' . str_replace('.', '/', $layout) . '.php';
        
        if (file_exists($layoutFile)) {
            // Le layout utilisera la variable $content
            include $layoutFile;
        } else {
            // Si le layout n'existe pas, afficher uniquement le contenu
            echo $content;
        }
    }
    
    /**
     * Redirige vers une autre URL
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Retourne une réponse JSON
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Document;

class HomeController extends Controller {
    // Afficher la page d'accueil
    public function index() {
        // Récupérer les derniers documents ajoutés
        $recentDocuments = []; // À remplacer par une vraie requête plus tard
        
        // Définir le titre de la page
        $title = 'Accueil - Archivage BIU';
        
        // Charger la vue avec le layout
        return $this->view('home', [
            'recentDocuments' => $recentDocuments,
            'title' => $title
        ]);
    }
}

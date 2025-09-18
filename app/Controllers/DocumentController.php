<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Document;
use App\Models\TypeDocument;

class DocumentController extends Controller {
    // Afficher la liste des documents
    public function index() {
        $documents = Document::all();
        return $this->view('documents/index', ['documents' => $documents]);
    }
    
    // Afficher le formulaire de création
    public function create() {
        // Récupérer les types de documents depuis la base de données
        $typesDocuments = [];
        $typesFromDb = TypeDocument::all();
        
        // Formater pour le select
        foreach ($typesFromDb as $type) {
            $typesDocuments[$type->id] = $type->nom;
        }
        
        return $this->view('documents/create', [
            'typesDocuments' => $typesDocuments,
            'statuts' => Document::$statuts
        ]);
    }
    
    // Enregistrer un nouveau document
    public function store() {
        // Validation des données
        $errors = [];
        
        if (empty($_POST['titre'])) {
            $errors[] = "Le titre est obligatoire";
        }
        
        if (empty($_POST['description'])) {
            $errors[] = "La description est obligatoire";
        }
        
        if (empty($errors)) {
            // Gestion du téléchargement du fichier
            $fichier = '';
            if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = ROOT_PATH . '/public/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['fichier']['name']);
                $targetFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['fichier']['tmp_name'], $targetFile)) {
                    $fichier = 'uploads/' . $fileName;
                } else {
                    $errors[] = "Erreur lors du téléchargement du fichier";
                }
            }
            
            if (empty($errors)) {
                // Préparation des données pour l'insertion
                $data = [
                    'titre' => $_POST['titre'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'type_document_id' => (int)($_POST['type_document_id'] ?? 0),
                    'fichier_chemin' => $fichier,
                    'fichier_nom' => $_FILES['fichier']['name'] ?? '',
                    'fichier_taille' => $_FILES['fichier']['size'] ?? 0,
                    'fichier_type' => $_FILES['fichier']['type'] ?? '',
                    'fichier_extension' => pathinfo($_FILES['fichier']['name'] ?? '', PATHINFO_EXTENSION) ?? '',
                    'annee_universitaire' => $_POST['annee_universitaire'] ?? date('Y') . '-' . (date('Y') + 1),
                    'semestre' => $_POST['semestre'] ?? '',
                    'statut' => 'brouillon',
                    'est_public' => 0,
                    'version' => '1.0'
                ];
                
                // Validation du type de document
                if ($data['type_document_id'] <= 0) {
                    $errors[] = "Le type de document est obligatoire";
                    $typesFromDb = TypeDocument::all();
                    $typesDocuments = [];
                    foreach ($typesFromDb as $type) {
                        $typesDocuments[$type->id] = $type->nom;
                    }
                    return $this->view('documents/create', [
                        'typesDocuments' => $typesDocuments,
                        'errors' => $errors,
                        'old' => $_POST
                    ]);
                }
                
                $id = Document::create($data);
                
                if ($id) {
                    $_SESSION['success'] = "Document enregistré avec succès";
                    $this->redirect(BASE_URL . '/documents');
                } else {
                    $errors[] = "Erreur lors de l'enregistrement du document";
                }
            }
        }
        
        // En cas d'erreur, on réaffiche le formulaire avec les erreurs
        // Récupérer les types de documents depuis la base de données
        $typesDocuments = [];
        $typesFromDb = TypeDocument::all();
        
        // Formater pour le select
        foreach ($typesFromDb as $type) {
            $typesDocuments[$type->id] = $type->nom;
        }
        return $this->view('documents/create', [
            'typesDocuments' => $typesDocuments,
            'errors' => $errors,
            'old' => $_POST
        ]);
    }
    
    // Afficher un document
    public function show($id) {
        $document = Document::find($id);
        if ($document) {
            return $this->view('documents/show', ['document' => $document]);
        } else {
            return $this->view('errors/404', [], 404);
        }
    }
    
    // Supprimer un document
    public function delete($id) {
        $document = Document::find($id);
        if ($document) {
            // Supprimer le fichier physique
            if (file_exists(ROOT_PATH . '/public/' . $document->fichier)) {
                unlink(ROOT_PATH . '/public/' . $document->fichier);
            }
            
            // Supprimer de la base de données
            $document->delete();
            
            $_SESSION['success'] = "Document supprimé avec succès";
        } else {
            $_SESSION['error'] = "Document introuvable";
        }
        
        $this->redirect(BASE_URL . '/documents');
    }
}

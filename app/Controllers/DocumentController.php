<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Document;
use App\Models\TypeDocument;

// Définition des constantes pour les types de fichiers
if (!defined('FILE_TYPE_ICONS')) {
    define('FILE_TYPE_ICONS', [
        // Documents
        'pdf' => 'far fa-file-pdf',
        'doc' => 'far fa-file-word',
        'docx' => 'far fa-file-word',
        'txt' => 'far fa-file-alt',
        'rtf' => 'far fa-file-alt',
        'odt' => 'far fa-file-word',
        'pages' => 'far fa-file-word',
        
        // Feuilles de calcul
        'xls' => 'far fa-file-excel',
        'xlsx' => 'far fa-file-excel',
        'csv' => 'far fa-file-csv',
        'ods' => 'far fa-file-excel',
        
        // Présentations
        'ppt' => 'far fa-file-powerpoint',
        'pptx' => 'far fa-file-powerpoint',
        'odp' => 'far fa-file-powerpoint',
        'key' => 'far fa-file-powerpoint',
        
        // Images
        'jpg' => 'far fa-file-image',
        'jpeg' => 'far fa-file-image',
        'png' => 'far fa-file-image',
        'gif' => 'far fa-file-image',
        'svg' => 'far fa-file-image',
        'bmp' => 'far fa-file-image',
        'tiff' => 'far fa-file-image',
        'webp' => 'far fa-file-image',
        'ico' => 'far fa-file-image',
        
        // Archives
        'zip' => 'far fa-file-archive',
        'rar' => 'far fa-file-archive',
        '7z' => 'far fa-file-archive',
        'tar' => 'far fa-file-archive',
        'gz' => 'far fa-file-archive',
        
        // Code
        'php' => 'far fa-file-code',
        'html' => 'far fa-file-code',
        'htm' => 'far fa-file-code',
        'js' => 'far fa-file-code',
        'css' => 'far fa-file-code',
        'json' => 'far fa-file-code',
        'xml' => 'far fa-file-code',
        'sql' => 'far fa-file-code',
        'py' => 'far fa-file-code',
        'java' => 'far fa-file-code',
        'c' => 'far fa-file-code',
        'cpp' => 'far fa-file-code',
        'cs' => 'far fa-file-code',
        'go' => 'far fa-file-code',
        'rb' => 'far fa-file-code',
        'swift' => 'far fa-file-code',
        'kt' => 'far fa-file-code',
        'ts' => 'far fa-file-code',
        
        // Audio
        'mp3' => 'far fa-file-audio',
        'wav' => 'far fa-file-audio',
        'ogg' => 'far fa-file-audio',
        'm4a' => 'far fa-file-audio',
        'flac' => 'far fa-file-audio',
        'aac' => 'far fa-file-audio',
        
        // Vidéo
        'mp4' => 'far fa-file-video',
        'mov' => 'far fa-file-video',
        'avi' => 'far fa-file-video',
        'wmv' => 'far fa-file-video',
        'flv' => 'far fa-file-video',
        'mkv' => 'far fa-file-video',
        'webm' => 'far fa-file-video',
        
        // Par défaut
        'default' => 'far fa-file'
    ]);
}

class DocumentController extends Controller {
    /**
     * Formate la taille d'un fichier en octets dans un format lisible
     * 
     * @param int $bytes Taille en octets
     * @param int $precision Nombre de décimales
     * @return string Taille formatée (ex: 1.5 Mo)
     */
    public function formatFileSize($bytes, $precision = 2) {
        $units = ['o', 'Ko', 'Mo', 'Go', 'To', 'Po', 'Eo', 'Zo', 'Yo'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
    
    /**
     * Obtient l'icône Font Awesome correspondant à une extension de fichier
     * 
     * @param string $extension Extension du fichier (sans le point)
     * @return string Classe CSS de l'icône Font Awesome
     */
    public function getFileIcon($extension) {
        $extension = strtolower(trim($extension, '. '));
        
        if (empty($extension)) {
            return FILE_TYPE_ICONS['default'];
        }
        
        return FILE_TYPE_ICONS[$extension] ?? FILE_TYPE_ICONS['default'];
    }
    
    /**
     * Génère une miniature pour un document PDF
     * 
     * @param string $pdfPath Chemin vers le fichier PDF
     * @param string $outputDir Répertoire de sortie pour la miniature
     * @param int $page Numéro de la page à convertir (1 par défaut)
     * @param int $width Largeur de la miniature (200px par défaut)
     * @return string|false Chemin de la miniature générée ou false en cas d'échec
     */
    public function generateThumbnail($pdfPath, $outputDir, $page = 1, $width = 200) {
        // Vérifier si le répertoire de sortie existe, sinon le créer
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0777, true);
        }
        
        // Vérifier si le fichier PDF existe
        if (!file_exists($pdfPath)) {
            error_log("Le fichier PDF n'existe pas: $pdfPath");
            return false;
        }
        
        // Vérifier si Imagick est disponible
        if (!extension_loaded('imagick')) {
            error_log('L\'extension Imagick n\'est pas disponible');
            return false;
        }
        
        try {
            // Créer un nouvel objet Imagick
            $im = new \Imagick();
            
            // Définir la résolution pour une meilleure qualité
            $im->setResolution(150, 150);
            
            // Lire la page spécifique du PDF
            $im->readImage(sprintf('%s[%d]', $pdfPath, $page - 1));
            
            // Fusionner les calques (utile pour les PDF avec transparence)
            $im = $im->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
            
            // Convertir en RGB (pour éviter les problèmes avec les espaces colorimétriques)
            $im->setImageColorspace(\Imagick::COLORSPACE_SRGB);
            
            // Définir le format de sortie en JPG
            $im->setImageFormat('jpg');
            
            // Redimensionner en conservant le ratio
            $im->resizeImage($width, 0, \Imagick::FILTER_LANCZOS, 1);
            
            // Qualité de l'image (0-100)
            $im->setImageCompressionQuality(85);
            
            // Nom du fichier de sortie
            $outputFile = $outputDir . '/' . md5_file($pdfPath) . '.jpg';
            
            // Écrire l'image de sortie
            if ($im->writeImage($outputFile)) {
                // Libérer la mémoire
                $im->clear();
                $im->destroy();
                
                return $outputFile;
            }
            
            // En cas d'échec d'écriture
            $im->clear();
            $im->destroy();
            return false;
            
        } catch (\Exception $e) {
            error_log('Erreur lors de la génération de la miniature: ' . $e->getMessage());
            return false;
        }
    }
    // Afficher la liste des documents
    public function index() {
        try {
            // Récupérer les documents avec les informations de type de document
            $documents = Document::all([], 'd.created_at DESC');
            
            // Récupérer les types de documents pour le filtre
            $typesDocuments = TypeDocument::all();
            
            // Préparer les données pour la vue
            $data = [
                'documents' => $documents,
                'typesDocuments' => $typesDocuments,
                'title' => 'Bibliothèque de documents'
            ];
            
            // Ajouter les méthodes utilitaires à la vue
            $data['formatFileSize'] = [$this, 'formatFileSize'];
            $data['getFileIcon'] = [$this, 'getFileIcon'];
            
            return $this->view('documents/index', $data);
            
        } catch (\Exception $e) {
            // Journaliser l'erreur
            error_log('Erreur dans DocumentController::index(): ' . $e->getMessage());
            
            // Afficher une vue d'erreur ou rediriger
            $_SESSION['error'] = 'Une erreur est survenue lors du chargement des documents.';
            return $this->view('error/500', [], 500);
        }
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

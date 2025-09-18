<?php

namespace App\Models;

class Document {
    // Connexion à la base de données
    protected static $pdo;
    
    // Propriétés du document
    public $id;
    public $type_document_id;
    public $type_document; // Ajout pour stocker le nom du type de document
    public $module_id;
    public $utilisateur_id;
    public $titre;
    public $description;
    public $fichier_nom;
    public $fichier_chemin;
    public $fichier_taille;
    public $fichier_type;
    public $fichier_extension;
    public $version;
    public $statut;
    public $est_public;
    public $mots_cles;
    public $annee_universitaire;
    public $semestre;
    public $date_publication;
    public $date_validation;
    public $valide_par;
    public $commentaires_validation;
    public $created_at;
    public $updated_at;
    public $date_creation; // Alias pour created_at pour la rétrocompatibilité
    
    // Types de documents
    public static $typesDocuments = [
        'cours' => 'Cours',
        'td' => 'Travaux Dirigés',
        'tp' => 'Travaux Pratiques',
        'examen' => 'Examen',
        'memoire' => 'Mémoire',
        'these' => 'Thèse',
        'article' => 'Article',
        'autre' => 'Autre'
    ];
    
    // Statuts possibles
    public static $statuts = [
        'brouillon' => 'Brouillon',
        'soumis' => 'Soumis',
        'valide' => 'Validé',
        'rejete' => 'Rejeté',
        'archive' => 'Archivé'
    ];
    
    // Semestres
    public static $semestres = [
        'S1' => 'Semestre 1',
        'S2' => 'Semestre 2',
        'S3' => 'Semestre 3',
        'S4' => 'Semestre 4',
        'S5' => 'Semestre 5',
        'S6' => 'Semestre 6',
        'S7' => 'Semestre 7',
        'S8' => 'Semestre 8',
        'S9' => 'Semestre 9',
        'S10' => 'Semestre 10'
    ];
    
    // Initialiser la connexion à la base de données
    public static function init($pdo) {
        self::$pdo = $pdo;
    }
    
    // Créer un nouveau document
    public static function create($data) {
        $sql = "INSERT INTO documents (
            type_document_id, module_id, utilisateur_id, titre, description, 
            fichier_nom, fichier_chemin, fichier_taille, fichier_type, fichier_extension,
            version, statut, est_public, mots_cles, annee_universitaire, semestre,
            date_publication, date_validation, valide_par, commentaires_validation,
            created_at, updated_at
        ) VALUES (
            :type_document_id, :module_id, :utilisateur_id, :titre, :description,
            :fichier_nom, :fichier_chemin, :fichier_taille, :fichier_type, :fichier_extension,
            :version, :statut, :est_public, :mots_cles, :annee_universitaire, :semestre,
            :date_publication, :date_validation, :valide_par, :commentaires_validation,
            NOW(), NOW()
        )";
                
        $stmt = self::$pdo->prepare($sql);
        $result = $stmt->execute([
            ':type_document_id' => $data['type_document_id'] ?? null,
            ':module_id' => $data['module_id'] ?? null,
            ':utilisateur_id' => $data['utilisateur_id'] ?? $_SESSION['user_id'] ?? 1, // À adapter selon votre système d'authentification
            ':titre' => $data['titre'] ?? '',
            ':description' => $data['description'] ?? null,
            ':fichier_nom' => $data['fichier_nom'] ?? '',
            ':fichier_chemin' => $data['fichier_chemin'] ?? '',
            ':fichier_taille' => $data['fichier_taille'] ?? 0,
            ':fichier_type' => $data['fichier_type'] ?? '',
            ':fichier_extension' => $data['fichier_extension'] ?? '',
            ':version' => $data['version'] ?? '1.0',
            ':statut' => $data['statut'] ?? 'brouillon',
            ':est_public' => isset($data['est_public']) ? (int)$data['est_public'] : 0,
            ':mots_cles' => $data['mots_cles'] ?? null,
            ':annee_universitaire' => $data['annee_universitaire'] ?? date('Y') . '-' . (date('Y') + 1),
            ':semestre' => $data['semestre'] ?? 'S' . (date('n') < 8 ? (date('n') < 2 ? 1 : 2) : (date('n') < 11 ? 3 : 4)),
            ':date_publication' => $data['date_publication'] ?? null,
            ':date_validation' => $data['date_validation'] ?? null,
            ':valide_par' => $data['valide_par'] ?? null,
            ':commentaires_validation' => $data['commentaires_validation'] ?? null
        ]);
        
        if ($result) {
            return self::$pdo->lastInsertId();
        }
        
        return false;
    }
    
    // Récupérer tous les documents
    public static function all($conditions = [], $orderBy = 'd.created_at DESC', $limit = null, $offset = null) {
        $where = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                // Préfixer le champ avec l'alias de la table si nécessaire
                $fieldName = strpos($field, '.') === false ? "d.$field" : $field;
                $whereClauses[] = "$fieldName = :$field";
                $params[":$field"] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $whereClauses);
        }
        
        $sql = "SELECT d.*, td.nom as type_document 
                FROM documents d 
                LEFT JOIN types_documents td ON d.type_document_id = td.id 
                $where 
                ORDER BY $orderBy";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        $documents = $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
        
        // S'assurer que date_creation est défini (rétrocompatibilité)
        foreach ($documents as $document) {
            if (empty($document->date_creation) && !empty($document->created_at)) {
                $document->date_creation = $document->created_at;
            }
        }
        
        return $documents;
    }
    
    // Récupérer un document par son ID
    public static function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM documents WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Mettre à jour un document
    public function update($data) {
        $sql = "UPDATE documents SET 
            type_document_id = :type_document_id,
            module_id = :module_id,
            utilisateur_id = :utilisateur_id,
            titre = :titre,
            description = :description,
            fichier_nom = :fichier_nom,
            fichier_chemin = :fichier_chemin,
            fichier_taille = :fichier_taille,
            fichier_type = :fichier_type,
            fichier_extension = :fichier_extension,
            version = :version,
            statut = :statut,
            est_public = :est_public,
            mots_cles = :mots_cles,
            annee_universitaire = :annee_universitaire,
            semestre = :semestre,
            date_publication = :date_publication,
            date_validation = :date_validation,
            valide_par = :valide_par,
            commentaires_validation = :commentaires_validation,
            updated_at = NOW()
            WHERE id = :id";
                
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $this->id,
            ':type_document_id' => $data['type_document_id'] ?? $this->type_document_id,
            ':module_id' => $data['module_id'] ?? $this->module_id,
            ':utilisateur_id' => $data['utilisateur_id'] ?? $this->utilisateur_id,
            ':titre' => $data['titre'] ?? $this->titre,
            ':description' => $data['description'] ?? $this->description,
            ':fichier_nom' => $data['fichier_nom'] ?? $this->fichier_nom,
            ':fichier_chemin' => $data['fichier_chemin'] ?? $this->fichier_chemin,
            ':fichier_taille' => $data['fichier_taille'] ?? $this->fichier_taille,
            ':fichier_type' => $data['fichier_type'] ?? $this->fichier_type,
            ':fichier_extension' => $data['fichier_extension'] ?? $this->fichier_extension,
            ':version' => $data['version'] ?? $this->version,
            ':statut' => $data['statut'] ?? $this->statut,
            ':est_public' => isset($data['est_public']) ? (int)$data['est_public'] : $this->est_public,
            ':mots_cles' => $data['mots_cles'] ?? $this->mots_cles,
            ':annee_universitaire' => $data['annee_universitaire'] ?? $this->annee_universitaire,
            ':semestre' => $data['semestre'] ?? $this->semestre,
            ':date_publication' => $data['date_publication'] ?? $this->date_publication,
            ':date_validation' => $data['date_validation'] ?? $this->date_validation,
            ':valide_par' => $data['valide_par'] ?? $this->valide_par,
            ':commentaires_validation' => $data['commentaires_validation'] ?? $this->commentaires_validation
        ]);
    }
    
    // Supprimer un document
    public function delete() {
        // Supprimer le fichier physique si nécessaire
        if (!empty($this->fichier_chemin) && file_exists($this->fichier_chemin)) {
            @unlink($this->fichier_chemin);
        }
        
        // Supprimer l'entrée en base de données
        $stmt = self::$pdo->prepare("DELETE FROM documents WHERE id = :id");
        return $stmt->execute([':id' => $this->id]);
    }
    
    // Méthodes utilitaires
    
    // Formater la taille du fichier en Ko ou Mo
    public function formatFileSize() {
        if ($this->fichier_taille < 1024) {
            return $this->fichier_taille . ' o';
        } elseif ($this->fichier_taille < 1048576) {
            return round($this->fichier_taille / 1024, 2) . ' Ko';
        } else {
            return round($this->fichier_taille / 1048576, 2) . ' Mo';
        }
    }
    
    // Vérifier si le document est public
    public function estPublic() {
        return (bool)$this->est_public;
    }
    
    // Obtenir le statut formaté
    public function getStatutLibelle() {
        return self::$statuts[$this->statut] ?? 'Inconnu';
    }
    
    // Obtenir le semestre formaté
    public function getSemestreLibelle() {
        return self::$semestres[$this->semestre] ?? 'Inconnu';
    }
}

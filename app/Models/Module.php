<?php

namespace App\Models;

class Module {
    // Connexion à la base de données
    protected static $pdo;
    
    // Propriétés
    public $id;
    public $code;
    public $nom;
    public $description;
    public $niveau;
    public $semestre;
    public $est_actif;
    public $created_at;
    public $updated_at;
    
    // Initialiser la connexion à la base de données
    public static function init($pdo) {
        self::$pdo = $pdo;
    }
    
    // Récupérer tous les modules
    public static function all($actifsSeulement = true, $orderBy = 'nom ASC') {
        $sql = "SELECT * FROM modules";
        $params = [];
        
        if ($actifsSeulement) {
            $sql .= " WHERE est_actif = 1";
        }
        
        $sql .= " ORDER BY " . $orderBy;
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }
    
    // Récupérer un module par son ID
    public static function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM modules WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Récupérer un module par son code
    public static function findByCode($code) {
        $stmt = self::$pdo->prepare("SELECT * FROM modules WHERE code = :code");
        $stmt->execute([':code' => $code]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Créer un nouveau module
    public static function create($data) {
        $sql = "INSERT INTO modules (
                    code, nom, description, niveau, semestre, est_actif, 
                    created_at, updated_at
                ) VALUES (
                    :code, :nom, :description, :niveau, :semestre, :est_actif, 
                    NOW(), NOW()
                )";
                
        $stmt = self::$pdo->prepare($sql);
        $result = $stmt->execute([
            ':code' => $data['code'] ?? '',
            ':nom' => $data['nom'] ?? '',
            ':description' => $data['description'] ?? null,
            ':niveau' => $data['niveau'] ?? null,
            ':semestre' => $data['semestre'] ?? null,
            ':est_actif' => isset($data['est_actif']) ? (int)$data['est_actif'] : 1
        ]);
        
        if ($result) {
            return self::$pdo->lastInsertId();
        }
        
        return false;
    }
    
    // Mettre à jour un module
    public function update($data) {
        $sql = "UPDATE modules SET 
                code = :code,
                nom = :nom,
                description = :description,
                niveau = :niveau,
                semestre = :semestre,
                est_actif = :est_actif,
                updated_at = NOW()
                WHERE id = :id";
                
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $this->id,
            ':code' => $data['code'] ?? $this->code,
            ':nom' => $data['nom'] ?? $this->nom,
            ':description' => $data['description'] ?? $this->description,
            ':niveau' => $data['niveau'] ?? $this->niveau,
            ':semestre' => $data['semestre'] ?? $this->semestre,
            ':est_actif' => isset($data['est_actif']) ? (int)$data['est_actif'] : $this->est_actif
        ]);
    }
    
    // Supprimer un module
    public function delete() {
        // Vérifier d'abord si le module est utilisé
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE module_id = :id");
        $stmt->execute([':id' => $this->id]);
        $result = $stmt->fetch();
        
        if ($result->count > 0) {
            throw new \Exception("Impossible de supprimer ce module car il est utilisé par des documents.");
        }
        
        $stmt = self::$pdo->prepare("DELETE FROM modules WHERE id = :id");
        return $stmt->execute([':id' => $this->id]);
    }
    
    // Compter le nombre de documents par module
    public function countDocuments() {
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE module_id = :id");
        $stmt->execute([':id' => $this->id]);
        $result = $stmt->fetch();
        return $result->count;
    }
    
    // Récupérer les documents associés à ce module
    public function documents($limit = null, $offset = null) {
        $sql = "SELECT * FROM documents WHERE module_id = :module_id ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':module_id' => $this->id]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'App\\Models\\Document');
    }
}

<?php

namespace App\Models;

class TypeDocument {
    // Connexion à la base de données
    protected static $pdo;
    
    // Propriétés
    public $id;
    public $code;
    public $nom;
    public $description;
    public $est_actif = 1;
    public $created_at;
    public $updated_at;
    
    // Initialiser la connexion à la base de données
    public static function init($pdo) {
        self::$pdo = $pdo;
    }
    
    // Récupérer tous les types de documents actifs
    public static function all($actifsSeulement = true) {
        $sql = "SELECT * FROM types_documents";
        $params = [];
        
        if ($actifsSeulement) {
            $sql .= " WHERE est_actif = 1";
        }
        
        $sql .= " ORDER BY nom ASC";
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }
    
    // Récupérer un type de document par son ID
    public static function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM types_documents WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Créer un nouveau type de document
    public static function create($data) {
        $sql = "INSERT INTO types_documents (code, nom, description, est_actif, created_at, updated_at) 
                VALUES (:code, :nom, :description, :est_actif, NOW(), NOW())";
                
        $stmt = self::$pdo->prepare($sql);
        $result = $stmt->execute([
            ':code' => $data['code'] ?? strtoupper(substr($data['nom'] ?? 'AUTRE', 0, 10)),
            ':nom' => $data['nom'] ?? '',
            ':description' => $data['description'] ?? null,
            ':est_actif' => isset($data['est_actif']) ? (int)$data['est_actif'] : 1
        ]);
        
        if ($result) {
            return self::$pdo->lastInsertId();
        }
        
        return false;
    }
    
    // Mettre à jour un type de document
    public function update($data) {
        $sql = "UPDATE types_documents SET 
                nom = :nom,
                description = :description,
                est_actif = :est_actif,
                updated_at = NOW()
                WHERE id = :id";
                
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $this->id,
            ':nom' => $data['nom'] ?? $this->nom,
            ':description' => $data['description'] ?? $this->description,
            ':est_actif' => isset($data['est_actif']) ? (int)$data['est_actif'] : $this->est_actif
        ]);
    }
    
    // Supprimer un type de document
    public function delete() {
        // Vérifier d'abord si le type est utilisé
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE type_document_id = :id");
        $stmt->execute([':id' => $this->id]);
        $result = $stmt->fetch();
        
        if ($result->count > 0) {
            throw new \Exception("Impossible de supprimer ce type car il est utilisé par des documents.");
        }
        
        $stmt = self::$pdo->prepare("DELETE FROM types_documents WHERE id = :id");
        return $stmt->execute([':id' => $this->id]);
    }
    
    // Récupérer les types de documents formatés pour un select
    public static function getForSelect() {
        $types = self::all(true); // Récupère uniquement les types actifs
        $result = [];
        
        foreach ($types as $type) {
            $result[] = [
                'id' => $type->id,
                'nom' => $type->nom,
                'description' => $type->description
            ];
        }
        
        return $result;
    }
    
    // Compter le nombre de documents par type
    public function countDocuments() {
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE type_document_id = :id");
        $stmt->execute([':id' => $this->id]);
        $result = $stmt->fetch();
        return $result->count;
    }
}

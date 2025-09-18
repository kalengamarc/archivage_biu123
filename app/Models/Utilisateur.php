<?php

namespace App\Models;

class Utilisateur {
    // Connexion à la base de données
    protected static $pdo;
    
    // Rôles possibles
    const ROLE_ETUDIANT = 'etudiant';
    const ROLE_ENSEIGNANT = 'enseignant';
    const ROLE_ADMIN = 'admin';
    
    // Statuts possibles
    const STATUT_ACTIF = 'actif';
    const STATUT_INACTIF = 'inactif';
    const STATUT_BLOQUE = 'bloque';
    
    // Propriétés
    public $id;
    public $nom;
    public $prenom;
    public $email;
    public $mot_de_passe;
    public $role;
    public $matricule;
    public $telephone;
    public $date_naissance;
    public $adresse;
    public $photo;
    public $derniere_connexion;
    public $statut;
    public $email_verifie;
    public $remember_token;
    public $created_at;
    public $updated_at;
    
    // Initialiser la connexion à la base de données
    public static function init($pdo) {
        self::$pdo = $pdo;
    }
    
    // Récupérer tous les utilisateurs
    public static function all($conditions = [], $orderBy = 'nom ASC', $limit = null, $offset = null) {
        $where = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "$field = :$field";
                $params[":$field"] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $whereClauses);
        }
        
        $sql = "SELECT * FROM utilisateurs $where ORDER BY $orderBy";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }
    
    // Récupérer un utilisateur par son ID
    public static function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Récupérer un utilisateur par son email
    public static function findByEmail($email) {
        $stmt = self::$pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
    
    // Créer un nouvel utilisateur
    public static function create($data) {
        $sql = "INSERT INTO utilisateurs (
                    nom, prenom, email, mot_de_passe, role, matricule, telephone,
                    date_naissance, adresse, photo, statut, email_verifie, created_at, updated_at
                ) VALUES (
                    :nom, :prenom, :email, :mot_de_passe, :role, :matricule, :telephone,
                    :date_naissance, :adresse, :photo, :statut, :email_verifie, NOW(), NOW()
                )";
                
        $stmt = self::$pdo->prepare($sql);
        $result = $stmt->execute([
            ':nom' => $data['nom'] ?? '',
            ':prenom' => $data['prenom'] ?? '',
            ':email' => $data['email'] ?? '',
            ':mot_de_passe' => password_hash($data['mot_de_passe'] ?? '', PASSWORD_DEFAULT),
            ':role' => $data['role'] ?? self::ROLE_ETUDIANT,
            ':matricule' => $data['matricule'] ?? null,
            ':telephone' => $data['telephone'] ?? null,
            ':date_naissance' => $data['date_naissance'] ?? null,
            ':adresse' => $data['adresse'] ?? null,
            ':photo' => $data['photo'] ?? null,
            ':statut' => $data['statut'] ?? self::STATUT_ACTIF,
            ':email_verifie' => isset($data['email_verifie']) ? (int)$data['email_verifie'] : 0
        ]);
        
        if ($result) {
            return self::$pdo->lastInsertId();
        }
        
        return false;
    }
    
    // Mettre à jour un utilisateur
    public function update($data) {
        $updates = [
            'nom' => $data['nom'] ?? $this->nom,
            'prenom' => $data['prenom'] ?? $this->prenom,
            'email' => $data['email'] ?? $this->email,
            'role' => $data['role'] ?? $this->role,
            'matricule' => $data['matricule'] ?? $this->matricule,
            'telephone' => $data['telephone'] ?? $this->telephone,
            'date_naissance' => $data['date_naissance'] ?? $this->date_naissance,
            'adresse' => $data['adresse'] ?? $this->adresse,
            'statut' => $data['statut'] ?? $this->statut,
            'email_verifie' => isset($data['email_verifie']) ? (int)$data['email_verifie'] : $this->email_verifie,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Mise à jour du mot de passe si fourni
        if (!empty($data['mot_de_passe'])) {
            $updates['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        }
        
        // Mise à jour de la photo si fournie
        if (isset($data['photo'])) {
            $updates['photo'] = $data['photo'];
        }
        
        $setParts = [];
        $params = [':id' => $this->id];
        
        foreach ($updates as $key => $value) {
            $param = ":$key";
            $setParts[] = "$key = $param";
            $params[$param] = $value;
        }
        
        $sql = "UPDATE utilisateurs SET " . implode(', ', $setParts) . " WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Supprimer un utilisateur
    public function delete() {
        // Vérifier d'abord si l'utilisateur a des documents
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE utilisateur_id = :id");
        $stmt->execute([':id' => $this->id]);
        $result = $stmt->fetch();
        
        if ($result->count > 0) {
            throw new \Exception("Impossible de supprimer cet utilisateur car il a des documents associés.");
        }
        
        // Supprimer la photo de profil si elle existe
        if (!empty($this->photo) && file_exists($this->photo)) {
            @unlink($this->photo);
        }
        
        $stmt = self::$pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        return $stmt->execute([':id' => $this->id]);
    }
    
    // Vérifier le mot de passe
    public function verifierMotDePasse($password) {
        return password_verify($password, $this->mot_de_passe);
    }
    
    // Mettre à jour la date de dernière connexion
    public function updateLastLogin() {
        $sql = "UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([':id' => $this->id]);
    }
    
    // Vérifier si l'utilisateur est administrateur
    public function estAdmin() {
        return $this->role === self::ROLE_ADMIN;
    }
    
    // Vérifier si l'utilisateur est un enseignant
    public function estEnseignant() {
        return $this->role === self::ROLE_ENSEIGNANT;
    }
    
    // Vérifier si l'utilisateur est un étudiant
    public function estEtudiant() {
        return $this->role === self::ROLE_ETUDIANT;
    }
    
    // Vérifier si le compte est actif
    public function estActif() {
        return $this->statut === self::STATUT_ACTIF;
    }
    
    // Obtenir le nom complet
    public function getNomComplet() {
        return trim($this->prenom . ' ' . $this->nom);
    }
    
    // Récupérer les documents de l'utilisateur
    public function getDocuments($limit = null, $offset = null) {
        $sql = "SELECT * FROM documents WHERE utilisateur_id = :utilisateur_id ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }
        
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':utilisateur_id' => $this->id]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'App\\Models\\Document');
    }
    
    // Compter le nombre de documents de l'utilisateur
    public function countDocuments() {
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM documents WHERE utilisateur_id = :utilisateur_id");
        $stmt->execute([':utilisateur_id' => $this->id]);
        $result = $stmt->fetch();
        return $result->count;
    }
}

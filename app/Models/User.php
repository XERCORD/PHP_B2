<?php
/**
 * Modèle User - Gestion des utilisateurs
 */
class User extends Model {
    protected $table = 'users';
    
    /**
     * Trouve un utilisateur par email
     */
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un nouvel utilisateur
     */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (email, password, nom, prenom, role, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['email'],
            $data['password'],
            $data['nom'],
            $data['prenom'],
            $data['role'] ?? ROLE_USER
        ]);
    }
    
    /**
     * Met à jour un utilisateur
     */
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nom = ?, prenom = ?, email = ?";
        $params = [$data['nom'], $data['prenom'], $data['email']];
        
        if (!empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = $data['password'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Met à jour le token "remember me"
     */
    public function updateRememberToken($id, $token) {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET remember_token = ? WHERE id = ?");
        return $stmt->execute([$token, $id]);
    }
    
    /**
     * Trouve un utilisateur par token "remember me"
     */
    public function findByRememberToken($token) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE remember_token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
}

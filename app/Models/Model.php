<?php
/**
 * Classe de base pour tous les modèles
 */
abstract class Model {
    protected $pdo;
    protected $table;
    
    public function __construct() {
        $this->pdo = getDB();
    }
    
    /**
     * Trouve un enregistrement par ID
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Récupère tous les enregistrements
     */
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
    
    /**
     * Supprime un enregistrement par ID
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

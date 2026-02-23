<?php
/**
 * Modèle Film - Gestion des films
 */
class Film extends Model {
    protected $table = 'films';
    
    /**
     * Récupère les films actuellement à l'affiche
     */
    public function getCurrentFilms() {
        $stmt = $this->pdo->query("
            SELECT * FROM {$this->table} 
            WHERE date_sortie <= CURDATE() 
            ORDER BY date_sortie DESC
        ");
        return $stmt->fetchAll();
    }
    
    /**
     * Crée un nouveau film
     */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (titre, description, duree, image, date_sortie, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['titre'],
            $data['description'],
            $data['duree'],
            $data['image'] ?? null,
            $data['date_sortie']
        ]);
    }
    
    /**
     * Met à jour un film
     */
    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table} 
            SET titre = ?, description = ?, duree = ?, image = ?, date_sortie = ? 
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['titre'],
            $data['description'],
            $data['duree'],
            $data['image'] ?? null,
            $data['date_sortie'],
            $id
        ]);
    }
}

<?php
/**
 * Modèle Place - Gestion des places (bonus)
 */
class Place extends Model {
    protected $table = 'places';
    
    /**
     * Récupère les places d'une salle
     */
    public function getBySalleId($salle_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE salle_id = ? ORDER BY numero_rangee, numero_place");
        $stmt->execute([$salle_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifie si une place est disponible pour une séance
     */
    public function isAvailable($place_id, $seance_id) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reservation_places rp
            JOIN reservations r ON rp.reservation_id = r.id
            WHERE rp.place_id = ? AND r.seance_id = ? AND r.statut = 'confirmee'
        ");
        $stmt->execute([$place_id, $seance_id]);
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
}

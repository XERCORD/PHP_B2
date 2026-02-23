<?php

class Reservation extends Model {
    protected $table = 'reservations';

    public function getByUserId($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, f.titre AS film_titre, s.date_heure, s.prix, sa.nom AS salle_nom
            FROM {$this->table} r
            JOIN seances s ON r.seance_id = s.id
            JOIN films f ON s.film_id = f.id
            JOIN salles sa ON s.salle_id = sa.id
            WHERE r.user_id = ?
            ORDER BY r.date_reservation DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (user_id, seance_id, nombre_places, date_reservation, statut)
            VALUES (?, ?, ?, NOW(), ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['seance_id'],
            $data['nombre_places'],
            $data['statut'] ?? 'confirmee',
        ]);
    }

    public function updateStatut($id, $statut) {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET statut = ? WHERE id = ?");
        return $stmt->execute([$statut, $id]);
    }

    public function getAllWithDetails() {
        $stmt = $this->pdo->query("
            SELECT r.*, u.email, u.nom AS user_nom, u.prenom AS user_prenom,
                   f.titre AS film_titre, s.date_heure, s.prix, sa.nom AS salle_nom
            FROM {$this->table} r
            JOIN users u ON r.user_id = u.id
            JOIN seances s ON r.seance_id = s.id
            JOIN films f ON s.film_id = f.id
            JOIN salles sa ON s.salle_id = sa.id
            ORDER BY r.date_reservation DESC
        ");
        return $stmt->fetchAll();
    }
}

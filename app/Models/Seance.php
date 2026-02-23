<?php

class Seance extends Model {
    protected $table = 'seances';

    public function getByFilmId($film_id) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, sa.nom AS salle_nom, sa.capacite
            FROM {$this->table} s
            JOIN salles sa ON s.salle_id = sa.id
            WHERE s.film_id = ? AND s.date_heure > NOW()
            ORDER BY s.date_heure ASC
        ");
        $stmt->execute([$film_id]);
        return $stmt->fetchAll();
    }

    public function getAllWithDetails() {
        $stmt = $this->pdo->query("
            SELECT s.*, f.titre AS film_titre, sa.nom AS salle_nom
            FROM {$this->table} s
            JOIN films f ON s.film_id = f.id
            JOIN salles sa ON s.salle_id = sa.id
            ORDER BY s.date_heure DESC
        ");
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (film_id, salle_id, date_heure, prix, places_disponibles)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['film_id'],
            $data['salle_id'],
            $data['date_heure'],
            $data['prix'],
            $data['places_disponibles'],
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table}
            SET film_id = ?, salle_id = ?, date_heure = ?, prix = ?, places_disponibles = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['film_id'],
            $data['salle_id'],
            $data['date_heure'],
            $data['prix'],
            $data['places_disponibles'],
            $id,
        ]);
    }

    public function updatePlacesDisponibles($id, $nombre) {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table}
            SET places_disponibles = places_disponibles - ?
            WHERE id = ? AND places_disponibles >= ?
        ");
        return $stmt->execute([$nombre, $id, $nombre]);
    }

    public function restorePlacesDisponibles($id, $nombre) {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table}
            SET places_disponibles = places_disponibles + ?
            WHERE id = ?
        ");
        return $stmt->execute([$nombre, $id]);
    }
}

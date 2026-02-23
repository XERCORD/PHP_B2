<?php

class SeanceController {
    private $seanceModel;

    public function __construct() {
        $this->seanceModel = new Seance();
    }

    public function show() {
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            flash('error', 'Séance introuvable.');
            redirect('films');
        }

        $seance = $this->seanceModel->findById($id);

        if (!$seance) {
            flash('error', 'Séance introuvable.');
            redirect('films');
        }

        $filmModel = new Film();
        $film = $filmModel->findById($seance['film_id']);

        $salleModel = new Salle();
        $salle = $salleModel->findById($seance['salle_id']);

        require VIEWS_PATH . '/seances/show.php';
    }
}

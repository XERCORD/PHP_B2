<?php

class FilmController {
    private $filmModel;

    public function __construct() {
        $this->filmModel = new Film();
    }

    public function index() {
        $films = $this->filmModel->getCurrentFilms();
        require VIEWS_PATH . '/films/index.php';
    }

    public function show() {
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            flash('error', 'Film introuvable.');
            redirect('films');
        }

        $film = $this->filmModel->findById($id);

        if (!$film) {
            flash('error', 'Film introuvable.');
            redirect('films');
        }

        $seanceModel = new Seance();
        $seances = $seanceModel->getByFilmId($id);

        require VIEWS_PATH . '/films/show.php';
    }
}

<?php

class AdminController {
    private $filmModel;
    private $seanceModel;
    private $reservationModel;
    private $userModel;
    private $salleModel;

    public function __construct() {
        requireAdmin();
        $this->filmModel        = new Film();
        $this->seanceModel      = new Seance();
        $this->reservationModel = new Reservation();
        $this->userModel        = new User();
        $this->salleModel       = new Salle();
    }

    public function index() {
        $nbFilms        = count($this->filmModel->getAll());
        $nbSeances      = count($this->seanceModel->getAll());
        $nbReservations = count($this->reservationModel->getAllWithDetails());
        $nbUsers        = count($this->userModel->getAll());
        require VIEWS_PATH . '/admin/index.php';
    }

    // ===================== FILMS =====================

    public function films() {
        $films = $this->filmModel->getAll();
        require VIEWS_PATH . '/admin/films/index.php';
    }

    public function createFilm() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/films/create');

            $data = [
                'titre'       => sanitize($_POST['titre'] ?? ''),
                'description' => sanitize($_POST['description'] ?? ''),
                'duree'       => intval($_POST['duree'] ?? 0),
                'date_sortie' => $_POST['date_sortie'] ?? '',
                'image'       => sanitize($_POST['image'] ?? ''),
            ];

            if (empty($data['titre']) || empty($data['description']) || $data['duree'] <= 0 || empty($data['date_sortie'])) {
                flash('error', 'Tous les champs obligatoires doivent être remplis.');
                require VIEWS_PATH . '/admin/films/create.php';
                return;
            }

            if ($this->filmModel->create($data)) {
                flash('success', 'Film "' . e($data['titre']) . '" créé avec succès.');
                redirect('admin/films');
            } else {
                flash('error', 'Erreur lors de la création du film.');
                require VIEWS_PATH . '/admin/films/create.php';
            }
        } else {
            require VIEWS_PATH . '/admin/films/create.php';
        }
    }

    public function editFilm() {
        $id = intval($_GET['id'] ?? 0);
        $film = $this->filmModel->findById($id);

        if (!$film) {
            flash('error', 'Film introuvable.');
            redirect('admin/films');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/films/edit?id=' . $id);

            $data = [
                'titre'       => sanitize($_POST['titre'] ?? ''),
                'description' => sanitize($_POST['description'] ?? ''),
                'duree'       => intval($_POST['duree'] ?? 0),
                'date_sortie' => $_POST['date_sortie'] ?? '',
                'image'       => sanitize($_POST['image'] ?? ''),
            ];

            if (empty($data['titre']) || empty($data['description']) || $data['duree'] <= 0 || empty($data['date_sortie'])) {
                flash('error', 'Tous les champs obligatoires doivent être remplis.');
                require VIEWS_PATH . '/admin/films/edit.php';
                return;
            }

            if ($this->filmModel->update($id, $data)) {
                flash('success', 'Film modifié avec succès.');
                redirect('admin/films');
            } else {
                flash('error', 'Erreur lors de la modification.');
                require VIEWS_PATH . '/admin/films/edit.php';
            }
        } else {
            require VIEWS_PATH . '/admin/films/edit.php';
        }
    }

    public function deleteFilm() {
        $id = intval($_GET['id'] ?? 0);
        $film = $this->filmModel->findById($id);

        if (!$film) {
            flash('error', 'Film introuvable.');
            redirect('admin/films');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/films');

            if ($this->filmModel->delete($id)) {
                flash('success', 'Film supprimé avec succès.');
            } else {
                flash('error', 'Erreur lors de la suppression.');
            }
            redirect('admin/films');
        } else {
            require VIEWS_PATH . '/admin/films/delete.php';
        }
    }

    // ===================== SÉANCES =====================

    public function seances() {
        $seances = $this->seanceModel->getAllWithDetails();
        require VIEWS_PATH . '/admin/seances/index.php';
    }

    public function createSeance() {
        $films  = $this->filmModel->getAll();
        $salles = $this->salleModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/seances/create');

            $data = [
                'film_id'             => intval($_POST['film_id'] ?? 0),
                'salle_id'            => intval($_POST['salle_id'] ?? 0),
                'date_heure'          => $_POST['date_heure'] ?? '',
                'prix'                => floatval($_POST['prix'] ?? 0),
                'places_disponibles'  => intval($_POST['places_disponibles'] ?? 0),
            ];

            if (!$data['film_id'] || !$data['salle_id'] || empty($data['date_heure']) || $data['prix'] <= 0 || $data['places_disponibles'] <= 0) {
                flash('error', 'Tous les champs sont obligatoires et doivent être valides.');
                require VIEWS_PATH . '/admin/seances/create.php';
                return;
            }

            if ($this->seanceModel->create($data)) {
                flash('success', 'Séance créée avec succès.');
                redirect('admin/seances');
            } else {
                flash('error', 'Erreur lors de la création.');
                require VIEWS_PATH . '/admin/seances/create.php';
            }
        } else {
            require VIEWS_PATH . '/admin/seances/create.php';
        }
    }

    public function editSeance() {
        $id = intval($_GET['id'] ?? 0);
        $seance = $this->seanceModel->findById($id);

        if (!$seance) {
            flash('error', 'Séance introuvable.');
            redirect('admin/seances');
        }

        $films  = $this->filmModel->getAll();
        $salles = $this->salleModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/seances/edit?id=' . $id);

            $data = [
                'film_id'             => intval($_POST['film_id'] ?? 0),
                'salle_id'            => intval($_POST['salle_id'] ?? 0),
                'date_heure'          => $_POST['date_heure'] ?? '',
                'prix'                => floatval($_POST['prix'] ?? 0),
                'places_disponibles'  => intval($_POST['places_disponibles'] ?? 0),
            ];

            if ($this->seanceModel->update($id, $data)) {
                flash('success', 'Séance modifiée avec succès.');
                redirect('admin/seances');
            } else {
                flash('error', 'Erreur lors de la modification.');
                require VIEWS_PATH . '/admin/seances/edit.php';
            }
        } else {
            require VIEWS_PATH . '/admin/seances/edit.php';
        }
    }

    public function deleteSeance() {
        $id = intval($_GET['id'] ?? 0);
        $seance = $this->seanceModel->findById($id);

        if (!$seance) {
            flash('error', 'Séance introuvable.');
            redirect('admin/seances');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/seances');

            if ($this->seanceModel->delete($id)) {
                flash('success', 'Séance supprimée.');
            } else {
                flash('error', 'Erreur lors de la suppression.');
            }
            redirect('admin/seances');
        } else {
            require VIEWS_PATH . '/admin/seances/delete.php';
        }
    }

    // ===================== RÉSERVATIONS =====================

    public function reservations() {
        $reservations = $this->reservationModel->getAllWithDetails();
        require VIEWS_PATH . '/admin/reservations/index.php';
    }

    public function deleteReservation() {
        $id = intval($_GET['id'] ?? 0);
        $reservation = $this->reservationModel->findById($id);

        if (!$reservation) {
            flash('error', 'Réservation introuvable.');
            redirect('admin/reservations');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/reservations');

            // Remettre les places si la réservation était confirmée
            if ($reservation['statut'] === 'confirmee') {
                $this->seanceModel->restorePlacesDisponibles($reservation['seance_id'], $reservation['nombre_places']);
            }

            if ($this->reservationModel->delete($id)) {
                flash('success', 'Réservation supprimée.');
            } else {
                flash('error', 'Erreur lors de la suppression.');
            }
            redirect('admin/reservations');
        } else {
            require VIEWS_PATH . '/admin/reservations/delete.php';
        }
    }

    // ===================== UTILISATEURS =====================

    public function users() {
        $users = $this->userModel->getAll();
        require VIEWS_PATH . '/admin/users/index.php';
    }

    public function deleteUser() {
        $id = intval($_GET['id'] ?? 0);

        if ($id == getUserId()) {
            flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            redirect('admin/users');
        }

        $user = $this->userModel->findById($id);

        if (!$user) {
            flash('error', 'Utilisateur introuvable.');
            redirect('admin/users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('admin/users');

            if ($this->userModel->delete($id)) {
                flash('success', 'Utilisateur supprimé.');
            } else {
                flash('error', 'Erreur lors de la suppression.');
            }
            redirect('admin/users');
        } else {
            require VIEWS_PATH . '/admin/users/delete.php';
        }
    }
}

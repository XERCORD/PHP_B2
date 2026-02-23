<?php

class ReservationController {
    private $reservationModel;
    private $seanceModel;

    public function __construct() {
        requireLogin();
        $this->reservationModel = new Reservation();
        $this->seanceModel = new Seance();
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('films');
        }

        checkCSRF('films');

        $seance_id     = intval($_POST['seance_id'] ?? 0);
        $nombre_places = intval($_POST['nombre_places'] ?? 0);

        if (!$seance_id || $nombre_places <= 0) {
            flash('error', 'Données de réservation invalides.');
            redirect('films');
        }

        $seance = $this->seanceModel->findById($seance_id);

        if (!$seance) {
            flash('error', 'Séance introuvable.');
            redirect('films');
        }

        if ($nombre_places > 10) {
            flash('error', 'Vous ne pouvez pas réserver plus de 10 places à la fois.');
            redirect('seance/' . $seance_id);
        }

        if ($seance['places_disponibles'] < $nombre_places) {
            flash('error', 'Il ne reste que ' . $seance['places_disponibles'] . ' place(s) disponible(s).');
            redirect('seance/' . $seance_id);
        }

        $data = [
            'user_id'        => getUserId(),
            'seance_id'      => $seance_id,
            'nombre_places'  => $nombre_places,
            'statut'         => 'confirmee',
        ];

        try {
            $pdo = getDB();
            $pdo->beginTransaction();

            $this->reservationModel->create($data);
            $this->seanceModel->updatePlacesDisponibles($seance_id, $nombre_places);

            $pdo->commit();

            flash('success', 'Réservation confirmée ! ' . $nombre_places . ' place(s) réservée(s).');
            redirect('mes-reservations');
        } catch (Exception $ex) {
            $pdo->rollBack();
            flash('error', 'Erreur lors de la réservation. Veuillez réessayer.');
            redirect('seance/' . $seance_id);
        }
    }

    public function index() {
        $reservations = $this->reservationModel->getByUserId(getUserId());
        require VIEWS_PATH . '/reservations/index.php';
    }

    public function show() {
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            redirect('mes-reservations');
        }

        $reservation = $this->reservationModel->findById($id);

        if (!$reservation || $reservation['user_id'] != getUserId()) {
            flash('error', 'Réservation introuvable.');
            redirect('mes-reservations');
        }

        $seance = $this->seanceModel->findById($reservation['seance_id']);
        $filmModel = new Film();
        $film = $filmModel->findById($seance['film_id']);

        require VIEWS_PATH . '/reservations/show.php';
    }

    public function cancel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mes-reservations');
        }

        checkCSRF('mes-reservations');

        $id = intval($_POST['reservation_id'] ?? 0);
        $reservation = $this->reservationModel->findById($id);

        if (!$reservation || $reservation['user_id'] != getUserId()) {
            flash('error', 'Réservation introuvable.');
            redirect('mes-reservations');
        }

        if ($reservation['statut'] === 'annulee') {
            flash('error', 'Cette réservation est déjà annulée.');
            redirect('mes-reservations');
        }

        // Remettre les places disponibles
        $this->seanceModel->restorePlacesDisponibles($reservation['seance_id'], $reservation['nombre_places']);
        $this->reservationModel->updateStatut($id, 'annulee');

        flash('success', 'Réservation annulée avec succès.');
        redirect('mes-reservations');
    }
}

<?php
$page_title = 'Administration';
ob_start();
?>

<h2>Tableau de bord - Administration</h2>

<div class="grid">
    <div class="card">
        <h3>Films</h3>
        <p style="font-size:2rem; font-weight:bold;"><?= $nbFilms ?></p>
        <a href="<?= APP_URL ?>/admin/films" class="btn btn-primary">Gérer les films</a>
    </div>

    <div class="card">
        <h3>Séances</h3>
        <p style="font-size:2rem; font-weight:bold;"><?= $nbSeances ?></p>
        <a href="<?= APP_URL ?>/admin/seances" class="btn btn-primary">Gérer les séances</a>
    </div>

    <div class="card">
        <h3>Réservations</h3>
        <p style="font-size:2rem; font-weight:bold;"><?= $nbReservations ?></p>
        <a href="<?= APP_URL ?>/admin/reservations" class="btn btn-primary">Gérer les réservations</a>
    </div>

    <div class="card">
        <h3>Utilisateurs</h3>
        <p style="font-size:2rem; font-weight:bold;"><?= $nbUsers ?></p>
        <a href="<?= APP_URL ?>/admin/users" class="btn btn-primary">Gérer les utilisateurs</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

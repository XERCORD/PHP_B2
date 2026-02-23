<?php
$page_title = 'Admin - Supprimer une réservation';
ob_start();
?>

<div class="card" style="max-width:500px; margin:0 auto;">
    <h2>Supprimer la réservation #<?= e($reservation['id']) ?></h2>
    <p style="color:red; margin-bottom:1rem;">
        Êtes-vous sûr de vouloir supprimer cette réservation ? Les places seront remises en vente.
    </p>
    <form method="POST" action="<?= APP_URL ?>/admin/reservations/delete?id=<?= $reservation['id'] ?>">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
        <a href="<?= APP_URL ?>/admin/reservations" class="btn">Annuler</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

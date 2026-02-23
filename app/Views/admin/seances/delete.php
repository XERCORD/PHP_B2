<?php
$page_title = 'Admin - Supprimer une séance';
ob_start();
?>

<div class="card" style="max-width:500px; margin:0 auto;">
    <h2>Supprimer une séance</h2>
    <p style="color:red; margin-bottom:1rem;">
        Êtes-vous sûr de vouloir supprimer la séance du <strong><?= formatDateTime($seance['date_heure']) ?></strong> ?
    </p>
    <form method="POST" action="<?= APP_URL ?>/admin/seances/delete?id=<?= $seance['id'] ?>">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
        <a href="<?= APP_URL ?>/admin/seances" class="btn">Annuler</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

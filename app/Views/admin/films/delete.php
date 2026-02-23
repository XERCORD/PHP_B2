<?php
$page_title = 'Admin - Supprimer un film';
ob_start();
?>

<div class="card" style="max-width:500px; margin:0 auto;">
    <h2>Supprimer un film</h2>
    <p style="color:red; margin-bottom:1rem;">
        Êtes-vous sûr de vouloir supprimer le film <strong>"<?= e($film['titre']) ?>"</strong> ?
        Toutes les séances et réservations associées seront également supprimées.
    </p>
    <form method="POST" action="<?= APP_URL ?>/admin/films/delete?id=<?= $film['id'] ?>">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
        <a href="<?= APP_URL ?>/admin/films" class="btn">Annuler</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

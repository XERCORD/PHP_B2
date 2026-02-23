<?php
$page_title = 'Supprimer mon compte';
ob_start();
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2>Supprimer mon compte</h2>
    <p style="color: red; margin-bottom: 1rem;">
        <strong>Attention :</strong> Cette action est irréversible. Toutes vos réservations seront supprimées.
    </p>

    <form method="POST" action="<?= APP_URL ?>/profile/delete">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous vraiment sûr ?');">Confirmer la suppression</button>
        <a href="<?= APP_URL ?>/profile" class="btn">Annuler</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

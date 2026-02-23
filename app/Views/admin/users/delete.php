<?php
$page_title = 'Admin - Supprimer un utilisateur';
ob_start();
?>

<div class="card" style="max-width:500px; margin:0 auto;">
    <h2>Supprimer un utilisateur</h2>
    <p style="color:red; margin-bottom:1rem;">
        Êtes-vous sûr de vouloir supprimer l'utilisateur
        <strong><?= e($user['prenom']) ?> <?= e($user['nom']) ?></strong> (<?= e($user['email']) ?>) ?
        Ses réservations seront également supprimées.
    </p>
    <form method="POST" action="<?= APP_URL ?>/admin/users/delete?id=<?= $user['id'] ?>">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
        <a href="<?= APP_URL ?>/admin/users" class="btn">Annuler</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

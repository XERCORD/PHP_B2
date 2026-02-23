<?php
$page_title = 'Mon Profil';
ob_start();
?>

<h2>Mon Profil</h2>

<div class="card" style="max-width: 600px;">
    <p><strong>Nom :</strong> <?= e($user['nom']) ?></p>
    <p><strong>Prénom :</strong> <?= e($user['prenom']) ?></p>
    <p><strong>Email :</strong> <?= e($user['email']) ?></p>
    <p><strong>Rôle :</strong> <?= $user['role'] === 'admin' ? 'Administrateur' : 'Utilisateur' ?></p>
    <p><strong>Inscrit le :</strong> <?= formatDateTime($user['created_at']) ?></p>

    <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
        <a href="<?= APP_URL ?>/profile/edit" class="btn btn-primary">Modifier mon profil</a>
        <a href="<?= APP_URL ?>/profile/delete" class="btn btn-danger">Supprimer mon compte</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

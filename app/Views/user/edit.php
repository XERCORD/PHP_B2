<?php
$page_title = 'Modifier mon profil';
ob_start();
?>

<a href="<?= APP_URL ?>/profile" class="btn" style="margin-bottom:1rem;">&larr; Retour au profil</a>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2>Modifier mon profil</h2>
    <form method="POST" action="<?= APP_URL ?>/profile/edit">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= e($user['prenom']) ?>" required>
        </div>

        <div class="form-group">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= e($user['nom']) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" id="password" name="password" minlength="6">
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirmer le nouveau mot de passe</label>
            <input type="password" id="password_confirm" name="password_confirm" minlength="6">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

<?php
$page_title = 'Inscription';
ob_start();
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2>Inscription</h2>
    <form method="POST" action="<?= APP_URL ?>/register">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= old('prenom') ?>" required>
        </div>

        <div class="form-group">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= old('nom') ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe * (6 caractères minimum)</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirmer le mot de passe *</label>
            <input type="password" id="password_confirm" name="password_confirm" required minlength="6">
        </div>

        <button type="submit" class="btn btn-primary">S'inscrire</button>
        <p style="margin-top: 1rem;">
            Déjà un compte ? <a href="<?= APP_URL ?>/login">Connectez-vous</a>
        </p>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

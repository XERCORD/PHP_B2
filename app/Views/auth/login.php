<?php
$page_title = 'Connexion';
ob_start();
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2>Connexion</h2>
    <form method="POST" action="<?= APP_URL ?>/login">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input type="checkbox" name="remember" value="1"> Se souvenir de moi
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>
        <p style="margin-top: 1rem;">
            Pas encore de compte ? <a href="<?= APP_URL ?>/register">Inscrivez-vous</a>
        </p>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

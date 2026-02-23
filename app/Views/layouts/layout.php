<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Cinema Reservation') ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/public/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="nav-container">
                <a href="<?= APP_URL ?>/films" class="logo">CinéRésa</a>
                <ul>
                    <li><a href="<?= APP_URL ?>/films">Films</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= APP_URL ?>/mes-reservations">Mes Réservations</a></li>
                        <li><a href="<?= APP_URL ?>/profile"><?= e($_SESSION['user_prenom'] ?? 'Profil') ?></a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="<?= APP_URL ?>/admin" class="btn-admin">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="<?= APP_URL ?>/logout">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="<?= APP_URL ?>/login">Connexion</a></li>
                        <li><a href="<?= APP_URL ?>/register">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php $success = getFlash('success'); ?>
        <?php $error = getFlash('error'); ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> CinéRésa - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>

<?php
$page_title = 'Page non trouvée';
ob_start();
?>

<div class="card" style="text-align:center; padding:3rem;">
    <h1 style="font-size:3rem; color:#999;">404</h1>
    <p style="font-size:1.2rem; margin:1rem 0;">La page que vous recherchez n'existe pas.</p>
    <a href="<?= APP_URL ?>/films" class="btn btn-primary">Retour à l'accueil</a>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

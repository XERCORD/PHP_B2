<?php
$page_title = 'Films à l\'affiche';
ob_start();
?>

<h2>Films à l'affiche</h2>

<?php if (empty($films)): ?>
    <div class="card">
        <p>Aucun film à l'affiche pour le moment.</p>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($films as $film): ?>
            <div class="card">
                <?php if (!empty($film['image'])): ?>
                    <img src="<?= e($film['image']) ?>" alt="<?= e($film['titre']) ?>" style="width:100%; max-height:200px; object-fit:cover; margin-bottom:1rem; border-radius:4px;">
                <?php endif; ?>
                <h3><?= e($film['titre']) ?></h3>
                <p><strong>Durée :</strong> <?= e($film['duree']) ?> min</p>
                <p><strong>Sortie :</strong> <?= formatDate($film['date_sortie']) ?></p>
                <p style="margin: 0.5rem 0;"><?= e(mb_substr($film['description'], 0, 120)) ?>...</p>
                <a href="<?= APP_URL ?>/film/<?= $film['id'] ?>" class="btn btn-primary" style="margin-top:0.5rem;">Voir les séances</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

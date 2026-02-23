<?php
$page_title = 'Admin - Modifier un film';
ob_start();
?>

<a href="<?= APP_URL ?>/admin/films" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card" style="max-width:600px;">
    <h2>Modifier : <?= e($film['titre']) ?></h2>
    <form method="POST" action="<?= APP_URL ?>/admin/films/edit?id=<?= $film['id'] ?>">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" value="<?= e($film['titre']) ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required><?= e($film['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="duree">Durée (minutes) *</label>
            <input type="number" id="duree" name="duree" value="<?= e($film['duree']) ?>" required min="1">
        </div>

        <div class="form-group">
            <label for="date_sortie">Date de sortie *</label>
            <input type="date" id="date_sortie" name="date_sortie" value="<?= e($film['date_sortie']) ?>" required>
        </div>

        <div class="form-group">
            <label for="image">URL de l'image</label>
            <input type="url" id="image" name="image" value="<?= e($film['image'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

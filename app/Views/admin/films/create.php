<?php
$page_title = 'Admin - Ajouter un film';
ob_start();
?>

<a href="<?= APP_URL ?>/admin/films" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card" style="max-width:600px;">
    <h2>Ajouter un film</h2>
    <form method="POST" action="<?= APP_URL ?>/admin/films/create">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" value="<?= old('titre') ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required><?= old('description') ?></textarea>
        </div>

        <div class="form-group">
            <label for="duree">Durée (minutes) *</label>
            <input type="number" id="duree" name="duree" value="<?= old('duree') ?>" required min="1">
        </div>

        <div class="form-group">
            <label for="date_sortie">Date de sortie *</label>
            <input type="date" id="date_sortie" name="date_sortie" value="<?= old('date_sortie') ?>" required>
        </div>

        <div class="form-group">
            <label for="image">URL de l'image (optionnel)</label>
            <input type="url" id="image" name="image" value="<?= old('image') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Créer le film</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

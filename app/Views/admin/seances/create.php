<?php
$page_title = 'Admin - Ajouter une séance';
ob_start();
?>

<a href="<?= APP_URL ?>/admin/seances" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card" style="max-width:600px;">
    <h2>Ajouter une séance</h2>
    <form method="POST" action="<?= APP_URL ?>/admin/seances/create">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="film_id">Film *</label>
            <select id="film_id" name="film_id" required>
                <option value="">-- Sélectionner un film --</option>
                <?php foreach ($films as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= e($f['titre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="salle_id">Salle *</label>
            <select id="salle_id" name="salle_id" required>
                <option value="">-- Sélectionner une salle --</option>
                <?php foreach ($salles as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= e($s['nom']) ?> (<?= e($s['capacite']) ?> places)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="date_heure">Date et heure *</label>
            <input type="datetime-local" id="date_heure" name="date_heure" required>
        </div>

        <div class="form-group">
            <label for="prix">Prix (&euro;) *</label>
            <input type="number" id="prix" name="prix" step="0.01" required min="0.01">
        </div>

        <div class="form-group">
            <label for="places_disponibles">Places disponibles *</label>
            <input type="number" id="places_disponibles" name="places_disponibles" required min="1">
        </div>

        <button type="submit" class="btn btn-primary">Créer la séance</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

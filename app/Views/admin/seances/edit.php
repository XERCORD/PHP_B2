<?php
$page_title = 'Admin - Modifier une séance';
ob_start();
?>

<a href="<?= APP_URL ?>/admin/seances" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card" style="max-width:600px;">
    <h2>Modifier la séance #<?= e($seance['id']) ?></h2>
    <form method="POST" action="<?= APP_URL ?>/admin/seances/edit?id=<?= $seance['id'] ?>">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="film_id">Film *</label>
            <select id="film_id" name="film_id" required>
                <?php foreach ($films as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $f['id'] == $seance['film_id'] ? 'selected' : '' ?>>
                        <?= e($f['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="salle_id">Salle *</label>
            <select id="salle_id" name="salle_id" required>
                <?php foreach ($salles as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $seance['salle_id'] ? 'selected' : '' ?>>
                        <?= e($s['nom']) ?> (<?= e($s['capacite']) ?> places)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="date_heure">Date et heure *</label>
            <input type="datetime-local" id="date_heure" name="date_heure" value="<?= date('Y-m-d\TH:i', strtotime($seance['date_heure'])) ?>" required>
        </div>

        <div class="form-group">
            <label for="prix">Prix (&euro;) *</label>
            <input type="number" id="prix" name="prix" step="0.01" value="<?= e($seance['prix']) ?>" required min="0.01">
        </div>

        <div class="form-group">
            <label for="places_disponibles">Places disponibles *</label>
            <input type="number" id="places_disponibles" name="places_disponibles" value="<?= e($seance['places_disponibles']) ?>" required min="0">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

<?php
$page_title = 'Réservation - ' . e($film['titre']);
ob_start();
?>

<a href="<?= APP_URL ?>/film/<?= $film['id'] ?>" class="btn" style="margin-bottom:1rem;">&larr; Retour au film</a>

<div class="card">
    <h2>Réserver : <?= e($film['titre']) ?></h2>
    <p><strong>Date et heure :</strong> <?= formatDateTime($seance['date_heure']) ?></p>
    <p><strong>Salle :</strong> <?= e($salle['nom']) ?> (<?= e($salle['capacite']) ?> places)</p>
    <p><strong>Places disponibles :</strong> <?= e($seance['places_disponibles']) ?></p>
    <p><strong>Prix par place :</strong> <?= number_format($seance['prix'], 2) ?> &euro;</p>

    <?php if (!isLoggedIn()): ?>
        <div class="alert alert-error" style="margin-top:1rem;">
            Vous devez être <a href="<?= APP_URL ?>/login">connecté</a> pour effectuer une réservation.
        </div>
    <?php elseif ($seance['places_disponibles'] <= 0): ?>
        <div class="alert alert-error" style="margin-top:1rem;">
            Plus aucune place disponible pour cette séance.
        </div>
    <?php else: ?>
        <form method="POST" action="<?= APP_URL ?>/reservation/create" style="margin-top:1.5rem;">
            <?= csrfField() ?>
            <input type="hidden" name="seance_id" value="<?= $seance['id'] ?>">

            <div class="form-group">
                <label for="nombre_places">Nombre de places (max <?= min($seance['places_disponibles'], 10) ?>)</label>
                <input type="number" id="nombre_places" name="nombre_places" min="1" max="<?= min($seance['places_disponibles'], 10) ?>" value="1" required>
            </div>

            <p style="margin-bottom:1rem;"><strong>Total :</strong> <span id="total"><?= number_format($seance['prix'], 2) ?></span> &euro;</p>

            <button type="submit" class="btn btn-primary">Confirmer la réservation</button>
        </form>

        <script>
            document.getElementById('nombre_places').addEventListener('input', function() {
                var prix = <?= $seance['prix'] ?>;
                var nb = parseInt(this.value) || 1;
                document.getElementById('total').textContent = (prix * nb).toFixed(2);
            });
        </script>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

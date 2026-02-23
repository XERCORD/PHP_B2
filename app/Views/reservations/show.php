<?php
$page_title = 'Détails de la réservation';
ob_start();
?>

<a href="<?= APP_URL ?>/mes-reservations" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card">
    <h2>Réservation #<?= e($reservation['id']) ?></h2>
    <p><strong>Film :</strong> <?= e($film['titre']) ?></p>
    <p><strong>Date et heure :</strong> <?= formatDateTime($seance['date_heure']) ?></p>
    <p><strong>Nombre de places :</strong> <?= e($reservation['nombre_places']) ?></p>
    <p><strong>Prix unitaire :</strong> <?= number_format($seance['prix'], 2) ?> &euro;</p>
    <p><strong>Prix total :</strong> <?= number_format($seance['prix'] * $reservation['nombre_places'], 2) ?> &euro;</p>
    <p><strong>Réservé le :</strong> <?= formatDateTime($reservation['date_reservation']) ?></p>
    <p><strong>Statut :</strong>
        <?php if ($reservation['statut'] === 'confirmee'): ?>
            <span style="color:green; font-weight:bold;">Confirmée</span>
        <?php else: ?>
            <span style="color:red;">Annulée</span>
        <?php endif; ?>
    </p>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

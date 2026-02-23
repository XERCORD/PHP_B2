<?php
$page_title = e($film['titre']);
ob_start();
?>

<a href="<?= APP_URL ?>/films" class="btn" style="margin-bottom:1rem;">&larr; Retour aux films</a>

<div class="card">
    <h2><?= e($film['titre']) ?></h2>
    <?php if (!empty($film['image'])): ?>
        <img src="<?= e($film['image']) ?>" alt="<?= e($film['titre']) ?>" style="max-width:300px; margin-bottom:1rem; border-radius:4px;">
    <?php endif; ?>
    <p><strong>Durée :</strong> <?= e($film['duree']) ?> minutes</p>
    <p><strong>Date de sortie :</strong> <?= formatDate($film['date_sortie']) ?></p>
    <p style="margin-top:1rem;"><?= nl2br(e($film['description'])) ?></p>
</div>

<h3>Séances disponibles</h3>

<?php if (empty($seances)): ?>
    <div class="card">
        <p>Aucune séance disponible pour ce film actuellement.</p>
    </div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Date et heure</th>
                    <th>Salle</th>
                    <th>Places restantes</th>
                    <th>Prix</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seances as $seance): ?>
                    <tr>
                        <td><?= formatDateTime($seance['date_heure']) ?></td>
                        <td><?= e($seance['salle_nom']) ?></td>
                        <td>
                            <?php if ($seance['places_disponibles'] > 0): ?>
                                <?= e($seance['places_disponibles']) ?> / <?= e($seance['capacite']) ?>
                            <?php else: ?>
                                <span style="color:red;">Complet</span>
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($seance['prix'], 2) ?> &euro;</td>
                        <td>
                            <?php if ($seance['places_disponibles'] > 0): ?>
                                <a href="<?= APP_URL ?>/seance/<?= $seance['id'] ?>" class="btn btn-primary">Réserver</a>
                            <?php else: ?>
                                <span class="btn" style="opacity:0.5; cursor:not-allowed;">Complet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

<?php
$page_title = 'Admin - Séances';
ob_start();
?>

<h2>Gestion des Séances</h2>

<a href="<?= APP_URL ?>/admin/seances/create" class="btn btn-primary" style="margin-bottom:1rem;">+ Ajouter une séance</a>
<a href="<?= APP_URL ?>/admin" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card">
    <?php if (empty($seances)): ?>
        <p>Aucune séance enregistrée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Film</th>
                    <th>Salle</th>
                    <th>Date et heure</th>
                    <th>Places dispo</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seances as $s): ?>
                    <tr>
                        <td><?= e($s['id']) ?></td>
                        <td><?= e($s['film_titre']) ?></td>
                        <td><?= e($s['salle_nom']) ?></td>
                        <td><?= formatDateTime($s['date_heure']) ?></td>
                        <td><?= e($s['places_disponibles']) ?></td>
                        <td><?= number_format($s['prix'], 2) ?> &euro;</td>
                        <td>
                            <a href="<?= APP_URL ?>/admin/seances/edit?id=<?= $s['id'] ?>" class="btn">Modifier</a>
                            <a href="<?= APP_URL ?>/admin/seances/delete?id=<?= $s['id'] ?>" class="btn btn-danger">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

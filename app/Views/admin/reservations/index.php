<?php
$page_title = 'Admin - Réservations';
ob_start();
?>

<h2>Gestion des Réservations</h2>

<a href="<?= APP_URL ?>/admin" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card">
    <?php if (empty($reservations)): ?>
        <p>Aucune réservation.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Film</th>
                    <th>Séance</th>
                    <th>Salle</th>
                    <th>Places</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= e($r['id']) ?></td>
                        <td><?= e($r['user_prenom']) ?> <?= e($r['user_nom']) ?><br><small><?= e($r['email']) ?></small></td>
                        <td><?= e($r['film_titre']) ?></td>
                        <td><?= formatDateTime($r['date_heure']) ?></td>
                        <td><?= e($r['salle_nom']) ?></td>
                        <td><?= e($r['nombre_places']) ?></td>
                        <td><?= number_format($r['prix'] * $r['nombre_places'], 2) ?> &euro;</td>
                        <td>
                            <?php if ($r['statut'] === 'confirmee'): ?>
                                <span style="color:green;">Confirmée</span>
                            <?php else: ?>
                                <span style="color:red;">Annulée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= APP_URL ?>/admin/reservations/delete?id=<?= $r['id'] ?>" class="btn btn-danger">Supprimer</a>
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

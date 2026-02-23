<?php
$page_title = 'Mes Réservations';
ob_start();
?>

<h2>Mes Réservations</h2>

<?php if (empty($reservations)): ?>
    <div class="card">
        <p>Vous n'avez aucune réservation pour le moment.</p>
        <a href="<?= APP_URL ?>/films" class="btn btn-primary" style="margin-top:1rem;">Voir les films</a>
    </div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Film</th>
                    <th>Date séance</th>
                    <th>Salle</th>
                    <th>Places</th>
                    <th>Prix total</th>
                    <th>Réservé le</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= e($r['film_titre']) ?></td>
                        <td><?= formatDateTime($r['date_heure']) ?></td>
                        <td><?= e($r['salle_nom']) ?></td>
                        <td><?= e($r['nombre_places']) ?></td>
                        <td><?= number_format($r['prix'] * $r['nombre_places'], 2) ?> &euro;</td>
                        <td><?= formatDateTime($r['date_reservation']) ?></td>
                        <td>
                            <?php if ($r['statut'] === 'confirmee'): ?>
                                <span style="color:green; font-weight:bold;">Confirmée</span>
                            <?php else: ?>
                                <span style="color:red;">Annulée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($r['statut'] === 'confirmee'): ?>
                                <form method="POST" action="<?= APP_URL ?>/reservation/cancel" style="display:inline;">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Annuler cette réservation ?');">Annuler</button>
                                </form>
                            <?php else: ?>
                                -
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

<?php
$page_title = 'Admin - Films';
ob_start();
?>

<h2>Gestion des Films</h2>

<a href="<?= APP_URL ?>/admin/films/create" class="btn btn-primary" style="margin-bottom:1rem;">+ Ajouter un film</a>
<a href="<?= APP_URL ?>/admin" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card">
    <?php if (empty($films)): ?>
        <p>Aucun film enregistré.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Durée</th>
                    <th>Date de sortie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($films as $film): ?>
                    <tr>
                        <td><?= e($film['id']) ?></td>
                        <td><?= e($film['titre']) ?></td>
                        <td><?= e($film['duree']) ?> min</td>
                        <td><?= formatDate($film['date_sortie']) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>/admin/films/edit?id=<?= $film['id'] ?>" class="btn">Modifier</a>
                            <a href="<?= APP_URL ?>/admin/films/delete?id=<?= $film['id'] ?>" class="btn btn-danger">Supprimer</a>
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

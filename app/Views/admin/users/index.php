<?php
$page_title = 'Admin - Utilisateurs';
ob_start();
?>

<h2>Gestion des Utilisateurs</h2>

<a href="<?= APP_URL ?>/admin" class="btn" style="margin-bottom:1rem;">&larr; Retour</a>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Inscrit le</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['id']) ?></td>
                    <td><?= e($u['nom']) ?></td>
                    <td><?= e($u['prenom']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= $u['role'] === 'admin' ? '<strong>Admin</strong>' : 'Utilisateur' ?></td>
                    <td><?= formatDateTime($u['created_at']) ?></td>
                    <td>
                        <?php if ($u['id'] != getUserId()): ?>
                            <a href="<?= APP_URL ?>/admin/users/delete?id=<?= $u['id'] ?>" class="btn btn-danger">Supprimer</a>
                        <?php else: ?>
                            <span style="color:#999;">Vous</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . '/layouts/layout.php';
?>

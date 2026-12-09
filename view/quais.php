<?php
$titrePage = 'Quais et postes';
$succes = $_SESSION['success'] ?? ''; $erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['success'], $_SESSION['erreur']);
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <h1>Quais et postes</h1>
        <p class="subtitle"><?= count($quais ?? []) ?> quai(s) en service</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=creer_quai" class="btn btn-primary"><?= icon('plus') ?>Nouveau quai</a>
    </div>
</div>

<?= alerte('success', $succes) ?>
<?= alerte('danger', $erreur) ?>

<div class="card">
    <?php if (empty($quais)): ?>
        <div class="empty">
            <?= icon('warehouse') ?>
            <p>Aucun quai enregistré pour le moment.</p>
            <a href="index.php?page=creer_quai" class="btn btn-primary"><?= icon('plus') ?>Créer le premier quai</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Quai</th>
                        <th scope="col" class="num">Tirant d'eau max</th>
                        <th scope="col">Postes d'accostage</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quais as $quai): $id = (int)$quai->getId_quai(); ?>
                        <tr>
                            <td><strong><?= e($quai->getNom()) ?></strong></td>
                            <td class="num"><?= e($quai->getTirant_eau_max()) ?> m</td>
                            <td><a href="index.php?page=postes&id_quai=<?= $id ?>" class="btn btn-secondary btn-sm"><?= icon('map-pin') ?>Voir les postes</a></td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?page=modifier_quai&id_quai=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Modifier"><?= icon('pencil') ?><span class="sr-only">Modifier <?= e($quai->getNom()) ?></span></a>
                                    <?= bouton_supprimer('index.php?page=supprimer_quai&id_quai=' . $id, 'Supprimer le quai ' . $quai->getNom() . ' ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer ' . e($quai->getNom()) . '</span>') ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

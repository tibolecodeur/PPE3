<?php $titrePage = 'Navires'; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Navires</h1>
        <p class="subtitle"><?= count($navires) ?> navire(s) enregistré(s)</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=navire_create" class="btn btn-primary"><?= icon('plus') ?>Nouveau navire</a>
    </div>
</div>

<?= alerte('success', $_GET['success'] ?? '') ?>
<?= alerte('danger', $_GET['error'] ?? '') ?>

<div class="card">
    <?php if (empty($navires)): ?>
        <div class="empty">
            <?= icon('ship') ?>
            <p>Aucun navire enregistré pour le moment.</p>
            <a href="index.php?page=navire_create" class="btn btn-primary"><?= icon('plus') ?>Ajouter le premier navire</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Statut</th>
                        <th scope="col" class="num">Longueur</th>
                        <th scope="col" class="num">Largeur</th>
                        <th scope="col" class="num">Tirant d'eau</th>
                        <th scope="col" class="num">Capacité</th>
                        <th scope="col">Équipements</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($navires as $navire): $id = (int)$navire['id_navire']; ?>
                        <tr>
                            <td><strong><?= e($navire['nom']) ?></strong></td>
                            <td>
                                <?php if ($navire['autorise']): ?>
                                    <span class="badge badge-success"><?= icon('check') ?>Autorisé</span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><?= icon('x') ?>Non autorisé</span>
                                <?php endif; ?>
                            </td>
                            <td class="num"><?= e($navire['longueur']) ?> m</td>
                            <td class="num"><?= e($navire['largeur']) ?> m</td>
                            <td class="num"><?= e($navire['tirant_eau']) ?> m</td>
                            <td class="num"><?= e($navire['capacite']) ?> t</td>
                            <td>
                                <?php if ($navire['propulseur']): ?><span class="badge">Propulseur</span><?php endif; ?>
                                <?php if ($navire['remorqueur']): ?><span class="badge">Remorqueur</span><?php endif; ?>
                                <?php if (!$navire['propulseur'] && !$navire['remorqueur']): ?><span class="muted">–</span><?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?page=navire_details&id_navire=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Voir la fiche"><?= icon('eye') ?><span class="sr-only">Voir <?= e($navire['nom']) ?></span></a>
                                    <a href="index.php?page=navire_modifier&id_navire=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Modifier"><?= icon('pencil') ?><span class="sr-only">Modifier <?= e($navire['nom']) ?></span></a>
                                    <?= bouton_supprimer('index.php?page=navire_supprimer&id_navire=' . $id, 'Supprimer le navire ' . $navire['nom'] . ' ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer ' . e($navire['nom']) . '</span>') ?>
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

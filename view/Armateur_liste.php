<?php $titrePage = 'Armateurs'; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Armateurs</h1>
        <p class="subtitle"><?= count($armateurs) ?> armateur(s) enregistré(s)</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=armateur_create" class="btn btn-primary"><?= icon('plus') ?>Nouvel armateur</a>
    </div>
</div>

<?= alerte('success', $_GET['success'] ?? '') ?>
<?= alerte('danger', $_GET['error'] ?? '') ?>

<div class="card">
    <?php if (empty($armateurs)): ?>
        <div class="empty">
            <?= icon('briefcase') ?>
            <p>Aucun armateur enregistré pour le moment.</p>
            <a href="index.php?page=armateur_create" class="btn btn-primary"><?= icon('plus') ?>Ajouter le premier armateur</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Adresse</th>
                        <th scope="col">Flotte</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($armateurs as $armateur):
                        $id = (int)$armateur['id'];
                        $nomComplet = trim($armateur['nom'] . ' ' . ($armateur['prenom'] ?? ''));
                        $nbNavires = countNaviresByArmateur($id); ?>
                        <tr>
                            <td><strong><?= e($nomComplet) ?></strong></td>
                            <td><?= e($armateur['adresse'] ?: '–') ?></td>
                            <td>
                                <?php if ($nbNavires > 0): ?>
                                    <span class="badge badge-primary"><?= icon('ship') ?><?= $nbNavires ?> navire<?= $nbNavires > 1 ? 's' : '' ?></span>
                                <?php else: ?>
                                    <span class="muted">Aucun navire</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?page=armateur_details&id_armateur=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Voir la fiche"><?= icon('eye') ?><span class="sr-only">Voir <?= e($nomComplet) ?></span></a>
                                    <a href="index.php?page=armateur_modifier&id_armateur=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Modifier"><?= icon('pencil') ?><span class="sr-only">Modifier <?= e($nomComplet) ?></span></a>
                                    <?= bouton_supprimer('index.php?page=armateur_supprimer&id_armateur=' . $id, "Supprimer l'armateur " . $nomComplet . ' ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer ' . e($nomComplet) . '</span>') ?>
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

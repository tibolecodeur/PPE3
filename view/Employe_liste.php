<?php $titrePage = 'Employés'; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Employés</h1>
        <p class="subtitle"><?= count($employes) ?> employé(s) : pilotes et dockers</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=ajouterEmploye" class="btn btn-primary"><?= icon('plus') ?>Nouvel employé</a>
    </div>
</div>

<?php if (!empty($message)): ?>
    <?= alerte(strpos($message, 'succès') !== false ? 'success' : 'danger', $message) ?>
<?php endif; ?>

<div class="card">
    <?php if (empty($employes)): ?>
        <div class="empty">
            <?= icon('users') ?>
            <p>Aucun employé enregistré pour le moment.</p>
            <a href="index.php?page=ajouterEmploye" class="btn btn-primary"><?= icon('plus') ?>Ajouter le premier employé</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Téléphone</th>
                        <th scope="col">Rôle</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employes as $emp):
                        $id = (int)$emp['id_employee'];
                        $nomComplet = $emp['nom'] . ' ' . $emp['prenom']; ?>
                        <tr>
                            <td><strong><?= e($nomComplet) ?></strong></td>
                            <td class="num" style="text-align:left"><?= e($emp['num_tel']) ?></td>
                            <td><span class="badge <?= $emp['role'] === 'pilote' ? 'badge-info' : 'badge-warning' ?>"><?= e(ucfirst($emp['role'])) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?page=modifierEmploye&id=<?= $id ?>" class="btn btn-ghost btn-sm btn-icon" title="Modifier"><?= icon('pencil') ?><span class="sr-only">Modifier <?= e($nomComplet) ?></span></a>
                                    <?= bouton_supprimer('index.php?page=supprimerEmploye&id=' . $id, 'Supprimer ' . $nomComplet . ' ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer ' . e($nomComplet) . '</span>') ?>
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

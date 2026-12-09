<?php $titrePage = 'Escales'; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Escales</h1>
        <p class="subtitle"><?= count($escales) ?> escale(s) enregistrée(s)</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=escale_create" class="btn btn-primary"><?= icon('plus') ?>Nouvelle escale</a>
    </div>
</div>

<?= alerte('success', $_GET['success'] ?? '') ?>
<?= alerte('danger', $_GET['error'] ?? '') ?>

<div class="card">
    <?php if (empty($escales)): ?>
        <div class="empty">
            <?= icon('calendar-clock') ?>
            <p>Aucune escale enregistrée pour le moment.</p>
            <a href="index.php?page=escale_create" class="btn btn-primary"><?= icon('plus') ?>Créer la première escale</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Navire</th>
                        <th scope="col">Arrivée</th>
                        <th scope="col">Départ</th>
                        <th scope="col">Quai / poste</th>
                        <th scope="col">Fret</th>
                        <th scope="col">Pilotes</th>
                        <th scope="col">Docker</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($escales as $escale): ?>
                        <tr>
                            <td><strong><?= e($escale['navire_nom']) ?></strong><br><span class="muted">#<?= e($escale['id_escale']) ?></span></td>
                            <td class="num"><?= e($escale['date_arrive']) ?></td>
                            <td class="num"><?= e($escale['date_depart']) ?></td>
                            <td><?= e($escale['quai_nom']) ?> <span class="muted">· poste <?= e($escale['id_poste_accostage']) ?></span></td>
                            <td><span class="badge" title="<?= e($escale['fret_libelle']) ?>"><?= icon('package') ?><?= e($escale['fret_type']) ?></span></td>
                            <td><?= e($escale['pilote1_nom'] . ' ' . $escale['pilote1_prenom']) ?><br><span class="muted"><?= e($escale['pilote2_nom'] . ' ' . $escale['pilote2_prenom']) ?></span></td>
                            <td><?= e($escale['docker_nom'] . ' ' . $escale['docker_prenom']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?page=escale_details&id_escale=<?= (int)$escale['id_escale'] ?>" class="btn btn-ghost btn-sm btn-icon" title="Voir le détail"><?= icon('eye') ?><span class="sr-only">Voir l'escale #<?= (int)$escale['id_escale'] ?></span></a>
                                    <a href="index.php?page=escale_modifier&id_escale=<?= (int)$escale['id_escale'] ?>" class="btn btn-ghost btn-sm btn-icon" title="Modifier"><?= icon('pencil') ?><span class="sr-only">Modifier l'escale #<?= (int)$escale['id_escale'] ?></span></a>
                                    <?= bouton_supprimer('index.php?page=escale_supprimer&id_escale=' . (int)$escale['id_escale'], 'Supprimer cette escale ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer l\'escale #' . (int)$escale['id_escale'] . '</span>') ?>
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

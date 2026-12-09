<?php
$titrePage = 'Postes – ' . $quai->getNom();
$succes = $_SESSION['success'] ?? ''; $erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['success'], $_SESSION['erreur']);
$idQuai = (int)$quai->getId_quai();
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=quais"><?= icon('arrow-left') ?>Quais et postes</a>
        <h1><?= e($quai->getNom()) ?></h1>
        <p class="subtitle">Postes d'accostage et frets acceptés</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=modifier_quai&id_quai=<?= $idQuai ?>" class="btn btn-secondary"><?= icon('pencil') ?>Modifier le quai</a>
        <a href="index.php?page=creer_poste&id_quai=<?= $idQuai ?>" class="btn btn-primary"><?= icon('plus') ?>Nouveau poste</a>
    </div>
</div>

<?= alerte('success', $succes) ?>
<?= alerte('danger', $erreur) ?>

<div class="grid-2">
    <section class="card" aria-labelledby="titre-infos">
        <div class="card-header"><h2 id="titre-infos">Caractéristiques</h2></div>
        <div class="card-body">
            <dl class="details">
                <dt>Tirant d'eau maximum</dt><dd><?= e($quai->getTirant_eau_max()) ?> m</dd>
                <dt>Nombre de postes</dt><dd><?= count($postesAvecDisponibilite) ?></dd>
            </dl>
        </div>
    </section>
    <section class="card" aria-labelledby="titre-frets">
        <div class="card-header"><h2 id="titre-frets">Frets acceptés</h2></div>
        <div class="card-body">
            <?php if (empty($typesFret)): ?>
                <p class="muted">Aucune restriction : tous les frets sont acceptés.</p>
            <?php else: ?>
                <div style="display:flex;flex-wrap:wrap;gap:8px">
                    <?php foreach ($typesFret as $fret): ?>
                        <span class="badge <?= $fret['danger'] ? 'badge-danger' : '' ?>" title="<?= e($fret['libelle']) ?>">
                            <?= icon('package') ?><?= e($fret['type']) ?><?= $fret['danger'] ? ' · dangereux' : '' ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<section class="card" aria-labelledby="titre-postes">
    <div class="card-header"><h2 id="titre-postes">Postes d'accostage</h2></div>
    <?php if (empty($postesAvecDisponibilite)): ?>
        <div class="empty">
            <?= icon('map-pin') ?>
            <p>Aucun poste d'accostage sur ce quai.</p>
            <a href="index.php?page=creer_poste&id_quai=<?= $idQuai ?>" class="btn btn-primary"><?= icon('plus') ?>Créer un poste</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Poste</th>
                        <th scope="col">Statut aujourd'hui</th>
                        <th scope="col" class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($postesAvecDisponibilite as $item): $idPoste = (int)$item['poste']->getId_poste_accostage(); ?>
                        <tr>
                            <td><strong>Poste <?= $idPoste ?></strong></td>
                            <td>
                                <?php if ($item['disponible']): ?>
                                    <span class="badge badge-success"><?= icon('circle-check') ?>Disponible</span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><?= icon('circle-x') ?>Occupé</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <?= bouton_supprimer('index.php?page=supprimer_poste&id_poste_accostage=' . $idPoste, 'Supprimer le poste ' . $idPoste . ' ?', 'btn btn-ghost btn-sm btn-icon', icon('trash') . '<span class="sr-only">Supprimer le poste ' . $idPoste . '</span>') ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>

<?php $id = (int)$escale['id_escale']; $titrePage = 'Escale #' . $id; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=escales"><?= icon('arrow-left') ?>Escales</a>
        <h1><?= e($escale['navire_nom']) ?></h1>
        <p class="subtitle">Escale #<?= $id ?> · du <?= e($escale['date_arrive']) ?> au <?= e($escale['date_depart']) ?></p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=escale_modifier&id_escale=<?= $id ?>" class="btn btn-primary"><?= icon('pencil') ?>Modifier</a>
    </div>
</div>

<div class="grid-2">
    <section class="card" aria-labelledby="t-escale">
        <div class="card-header"><h2 id="t-escale">Escale</h2></div>
        <div class="card-body">
            <dl class="details">
                <dt>Navire</dt><dd><a href="index.php?page=navire_details&id_navire=<?= (int)$escale['id_navire'] ?>"><?= e($escale['navire_nom']) ?></a></dd>
                <dt>Arrivée</dt><dd><?= e($escale['date_arrive']) ?></dd>
                <dt>Départ</dt><dd><?= e($escale['date_depart']) ?></dd>
                <dt>Quai / poste</dt><dd><?= e($escale['quai_nom']) ?> · poste <?= e($escale['id_poste_accostage']) ?></dd>
                <dt>Fret</dt><dd><?= e($escale['fret_type']) ?> <span class="muted">(<?= e($escale['fret_libelle']) ?>)</span></dd>
            </dl>
        </div>
    </section>
    <section class="card" aria-labelledby="t-equipe">
        <div class="card-header"><h2 id="t-equipe">Équipe affectée</h2></div>
        <div class="card-body">
            <dl class="details">
                <dt>Pilote 1</dt><dd><?= e($escale['pilote1_nom'] . ' ' . $escale['pilote1_prenom']) ?></dd>
                <dt>Pilote 2</dt><dd><?= e($escale['pilote2_nom'] . ' ' . $escale['pilote2_prenom']) ?></dd>
                <dt>Docker</dt><dd><?= e($escale['docker_nom'] . ' ' . $escale['docker_prenom']) ?></dd>
            </dl>
        </div>
    </section>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

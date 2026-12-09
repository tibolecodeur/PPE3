<?php $titrePage = $navire['nom']; require __DIR__ . '/layout/header.php'; $id = (int)$navire['id_navire']; ?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=navires"><?= icon('arrow-left') ?>Navires</a>
        <h1><?= e($navire['nom']) ?></h1>
        <p class="subtitle">
            <?php if ($navire['autorise']): ?>
                <span class="badge badge-success"><?= icon('check') ?>Autorisé à accoster</span>
            <?php else: ?>
                <span class="badge badge-danger"><?= icon('x') ?>Non autorisé</span>
            <?php endif; ?>
        </p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=navire_modifier&id_navire=<?= $id ?>" class="btn btn-primary"><?= icon('pencil') ?>Modifier</a>
    </div>
</div>

<div class="grid-2">
    <section class="card" aria-labelledby="t-carac">
        <div class="card-header"><h2 id="t-carac">Caractéristiques</h2></div>
        <div class="card-body">
            <dl class="details">
                <dt>Longueur</dt><dd><?= e($navire['longueur']) ?> m</dd>
                <dt>Largeur</dt><dd><?= e($navire['largeur']) ?> m</dd>
                <dt>Tirant d'eau</dt><dd><?= e($navire['tirant_eau']) ?> m</dd>
                <dt>Capacité</dt><dd><?= e($navire['capacite']) ?> t</dd>
                <dt>Équipements</dt>
                <dd>
                    <?php if ($navire['propulseur']): ?><span class="badge">Propulseur</span><?php endif; ?>
                    <?php if ($navire['remorqueur']): ?><span class="badge">Remorqueur</span><?php endif; ?>
                    <?php if (!$navire['propulseur'] && !$navire['remorqueur']): ?><span class="muted">Aucun</span><?php endif; ?>
                </dd>
            </dl>
        </div>
    </section>
    <section class="card" aria-labelledby="t-exploit">
        <div class="card-header"><h2 id="t-exploit">Exploitation</h2></div>
        <div class="card-body">
            <dl class="details">
                <dt>Armateur</dt>
                <dd><?php if ($armateur): ?><a href="index.php?page=armateur_details&id_armateur=<?= (int)$armateur['id'] ?>"><?= e(trim($armateur['nom'] . ' ' . $armateur['prenom'])) ?></a><?php else: ?>–<?php endif; ?></dd>
                <dt>Port d'attache</dt><dd><?= $port ? e($port['nom'] . ' – ' . $port['ville']) : '–' ?></dd>
                <dt>Type de fret</dt><dd><?= $fret ? e($fret['type'] . ' – ' . $fret['libelle']) : '–' ?></dd>
            </dl>
        </div>
    </section>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

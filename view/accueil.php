<?php $titrePage = 'Tableau de bord'; require __DIR__ . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Bonjour <?= e($_SESSION['username'] ?? '') ?></h1>
        <p class="subtitle">Choisissez un module pour commencer.</p>
    </div>
</div>

<div class="tiles">
    <?php foreach ([
        ['escales', 'calendar-clock', 'Escales', 'Planifier, suivre et modifier les escales des navires'],
        ['navires', 'ship', 'Navires', 'Caractéristiques, autorisations et équipements'],
        ['armateurs', 'briefcase', 'Armateurs', 'Propriétaires et exploitants des navires'],
        ['quais', 'warehouse', 'Quais et postes', "Quais, postes d'accostage et frets acceptés"],
        ['employes', 'users', 'Employés', 'Pilotes et dockers du port'],
    ] as [$page, $icone, $titre, $texte]): ?>
        <a class="tile" href="index.php?page=<?= $page ?>">
            <span class="tile-icon"><?= icon($icone) ?></span>
            <span><span class="tile-title"><?= e($titre) ?></span><br><span class="tile-text"><?= e($texte) ?></span></span>
        </a>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

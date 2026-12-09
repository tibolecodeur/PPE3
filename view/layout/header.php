<?php
// En-tête commun : <head>, barre latérale et ouverture du contenu.
// Variable attendue : $titrePage (titre de l'onglet).
$pageCourante = $_GET['page'] ?? 'accueil';
$sections = [
    'accueil'   => ['Tableau de bord', 'layout-dashboard', 'index.php?page=accueil', '/^accueil$/'],
    'escales'   => ['Escales', 'calendar-clock', 'index.php?page=escales', '/^escale/'],
    'navires'   => ['Navires', 'ship', 'index.php?page=navires', '/^navire/'],
    'armateurs' => ['Armateurs', 'briefcase', 'index.php?page=armateurs', '/^armateur/'],
    'quais'     => ['Quais et postes', 'warehouse', 'index.php?page=quais', '/(quai|poste)/'],
    'employes'  => ['Employés', 'users', 'index.php?page=employes', '/employe/i'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($titrePage ?? 'Gestion des escales') ?> – Port de La Rochelle</title>
    <link rel="stylesheet" href="public/css/app.css">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>
<div class="app">
    <header class="topbar">
        <a class="brand" href="index.php?page=accueil"><?= icon('anchor') ?><span class="brand-title">Port de La Rochelle</span></a>
        <button type="button" class="menu-toggle" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu"><?= icon('menu') ?></button>
    </header>

    <aside class="sidebar" id="menu">
        <a class="brand" href="index.php?page=accueil">
            <?= icon('anchor') ?>
            <span><span class="brand-title">Port de La Rochelle</span><br><span class="brand-sub">Gestion des escales</span></span>
        </a>
        <nav aria-label="Navigation principale">
            <ul class="nav">
                <?php foreach ($sections as [$libelle, $icone, $url, $motif]): ?>
                    <li><a href="<?= e($url) ?>" <?= preg_match($motif, $pageCourante) ? 'aria-current="page"' : '' ?>><?= icon($icone) ?><?= e($libelle) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <div class="user"><?= icon('user') ?><span>Connecté<strong><?= e($_SESSION['username'] ?? 'Utilisateur') ?></strong></span></div>
            <form method="POST" action="index.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn btn-secondary btn-sm btn-logout"><?= icon('log-out') ?>Déconnexion</button>
            </form>
        </div>
    </aside>

    <main class="main" id="contenu" tabindex="-1">
        <div class="content<?= !empty($contenuEtroit) ? ' content-narrow' : '' ?>">

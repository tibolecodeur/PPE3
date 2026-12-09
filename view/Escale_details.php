<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détails de l'escale</title>

<style>
body { font-family: Arial; background:#f4f4f4; margin:40px; }
.container { width:500px; margin:auto; background:white; padding:20px; border-radius:8px; }
h2 { text-align:center; }
ul { list-style:none; padding:0; }
li { padding:8px 0; border-bottom:1px solid #ddd; }
a.btn { display:inline-block; padding:8px 12px; background:#0055a5; color:white; margin-right:8px; border-radius:6px; text-decoration:none; }
</style>

</head>
<body>

<div class="container">

<h2>Détails de l'escale #<?= e($escale['id_escale']) ?></h2>

<ul>
    <li><strong>Date arrivée :</strong> <?= e($escale['date_arrive']) ?></li>
    <li><strong>Date départ :</strong> <?= e($escale['date_depart']) ?></li>

    <li><strong>Fret :</strong> <?= e($escale['fret_type']) ?> (<?= e($escale['fret_libelle']) ?>)</li>

    <li><strong>Docker :</strong> <?= e($escale['docker_nom']) ?> <?= e($escale['docker_prenom']) ?></li>

    <li><strong>Pilote 1 :</strong> <?= e($escale['pilote1_nom']) ?> <?= e($escale['pilote1_prenom']) ?></li>

    <li><strong>Pilote 2 :</strong> <?= e($escale['pilote2_nom']) ?> <?= e($escale['pilote2_prenom']) ?></li>

    <li><strong>Poste d'accostage :</strong> Poste <?= e($escale['id_poste_accostage']) ?> (Quai <?= e($escale['quai_nom']) ?>)</li>

    <li><strong>Navire :</strong> <?= e($escale['navire_nom']) ?></li>
</ul>

<br>

<a class="btn" href="index.php?page=escales">Retour</a>
<a class="btn" href="index.php?page=escale_modifier&id_escale=<?= e($escale['id_escale']) ?>">Modifier</a>

</div>

</body>
</html>

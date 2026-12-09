<?php
// Formulaire commun création / modification d'escale.
// Variables attendues : $titre, $listes, $valeurs, $erreurs.

// Liste déroulante avec option sélectionnée et message d'erreur sous le champ.
function champSelectEscale($nom, $libelle, $options, $valeurs, $erreurs) {
    $id = e($nom); ?>
    <label for="<?= $id ?>"><?= e($libelle) ?> :</label>
    <select id="<?= $id ?>" name="<?= $id ?>" required <?= isset($erreurs[$nom]) ? 'aria-invalid="true" aria-describedby="' . $id . '-erreur"' : '' ?>>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($options as $valeur => $texte): ?>
            <option value="<?= e($valeur) ?>" <?= (string)$valeur === (string)$valeurs[$nom] ? 'selected' : '' ?>><?= e($texte) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs[$nom])): ?><p class="erreur" id="<?= $id ?>-erreur"><?= e($erreurs[$nom]) ?></p><?php endif;
}

$nomComplet = fn($e) => $e['nom'] . ' ' . $e['prenom'];
$optFrets   = array_column(array_map(fn($f) => ['id' => $f['id_fret'], 't' => $f['type'] . ' - ' . $f['libelle']], $listes['frets']), 't', 'id');
$optDockers = array_column(array_map(fn($p) => ['id' => $p['id_employee'], 't' => $nomComplet($p)], $listes['dockers']), 't', 'id');
$optPilotes = array_column(array_map(fn($p) => ['id' => $p['id_employee'], 't' => $nomComplet($p)], $listes['pilotes']), 't', 'id');
$optPostes  = array_column(array_map(fn($p) => ['id' => $p['id_poste_accostage'], 't' => 'Poste ' . $p['id_poste_accostage'] . ' - ' . $p['quai_nom'] . ' (tirant max ' . $p['tirant_eau_max'] . ' m)'], $listes['postes']), 't', 'id');
$optNavires = array_column(array_map(fn($n) => ['id' => $n['id_navire'], 't' => $n['nom'] . ' (tirant ' . $n['tirant_eau'] . ' m)'], $listes['navires']), 't', 'id');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($titre) ?> - Port de La Rochelle</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:40px 16px; }
form { max-width:420px; margin:auto; background:white; padding:20px; border-radius:8px; }
label { display:block; margin-top:12px; font-weight:bold; }
input, select { width:100%; padding:8px; margin-top:6px; box-sizing:border-box; }
[aria-invalid="true"] { border:2px solid #b71c1c; }
.erreur { color:#b71c1c; margin:4px 0 0; font-size:14px; }
.alerte { max-width:420px; margin:0 auto 16px; padding:12px; background:#fdecea; color:#b71c1c; border-radius:6px; }
button { padding:10px 15px; margin-top:15px; background:#0055a5; color:white; border:none; border-radius:6px; cursor:pointer; }
</style>
</head>
<body>

<h2 style="text-align:center;"><?= e($titre) ?></h2>

<?php if ($erreurs): ?>
    <div class="alerte" role="alert">Le formulaire contient <?= count($erreurs) ?> erreur(s). Corrigez les champs signalés.</div>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label for="date_arrive">Date d'arrivée :</label>
    <input type="date" id="date_arrive" name="date_arrive" value="<?= e($valeurs['date_arrive']) ?>" required <?= isset($erreurs['date_arrive']) ? 'aria-invalid="true" aria-describedby="date_arrive-erreur"' : '' ?>>
    <?php if (isset($erreurs['date_arrive'])): ?><p class="erreur" id="date_arrive-erreur"><?= e($erreurs['date_arrive']) ?></p><?php endif; ?>

    <label for="date_depart">Date de départ :</label>
    <input type="date" id="date_depart" name="date_depart" value="<?= e($valeurs['date_depart']) ?>" required <?= isset($erreurs['date_depart']) ? 'aria-invalid="true" aria-describedby="date_depart-erreur"' : '' ?>>
    <?php if (isset($erreurs['date_depart'])): ?><p class="erreur" id="date_depart-erreur"><?= e($erreurs['date_depart']) ?></p><?php endif; ?>

    <?php
    champSelectEscale('id_navire', 'Navire', $optNavires, $valeurs, $erreurs);
    champSelectEscale('id_fret', 'Fret', $optFrets, $valeurs, $erreurs);
    champSelectEscale('id_poste_accostage', "Poste d'accostage", $optPostes, $valeurs, $erreurs);
    champSelectEscale('id_docker', 'Docker', $optDockers, $valeurs, $erreurs);
    champSelectEscale('id_pilote1', 'Pilote 1', $optPilotes, $valeurs, $erreurs);
    champSelectEscale('id_pilote2', 'Pilote 2', $optPilotes, $valeurs, $erreurs);
    ?>

    <button type="submit">Enregistrer</button>
</form>

<br>
<div style="text-align:center;">
    <a href="index.php?page=escales">Retour à la liste</a>
</div>

</body>
</html>

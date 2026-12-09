<?php
// Formulaire commun création / modification d'escale.
// Variables attendues : $titre, $listes, $valeurs, $erreurs.
$titrePage = $titre;
$contenuEtroit = true;
require __DIR__ . '/layout/header.php';

// Attributs d'accessibilité d'un champ en erreur
function attrErreur(array $erreurs, string $champ): string {
    return isset($erreurs[$champ]) ? ' aria-invalid="true" aria-describedby="' . $champ . '-erreur"' : '';
}
function messageErreur(array $erreurs, string $champ): string {
    return isset($erreurs[$champ]) ? '<p class="field-error" id="' . $champ . '-erreur">' . icon('circle-x') . e($erreurs[$champ]) . '</p>' : '';
}
// Liste déroulante avec option sélectionnée et message d'erreur sous le champ
function champSelectEscale(string $nom, string $libelle, array $options, array $valeurs, array $erreurs, string $aide = ''): string {
    $html = '<div class="field"><label for="' . $nom . '">' . e($libelle) . ' <span class="required" aria-hidden="true">*</span></label>'
        . '<select class="select" id="' . $nom . '" name="' . $nom . '" required' . attrErreur($erreurs, $nom) . '>'
        . '<option value="">Sélectionner…</option>';
    foreach ($options as $valeur => $texte) {
        $html .= '<option value="' . e($valeur) . '"' . ((string)$valeur === (string)$valeurs[$nom] ? ' selected' : '') . '>' . e($texte) . '</option>';
    }
    return $html . '</select>' . ($aide !== '' ? '<p class="help">' . e($aide) . '</p>' : '') . messageErreur($erreurs, $nom) . '</div>';
}

$nomComplet = fn($p) => $p['nom'] . ' ' . $p['prenom'];
$options = fn(array $lignes, string $cle, callable $libelle) => array_combine(array_column($lignes, $cle), array_map($libelle, $lignes)) ?: [];
$optFrets   = $options($listes['frets'], 'id_fret', fn($f) => $f['type'] . ' – ' . $f['libelle']);
$optDockers = $options($listes['dockers'], 'id_employee', $nomComplet);
$optPilotes = $options($listes['pilotes'], 'id_employee', $nomComplet);
$optPostes  = $options($listes['postes'], 'id_poste_accostage', fn($p) => $p['quai_nom'] . ' · poste ' . $p['id_poste_accostage'] . ' (tirant max ' . $p['tirant_eau_max'] . ' m)');
$optNavires = $options($listes['navires'], 'id_navire', fn($n) => $n['nom'] . ' (tirant ' . $n['tirant_eau'] . ' m)');
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=escales"><?= icon('arrow-left') ?>Escales</a>
        <h1><?= e($titre) ?></h1>
    </div>
</div>

<?php if ($erreurs): ?>
    <?= alerte('danger', 'Le formulaire contient ' . count($erreurs) . ' erreur(s). Corrigez les champs signalés.') ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" class="form">
            <?= csrf_field() ?>

            <div class="form-row">
                <?php foreach (['date_arrive' => "Date d'arrivée", 'date_depart' => 'Date de départ'] as $champ => $libelle): ?>
                    <div class="field">
                        <label for="<?= $champ ?>"><?= e($libelle) ?> <span class="required" aria-hidden="true">*</span></label>
                        <input class="input" type="date" id="<?= $champ ?>" name="<?= $champ ?>" value="<?= e($valeurs[$champ]) ?>" required<?= attrErreur($erreurs, $champ) ?>>
                        <?= messageErreur($erreurs, $champ) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?= champSelectEscale('id_navire', 'Navire', $optNavires, $valeurs, $erreurs) ?>
            <div class="form-row">
                <?= champSelectEscale('id_poste_accostage', "Poste d'accostage", $optPostes, $valeurs, $erreurs, "Le tirant d'eau du navire doit être inférieur ou égal au maximum du quai.") ?>
                <?= champSelectEscale('id_fret', 'Fret', $optFrets, $valeurs, $erreurs, 'Le fret doit être accepté par le quai choisi.') ?>
            </div>
            <div class="form-row">
                <?= champSelectEscale('id_pilote1', 'Pilote 1', $optPilotes, $valeurs, $erreurs) ?>
                <?= champSelectEscale('id_pilote2', 'Pilote 2', $optPilotes, $valeurs, $erreurs) ?>
            </div>
            <?= champSelectEscale('id_docker', 'Docker', $optDockers, $valeurs, $erreurs) ?>

            <div class="form-actions">
                <a href="index.php?page=escales" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><?= icon('save') ?>Enregistrer l'escale</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

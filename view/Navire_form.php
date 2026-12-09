<?php
// Formulaire commun création / modification de navire.
// Variables : $titre, $action, $navire, $frets, $armateurs, $ports, $error.
$titrePage = $titre;
$contenuEtroit = true;
$estModification = isset($navire['id_navire']);
require __DIR__ . '/layout/header.php';

function optionsNavire(array $lignes, string $cle, callable $libelle, $selection): string {
    $html = '';
    foreach ($lignes as $ligne) {
        $html .= '<option value="' . e($ligne[$cle]) . '"' . ((string)$ligne[$cle] === (string)$selection ? ' selected' : '') . '>' . e($libelle($ligne)) . '</option>';
    }
    return $html;
}
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=navires"><?= icon('arrow-left') ?>Navires</a>
        <h1><?= e($titre) ?></h1>
    </div>
</div>

<?= alerte('danger', $error ?? '') ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>" class="form">
            <?= csrf_field() ?>

            <div class="field">
                <label for="nom">Nom du navire <span class="required" aria-hidden="true">*</span></label>
                <input class="input" type="text" id="nom" name="nom" value="<?= e($navire['nom']) ?>" required maxlength="50">
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="id_armateur">Armateur <span class="required" aria-hidden="true">*</span></label>
                    <select class="select" id="id_armateur" name="id_armateur" required>
                        <option value="">Sélectionner…</option>
                        <?= optionsNavire($armateurs, 'id', fn($a) => trim($a['nom'] . ' ' . $a['prenom']), $navire['id']) ?>
                    </select>
                </div>
                <div class="field">
                    <label for="id_port">Port d'attache <span class="required" aria-hidden="true">*</span></label>
                    <select class="select" id="id_port" name="id_port" required>
                        <option value="">Sélectionner…</option>
                        <?= optionsNavire($ports, 'id_port', fn($p) => $p['nom'] . ' – ' . $p['ville'], $navire['id_port']) ?>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="id_fret">Type de fret <span class="required" aria-hidden="true">*</span></label>
                <select class="select" id="id_fret" name="id_fret" required>
                    <option value="">Sélectionner…</option>
                    <?= optionsNavire($frets, 'id_fret', fn($f) => $f['type'] . ' – ' . $f['libelle'], $navire['id_fret']) ?>
                </select>
            </div>

            <div class="form-row">
                <?php foreach (['longueur' => 'Longueur (m)', 'largeur' => 'Largeur (m)', 'tirant_eau' => "Tirant d'eau (m)", 'capacite' => 'Capacité (t)'] as $champ => $libelle): ?>
                    <div class="field">
                        <label for="<?= $champ ?>"><?= e($libelle) ?></label>
                        <input class="input" type="number" id="<?= $champ ?>" name="<?= $champ ?>" step="0.1" min="0" value="<?= e($navire[$champ]) ?>">
                    </div>
                <?php endforeach; ?>
            </div>

            <fieldset class="field" style="border:0;padding:0;margin:0">
                <legend class="label" style="margin-bottom:8px">Statut et équipements</legend>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="autorise" value="1" <?= $navire['autorise'] ? 'checked' : '' ?>>Autorisé à accoster</label>
                    <label class="check"><input type="checkbox" name="propulseur" value="1" <?= $navire['propulseur'] ? 'checked' : '' ?>>Propulseur</label>
                    <label class="check"><input type="checkbox" name="remorqueur" value="1" <?= $navire['remorqueur'] ? 'checked' : '' ?>>Remorqueur</label>
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="<?= $estModification ? 'index.php?page=navire_details&id_navire=' . (int)$navire['id_navire'] : 'index.php?page=navires' ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><?= icon('save') ?><?= $estModification ? 'Enregistrer' : 'Créer le navire' ?></button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

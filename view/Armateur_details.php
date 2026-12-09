<?php
$nomComplet = $armateur ? trim($armateur['nom'] . ' ' . ($armateur['prenom'] ?? '')) : '';
$titrePage = $action === 'create' ? 'Nouvel armateur' : ($action === 'update' ? 'Modifier ' . $nomComplet : $nomComplet);
$contenuEtroit = true;
// Valeurs affichées dans le formulaire : saisie conservée après une erreur
$valeurs = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ['nom' => $_POST['nom'] ?? '', 'prenom' => $_POST['prenom'] ?? '', 'adresse' => $_POST['adresse'] ?? '']
    : ['nom' => $armateur['nom'] ?? '', 'prenom' => $armateur['prenom'] ?? '', 'adresse' => $armateur['adresse'] ?? ''];
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=armateurs"><?= icon('arrow-left') ?>Armateurs</a>
        <h1><?= e($titrePage) ?></h1>
    </div>
    <?php if ($action === 'view'): ?>
        <div class="page-actions">
            <a href="index.php?page=armateur_modifier&id_armateur=<?= (int)$armateur['id'] ?>" class="btn btn-primary"><?= icon('pencil') ?>Modifier</a>
        </div>
    <?php endif; ?>
</div>

<?php if ($action === 'view'): $nbNavires = countNaviresByArmateur($armateur['id']); ?>
    <?= alerte('success', $_GET['success'] ?? '') ?>
    <section class="card">
        <div class="card-body">
            <dl class="details">
                <dt>Nom</dt><dd><?= e($armateur['nom']) ?></dd>
                <dt>Prénom</dt><dd><?= e($armateur['prenom'] ?: '–') ?></dd>
                <dt>Adresse</dt><dd><?= e($armateur['adresse'] ?: '–') ?></dd>
                <dt>Flotte</dt><dd><?= $nbNavires > 0 ? $nbNavires . ' navire' . ($nbNavires > 1 ? 's' : '') : 'Aucun navire' ?></dd>
            </dl>
        </div>
    </section>
<?php else: ?>
    <?= alerte('danger', $error ?? '') ?>
    <div class="card">
        <div class="card-body">
            <form method="POST" class="form">
                <?= csrf_field() ?>
                <div class="form-row">
                    <div class="field">
                        <label for="nom">Nom ou raison sociale <span class="required" aria-hidden="true">*</span></label>
                        <input class="input" type="text" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>" required maxlength="50">
                    </div>
                    <div class="field">
                        <label for="prenom">Prénom</label>
                        <input class="input" type="text" id="prenom" name="prenom" value="<?= e($valeurs['prenom']) ?>" maxlength="50">
                    </div>
                </div>
                <div class="field">
                    <label for="adresse">Adresse</label>
                    <input class="input" type="text" id="adresse" name="adresse" value="<?= e($valeurs['adresse']) ?>" maxlength="50" autocomplete="street-address">
                </div>
                <div class="form-actions">
                    <a href="<?= $action === 'update' ? 'index.php?page=armateur_details&id_armateur=' . (int)$armateur['id'] : 'index.php?page=armateurs' ?>" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><?= icon('save') ?><?= $action === 'create' ? "Créer l'armateur" : 'Enregistrer' ?></button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>

<?php
$modification = isset($quai) && $quai->getId_quai();
$titrePage = $modification ? 'Modifier le quai' : 'Nouveau quai';
$contenuEtroit = true;
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);
$idsCoches = array_column($typesFretQuai ?? [], 'id_fret');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idsCoches = array_map('intval', (array)($_POST['types_fret'] ?? []));
}
$nom = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['nom'] ?? '') : ($modification ? $quai->getNom() : '');
$tirant = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['tirant_eau_max'] ?? '') : ($modification ? $quai->getTirant_eau_max() : '');
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=quais"><?= icon('arrow-left') ?>Quais et postes</a>
        <h1><?= e($titrePage) ?></h1>
    </div>
</div>

<?= alerte('danger', $erreur) ?>

<div class="card">
    <div class="card-body">
        <form method="POST" class="form">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="field">
                    <label for="nom">Nom du quai <span class="required" aria-hidden="true">*</span></label>
                    <input class="input" type="text" id="nom" name="nom" value="<?= e($nom) ?>" required maxlength="50">
                </div>
                <div class="field">
                    <label for="tirant_eau_max">Tirant d'eau maximum (m) <span class="required" aria-hidden="true">*</span></label>
                    <input class="input" type="number" id="tirant_eau_max" name="tirant_eau_max" step="0.1" min="0.1" value="<?= e($tirant) ?>" required>
                </div>
            </div>

            <fieldset class="field" style="border:0;padding:0;margin:0">
                <legend class="label" style="margin-bottom:8px">Frets acceptés</legend>
                <?php if (empty($typesFret)): ?>
                    <?= alerte('warning', 'Aucun type de fret n\'est défini.') ?>
                <?php else: ?>
                    <div class="checks">
                        <?php foreach ($typesFret as $fret): $idF = (int)$fret['id_fret']; ?>
                            <label class="check" for="fret_<?= $idF ?>">
                                <input type="checkbox" name="types_fret[]" value="<?= $idF ?>" id="fret_<?= $idF ?>" <?= in_array($idF, array_map('intval', $idsCoches), true) ? 'checked' : '' ?>>
                                <span><strong><?= e($fret['type']) ?></strong> – <?= e($fret['libelle']) ?></span>
                                <?php if ($fret['danger']): ?><span class="badge badge-danger">Dangereux</span><?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="help">Sans case cochée, le quai accepte tous les frets.</p>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?page=quais" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><?= icon('save') ?><?= $modification ? 'Enregistrer' : 'Créer le quai' ?></button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

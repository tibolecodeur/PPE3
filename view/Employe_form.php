<?php
// Formulaire commun ajout / modification d'employé. Variables : $employe, $error.
$estModification = isset($employe['id_employee']);
$titrePage = $estModification ? 'Modifier ' . $employe['prenom'] . ' ' . $employe['nom'] : 'Nouvel employé';
$contenuEtroit = true;
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=employes"><?= icon('arrow-left') ?>Employés</a>
        <h1><?= e($titrePage) ?></h1>
    </div>
</div>

<?= alerte('danger', $error ?? '') ?>

<div class="card">
    <div class="card-body">
        <form method="POST" class="form">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="field">
                    <label for="nom">Nom <span class="required" aria-hidden="true">*</span></label>
                    <input class="input" type="text" id="nom" name="nom" value="<?= e($employe['nom']) ?>" required maxlength="50" autocomplete="family-name">
                </div>
                <div class="field">
                    <label for="prenom">Prénom <span class="required" aria-hidden="true">*</span></label>
                    <input class="input" type="text" id="prenom" name="prenom" value="<?= e($employe['prenom']) ?>" required maxlength="50" autocomplete="given-name">
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="telephone">Téléphone <span class="required" aria-hidden="true">*</span></label>
                    <input class="input" type="tel" id="telephone" name="telephone" value="<?= e($employe['num_tel']) ?>" required maxlength="20" autocomplete="tel">
                </div>
                <div class="field">
                    <label for="role">Rôle <span class="required" aria-hidden="true">*</span></label>
                    <select class="select" id="role" name="role" required>
                        <option value="pilote" <?= $employe['role'] === 'pilote' ? 'selected' : '' ?>>Pilote</option>
                        <option value="docker" <?= $employe['role'] === 'docker' ? 'selected' : '' ?>>Docker</option>
                    </select>
                    <?php if ($estModification): ?><p class="help">Le rôle ne peut plus changer une fois l'employé affecté à une escale.</p><?php endif; ?>
                </div>
            </div>
            <div class="form-actions">
                <a href="index.php?page=employes" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><?= icon('save') ?><?= $estModification ? 'Enregistrer' : "Ajouter l'employé" ?></button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

<?php
$titrePage = 'Nouveau poste';
$contenuEtroit = true;
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);
$idQuai = (int)$quai->getId_quai();
require __DIR__ . '/layout/header.php';
?>

<div class="page-header">
    <div>
        <a class="back-link" href="index.php?page=postes&id_quai=<?= $idQuai ?>"><?= icon('arrow-left') ?><?= e($quai->getNom()) ?></a>
        <h1>Nouveau poste d'accostage</h1>
    </div>
</div>

<?= alerte('danger', $erreur) ?>

<div class="card">
    <div class="card-body">
        <form method="POST" class="form">
            <?= csrf_field() ?>
            <div class="field">
                <label for="quai">Quai</label>
                <input class="input" type="text" id="quai" value="<?= e($quai->getNom()) ?>" readonly>
                <p class="help">Le numéro du poste est attribué automatiquement.</p>
            </div>
            <div class="form-actions">
                <a href="index.php?page=postes&id_quai=<?= $idQuai ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><?= icon('plus') ?>Créer le poste</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

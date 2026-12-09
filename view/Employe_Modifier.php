<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier un employé</title>
</head>
<body>

<h2>Modifier un employé</h2>

<?php if (!empty($error)): ?>
    <p role="alert" style="color:#b71c1c;"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= e($employe['nom']) ?>" required><br><br>
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= e($employe['prenom']) ?>" required><br><br>
    <label for="telephone">Téléphone :</label>
    <input type="tel" id="telephone" name="telephone" value="<?= e($employe['num_tel']) ?>" required><br><br>
    <label for="role">Rôle :</label>
    <select id="role" name="role" required>
        <option value="pilote" <?= $employe['role'] === 'pilote' ? 'selected' : '' ?>>Pilote</option>
        <option value="docker" <?= $employe['role'] === 'docker' ? 'selected' : '' ?>>Docker</option>
    </select><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="index.php?page=employes">Retour</a>

</body>
</html>

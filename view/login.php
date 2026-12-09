<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion – Port de La Rochelle</title>
    <link rel="stylesheet" href="public/css/app.css">
</head>
<body>
<div class="login-page">
    <div class="login-visual" aria-hidden="true">
        <h1>Port de La Rochelle</h1>
        <p>Planification des escales, des postes d'accostage et des équipes portuaires.</p>
    </div>

    <main class="login-panel">
        <div class="login-box">
            <div class="brand-mark"><?= icon('anchor') ?> Gestion des escales</div>
            <div>
                <h2>Connexion</h2>
                <p class="help" style="margin-top:4px">Accès réservé au personnel du port.</p>
            </div>

            <?= alerte('danger', $error ?? '') ?>

            <form method="post" class="form">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="user">Identifiant</label>
                    <input class="input" type="text" name="user" id="user" value="<?= e($_POST['user'] ?? '') ?>" autocomplete="username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <input class="input" type="password" name="password" id="password" autocomplete="current-password" required>
                </div>
                <button type="submit" name="login" id="login-btn" class="btn btn-primary">Se connecter</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>

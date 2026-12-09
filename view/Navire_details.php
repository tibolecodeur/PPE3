<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du navire - Port de La Rochelle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }
        input[readonly] {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            margin-right: 10px;
        }
        input[type="checkbox"][disabled] {
            cursor: not-allowed;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .checkbox-group label {
            margin-bottom: 0;
            cursor: pointer;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        button.btn {
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .info-group {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 16px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Détails du navire</h2>

        <div class="info-group">
            <div class="info-label">Nom</div>
            <div class="info-value"><?= e($navire['nom']) ?></div>
        </div>

        <div class="info-group">
            <div class="info-label">Statut</div>
            <div class="info-value">
                <?php if ($navire['autorise']): ?>
                    <span class="badge badge-success">✓ Autorisé</span>
                <?php else: ?>
                    <span class="badge badge-danger">✗ Non autorisé</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="info-group">
            <div class="info-label">Dimensions</div>
            <div class="info-value">
                Longueur : <?= e($navire['longueur']) ?> m |
                Largeur : <?= e($navire['largeur']) ?> m |
                Tirant d'eau : <?= e($navire['tirant_eau']) ?> m
            </div>
        </div>

        <div class="info-group">
            <div class="info-label">Capacité</div>
            <div class="info-value"><?= e($navire['capacite']) ?> tonnes</div>
        </div>

        <div class="info-group">
            <div class="info-label">Équipements</div>
            <div class="info-value">
                <?php if ($navire['propulseur']): ?>
                    <span class="badge badge-success">Propulseur</span>
                <?php endif; ?>
                <?php if ($navire['remorqueur']): ?>
                    <span class="badge badge-success">Remorqueur</span>
                <?php endif; ?>
                <?php if (!$navire['propulseur'] && !$navire['remorqueur']): ?>
                    <span style="color: #999;">Aucun équipement spécial</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="info-group">
            <div class="info-label">Type de fret</div>
            <div class="info-value"><?= $fret ? e($fret['type'] . ' - ' . $fret['libelle']) : '-' ?></div>
        </div>

        <div class="info-group">
            <div class="info-label">Armateur</div>
            <div class="info-value"><?= $armateur ? e(trim($armateur['nom'] . ' ' . $armateur['prenom'])) : '-' ?></div>
        </div>

        <div class="info-group">
            <div class="info-label">Port d'attache</div>
            <div class="info-value"><?= $port ? e($port['nom'] . ' - ' . $port['ville']) : '-' ?></div>
        </div>

        <div class="btn-group">
            <a href="index.php?page=navires" class="btn btn-secondary">Retour à la liste</a>
            <a href="index.php?page=navire_modifier&id_navire=<?= (int)$navire['id_navire'] ?>" class="btn btn-primary">Modifier</a>
        </div>
    </div>
</body>
</html>

<?php
// Fonctions utilitaires communes à toutes les pages.

// Échappe une valeur pour l'afficher dans du HTML (protection XSS).
function e($valeur): string {
    return htmlspecialchars((string)($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

// Jeton anti-CSRF, un par session.
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Champ caché à placer dans chaque formulaire POST.
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valide(): bool {
    return is_string($_POST['csrf_token'] ?? null)
        && hash_equals(csrf_token(), $_POST['csrf_token']);
}

// Icône SVG (Lucide, public/icons) insérée dans le HTML ; décorative pour les lecteurs d'écran.
function icon(string $nom, string $classe = ''): string {
    static $cache = [];
    if (!isset($cache[$nom])) {
        $fichier = __DIR__ . '/../public/icons/' . basename($nom) . '.svg';
        $cache[$nom] = is_file($fichier) ? trim(file_get_contents($fichier)) : '';
    }
    $attributs = 'class="icon' . ($classe !== '' ? ' ' . e($classe) : '') . '" aria-hidden="true" focusable="false"';
    return preg_replace('/^<svg /', '<svg ' . $attributs . ' ', $cache[$nom], 1);
}

// Message de retour (succès, erreur, info), annoncé aux lecteurs d'écran.
function alerte(string $type, ?string $message): string {
    if ($message === null || $message === '') {
        return '';
    }
    $icones = ['success' => 'circle-check', 'danger' => 'circle-x', 'info' => 'info', 'warning' => 'info'];
    $role = $type === 'danger' ? 'alert' : 'status';
    return '<div class="alert alert-' . e($type) . '" role="' . $role . '">' . icon($icones[$type] ?? 'info') . '<span>' . e($message) . '</span></div>';
}

// Bouton de suppression : envoyé en POST avec le jeton CSRF, après confirmation.
function bouton_supprimer(string $url, string $confirmation, string $classe = 'btn btn-danger btn-sm', string $libelle = ''): string {
    $libelle = $libelle !== '' ? $libelle : icon('trash') . '<span>Supprimer</span>';
    return '<form method="post" action="' . e($url) . '" class="form-inline" onsubmit="return confirm(' . e(json_encode($confirmation)) . ');">'
        . csrf_field()
        . '<button type="submit" class="' . e($classe) . '">' . $libelle . '</button>'
        . '</form>';
}

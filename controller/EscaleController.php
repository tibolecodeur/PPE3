<?php
require_once __DIR__ . "/../model/EscaleModel.php";

const CHAMPS_ESCALE = ['date_arrive', 'date_depart', 'id_fret', 'id_docker', 'id_pilote1', 'id_pilote2', 'id_poste_accostage', 'id_navire'];

function afficherEscales() {
    $escales = getEscales();
    require __DIR__ . "/../view/Escale_liste.php";
}

// Valeurs saisies dans le formulaire (chaîne vide si absentes).
function lireFormulaireEscale() {
    $valeurs = [];
    foreach (CHAMPS_ESCALE as $champ) {
        $valeurs[$champ] = is_string($_POST[$champ] ?? null) ? trim($_POST[$champ]) : '';
    }
    return $valeurs;
}

function creerEscale() {
    $listes = getListesEscale();
    $valeurs = array_fill_keys(CHAMPS_ESCALE, '');
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $valeurs = lireFormulaireEscale();
        $erreurs = validerEscale($valeurs, $listes);
        if (!$erreurs) {
            insertEscale(...array_values($valeurs));
            header("Location: index.php?page=escales&success=" . urlencode("Escale créée avec succès"));
            exit;
        }
    }

    $titre = "Créer une escale";
    require __DIR__ . "/../view/Escale_form.php";
}

function afficherEscale($id_escale) {
    $escale = getEscaleById($id_escale);
    if (!$escale) die("Escale introuvable.");
    require __DIR__ . "/../view/Escale_details.php";
}

function modifierEscale($id_escale) {
    $escale = getEscaleById($id_escale);
    if (!$escale) die("Escale introuvable.");

    $listes = getListesEscale();
    $erreurs = [];
    $valeurs = [
        'date_arrive' => $escale['date_arrive'],
        'date_depart' => $escale['date_depart'],
        'id_fret' => $escale['id_fret'],
        'id_docker' => $escale['id_employee'],
        'id_pilote1' => $escale['id_employee_1'],
        'id_pilote2' => $escale['id_employee_2'],
        'id_poste_accostage' => $escale['id_poste_accostage'],
        'id_navire' => $escale['id_navire'],
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $valeurs = lireFormulaireEscale();
        $erreurs = validerEscale($valeurs, $listes, (int)$id_escale);
        if (!$erreurs) {
            updateEscale($id_escale, ...array_values($valeurs));
            header("Location: index.php?page=escales&success=" . urlencode("Escale modifiée avec succès"));
            exit;
        }
    }

    $titre = "Modifier l'escale #" . (int)$id_escale;
    require __DIR__ . "/../view/Escale_form.php";
}

function supprimerEscale($id_escale) {
    deleteEscale($id_escale);
    header("Location: index.php?page=escales&success=" . urlencode("Escale supprimée"));
    exit;
}
?>

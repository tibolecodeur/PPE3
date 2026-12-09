<?php
require_once __DIR__ . "/../model/EmployeModel.php";

function afficherEmployes() {
    $employes = getEmployes();
    $message = isset($_GET['deleted']) ? 'Employé supprimé avec succès' : '';
    require __DIR__ . "/../view/Employe_liste.php";
}

// Lit et valide le formulaire employé. Renvoie [données, message d'erreur ou ''].
function lireFormulaireEmploye() {
    $data = [
        'nom'       => trim($_POST['nom'] ?? ''),
        'prenom'    => trim($_POST['prenom'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'role'      => $_POST['role'] ?? '',
    ];
    if ($data['nom'] === '' || $data['prenom'] === '' || $data['telephone'] === '') {
        return [$data, 'Le nom, le prénom et le téléphone sont obligatoires.'];
    }
    if (!in_array($data['role'], ROLES_EMPLOYE, true)) {
        return [$data, 'Rôle invalide.'];
    }
    return [$data, ''];
}

function ajouterEmploye() {
    $error = '';
    $employe = ['nom' => '', 'prenom' => '', 'num_tel' => '', 'role' => 'pilote'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $error] = lireFormulaireEmploye();
        if ($error === '') {
            insertEmploye($data['nom'], $data['prenom'], $data['telephone'], $data['role']);
            header("Location: index.php?page=employes");
            exit;
        }
        $employe = ['nom' => $data['nom'], 'prenom' => $data['prenom'], 'num_tel' => $data['telephone'], 'role' => $data['role']];
    }
    require __DIR__ . "/../view/Employe_Ajouter.php";
}

function modifierEmploye($id) {
    $employe = getEmployeById($id);
    if (!$employe) die("Employé introuvable.");
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $error] = lireFormulaireEmploye();
        if ($error === '') {
            if (updateEmploye($id, $data['nom'], $data['prenom'], $data['telephone'], $data['role'])) {
                header("Location: index.php?page=employes");
                exit;
            }
            $error = "Impossible de changer le rôle : cet employé est déjà affecté à des escales.";
        }
        $employe = array_merge($employe, ['nom' => $data['nom'], 'prenom' => $data['prenom'], 'num_tel' => $data['telephone'], 'role' => $data['role']]);
    }

    require __DIR__ . "/../view/Employe_Modifier.php";
}

function supprimerEmploye($id) {
    if (!deleteEmploye($id)) {
        $message = "Impossible : cet employé est affecté à une escale.";
        $employes = getEmployes();
        require __DIR__ . "/../view/Employe_liste.php";
        return;
    }

    header("Location: index.php?page=employes&deleted=1");
    exit;
}
?>

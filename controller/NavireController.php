<?php
// controller/NavireController.php
require_once __DIR__ . '/../model/NavireModel.php';

// Fonction pour afficher la liste des navires
function afficherNavires() {
    $navires = getNavires();
    require __DIR__ . '/../view/navires.php';
}

// Fonction pour créer un navire
function creerNavire() {
    $error = '';
    $success = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération et nettoyage des données
        $nom = trim($_POST['nom'] ?? '');
        $autorise = !empty($_POST['autorise']) ? 1 : 0;
        $longueur = floatval($_POST['longueur'] ?? 0);
        $largeur = floatval($_POST['largeur'] ?? 0);
        $tirant_eau = floatval($_POST['tirant_eau'] ?? 0);
        $capacite = floatval($_POST['capacite'] ?? 0);
        $propulseur = !empty($_POST['propulseur']) ? 1 : 0;
        $remorqueur = !empty($_POST['remorqueur']) ? 1 : 0;
        $id_fret = !empty($_POST['id_fret']) ? intval($_POST['id_fret']) : null;
        $id_armateur = !empty($_POST['id_armateur']) ? intval($_POST['id_armateur']) : null;
        $id_port = !empty($_POST['id_port']) ? intval($_POST['id_port']) : null;
        
        // Validation basique
        if (empty($nom)) {
            $error = 'Le nom du navire est obligatoire';
        } else {
            try {
                insertNavire($nom, $autorise, $longueur, $largeur, $tirant_eau, $capacite, $propulseur, $remorqueur, $id_fret, $id_armateur, $id_port);
                header('Location: index.php?page=navires&success=' . urlencode('Navire créé avec succès'));
                exit;
            } catch (PDOException $e) {
                error_log($e);
                $error = 'Erreur lors de la création du navire.';
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
    
    // Récupérer les données pour les listes déroulantes
    $frets = getAllFrets();
    $armateurs = getAllArmateurs();
    $ports = getAllPorts();
    
    // Afficher le formulaire
    require __DIR__ . '/../view/Navire_create.php';
}

// Fonction pour afficher les détails d'un navire
function afficherNavire($id_navire) {
    $navire = getNavireById($id_navire);
    
    if (!$navire) {
        header('Location: index.php?page=navires&error=' . urlencode('Navire non trouvé'));
        exit;
    }
    
    // Libellés lisibles à la place des identifiants
    $fret = array_column(getAllFrets(), null, 'id_fret')[$navire['id_fret']] ?? null;
    $armateur = array_column(getAllArmateurs(), null, 'id')[$navire['id']] ?? null;
    $port = array_column(getAllPorts(), null, 'id_port')[$navire['id_port']] ?? null;
    
    require __DIR__ . '/../view/Navire_details.php';
}

// Fonction pour modifier un navire
function modifierNavire($id_navire) {
    $navire = getNavireById($id_navire);
    $error = '';
    $success = '';
    
    if (!$navire) {
        header('Location: index.php?page=navires&error=' . urlencode('Navire non trouvé'));
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $autorise = !empty($_POST['autorise']) ? 1 : 0;
        $longueur = floatval($_POST['longueur'] ?? 0);
        $largeur = floatval($_POST['largeur'] ?? 0);
        $tirant_eau = floatval($_POST['tirant_eau'] ?? 0);
        $capacite = floatval($_POST['capacite'] ?? 0);
        $propulseur = !empty($_POST['propulseur']) ? 1 : 0;
        $remorqueur = !empty($_POST['remorqueur']) ? 1 : 0;
        $id_fret = !empty($_POST['id_fret']) ? intval($_POST['id_fret']) : null;
        $id_armateur = !empty($_POST['id_armateur']) ? intval($_POST['id_armateur']) : null;
        $id_port = !empty($_POST['id_port']) ? intval($_POST['id_port']) : null;
        
        if (empty($nom)) {
            $error = 'Le nom du navire est obligatoire';
        } else {
            try {
                updateNavire($id_navire, $nom, $autorise, $longueur, $largeur, $tirant_eau, $capacite, $propulseur, $remorqueur, $id_fret, $id_armateur, $id_port);
                header('Location: index.php?page=navires&success=' . urlencode('Navire modifié avec succès'));
                exit;
            } catch (PDOException $e) {
                error_log($e);
                $error = 'Erreur lors de la modification du navire.';
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
    
    // Récupérer les données pour les listes déroulantes
    $frets = getAllFrets();
    $armateurs = getAllArmateurs();
    $ports = getAllPorts();
    
    require __DIR__ . '/../view/Navire_modifier.php';
}

// Fonction pour supprimer un navire
function supprimerNavire($id_navire) {
    $nbEscales = countEscalesByNavire($id_navire);
    if ($nbEscales > 0) {
        header('Location: index.php?page=navires&error=' . urlencode("Suppression impossible : ce navire est utilisé par $nbEscales escale(s)."));
        exit;
    }

    try {
        deleteNavire($id_navire);
        header('Location: index.php?page=navires&success=' . urlencode('Navire supprimé avec succès'));
    } catch (PDOException $e) {
        error_log($e);
        header('Location: index.php?page=navires&error=' . urlencode('Erreur lors de la suppression du navire.'));
    }
    exit;
}
?>
<?php
session_start(); // Démarrer la session dès le début

require_once "controller/EmployeController.php";
require_once "controller/EscaleController.php";
require_once "controller/NavireController.php";
require_once "controller/ArmateurController.php";
require_once 'controller/LoginController.php';
require_once 'model/SessionModel.php';
require_once "config/config.php";
require_once "config/helpers.php";

// Filet de sécurité : aucune erreur technique (SQL, chemins...) n'est montrée à l'utilisateur.
set_exception_handler(function (Throwable $e) {
    error_log($e);
    http_response_code(500);
    echo "Une erreur est survenue. Veuillez réessayer ou contacter l'administrateur.";
});

$page = $_GET['page'] ?? "login";

// Tout envoi de formulaire doit porter le jeton CSRF de la session.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_valide()) {
    http_response_code(400);
    exit("Requête invalide ou expirée. Rechargez la page et réessayez.");
}

// Les suppressions ne sont acceptées qu'en POST (jamais via un simple lien).
$pagesSuppression = ['supprimerEmploye', 'escale_supprimer', 'navire_supprimer', 'armateur_supprimer', 'supprimer_quai', 'supprimer_poste'];
if (in_array($page, $pagesSuppression, true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Méthode non autorisée.");
}

// Gestion de la déconnexion
if (isset($_POST['action']) && $_POST['action'] === 'logout') {
    $sessionModel = new SessionModel();
    $sessionModel->destroySession();
    header('Location: index.php?page=login');
    exit;
}

// Si pas connecté et pas sur la page login, rediriger vers login
$sessionModel = new SessionModel();
if (!$sessionModel->isLoggedIn() && $page !== 'login') {
    header('Location: index.php?page=login');
    exit;
}

$database = new Database();
$db = $database->getInstance();

switch ($page) {
    case "login":
        $loginController = new LoginController();
        $loginController->handleRequest();
        break;
    
    case "accueil":
        require "view/accueil.php";
        break;
        
    // ---------------- EMPLOYES ----------------
    case "employes":
        afficherEmployes();
        break;
    case "ajouterEmploye":
        ajouterEmploye();
        break;
    case "modifierEmploye":
        if (!isset($_GET['id'])) die("ID manquant");
        modifierEmploye((int)$_GET['id']);
        break;
    case "supprimerEmploye":
        if (!isset($_GET['id'])) die("ID manquant");
        supprimerEmploye((int)$_GET['id']);
        break;

    // ---------------- ESCALES ----------------
    case "escales":
        afficherEscales();
        break;
    case "escale_create":
        creerEscale();
        break;
    case "escale_details":
        if (!isset($_GET['id_escale'])) die("ID escale manquant");
        afficherEscale((int)$_GET['id_escale']);
        break;
    case "escale_modifier":
        if (!isset($_GET['id_escale'])) die("ID escale manquant");
        modifierEscale((int)$_GET['id_escale']);
        break;
    case "escale_supprimer":
        if (!isset($_GET['id_escale'])) die("ID escale manquant");
        supprimerEscale((int)$_GET['id_escale']);
        break;

    // ---------------- NAVIRES ----------------
    case "navires":
        afficherNavires();
        break;
    case "navire_create":
        creerNavire();
        break;
    case "navire_details":
        if (!isset($_GET['id_navire'])) die("ID navire manquant");
        afficherNavire((int)$_GET['id_navire']);
        break;
    case "navire_modifier":
        if (!isset($_GET['id_navire'])) die("ID navire manquant");
        modifierNavire((int)$_GET['id_navire']);
        break;
    case "navire_supprimer":
        if (!isset($_GET['id_navire'])) die("ID navire manquant");
        supprimerNavire((int)$_GET['id_navire']);
        break;

    // ---------------- ARMATEURS ----------------
    case "armateurs":
        afficherArmateurs();
        break;
    case "armateur_create":
        creerArmateur();
        break;
    case "armateur_details":
        if (!isset($_GET['id_armateur'])) die("ID armateur manquant");
        afficherArmateur((int)$_GET['id_armateur']);
        break;
    case "armateur_modifier":
        if (!isset($_GET['id_armateur'])) die("ID armateur manquant");
        modifierArmateur((int)$_GET['id_armateur']);
        break;
    case "armateur_supprimer":
        if (!isset($_GET['id_armateur'])) die("ID armateur manquant");
        supprimerArmateur((int)$_GET['id_armateur']);
        break;

    // ---------------- QUAIS ----------------
    case "quais":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->listeQuais();
        break;
        
    case "postes":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->listePostes();
        break;
        
    case "creer_quai":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->creerQuai();
        break;
        
    case "modifier_quai":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->modifierQuai();
        break;
        
    case "supprimer_quai":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->supprimerQuai();
        break;
        
    case "creer_poste":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->creerPoste();
        break;
        
    case "supprimer_poste":
        require_once 'controller/QuaiController.class.php';
        $controller = new QuaiController($db);
        $controller->supprimerPoste();
        break;

    default:
        echo "Page non trouvée.";
}
?>

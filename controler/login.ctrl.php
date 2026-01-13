<?php
// controler/login.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

$view = new View();
$userDao = new UtilisateurDAO();
$feedback = "";

// ========================================================================
// 1. TRAITEMENT DU FORMULAIRE (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $seRappeler = isset($_POST['seRappeler']);

    // Récupération de l'utilisateur via le DAO
    $user = $userDao->getByEmail($mail);

    // Vérification des identifiants
    if ($user !== null && $user->verifierMotDePasse($mdp)) {
        // Authentification réussie
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_nom'] = $user->getNom();

        // Gestion du cookie "Se rappeler"
        if ($seRappeler) {
            setcookie("user_email", $mail, time() + (30 * 24 * 3600), "/");
        }

        // Redirection vers le budget (ou choix famille si nécessaire)
        header("Location: budget.ctrl.php");
        exit();
    } else {
        // Échec : on définit un message pour la vue
        $feedback = "Email ou mot de passe incorrect.";
    }
}

// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET)
// ========================================================================
$view->assign("erreur", $feedback);
$view->display("login.view.php"); 
?>
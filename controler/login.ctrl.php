<?php
// controler/login.ctrl.php


session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/Application.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

$view = new View();
$app = Application::getInstance(); // On utilise l'instance unique
$feedback = "";

// ========================================================================
// 1. TRAITEMENT DU FORMULAIRE (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $seRappeler = isset($_POST['seRappeler']);

    // --- CHANGEMENT : On délègue l'authentification à l'Application ---
    $user = $app->authentifier($mail, $mdp);

    if ($user !== null) {
        // Authentification réussie
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_nom'] = $user->getNom();

        // Gestion du cookie "Se rappeler"
        if ($seRappeler) {
            setcookie("user_email", $mail, time() + (30 * 24 * 3600), "/");
        }

        // Redirection vers le budget
        header("Location: choixFamille.ctrl.php");
        exit();
    } else {
        // Échec
        $feedback = "Email ou mot de passe incorrect.";
    }
}

// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET)
// ========================================================================
$view->assign("erreur", $feedback);
$view->display("login.view.php"); 
?>
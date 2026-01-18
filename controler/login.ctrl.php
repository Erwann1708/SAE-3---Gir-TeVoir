<?php
// controler/login.ctrl.php

session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/Application.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

$view = new View();
$app = Application::getInstance(); 
$feedback = "";

// Initialisation du tableau pour la persistance des données
$saisie = ['mail' => ''];

// ========================================================================
// 1. TRAITEMENT DU FORMULAIRE (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $seRappeler = isset($_POST['seRappeler']);

    // On sauvegarde l'email saisi pour le renvoyer à la vue
    $saisie['mail'] = $mail;

    // --- Authentification via l'Application ---
    $user = $app->authentifier($mail, $mdp);

    if ($user !== null) {
        // Authentification réussie
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_nom'] = $user->getNom();

        // Gestion du cookie "Se rappeler"
        if ($seRappeler) {
            setcookie("user_email", $mail, time() + (30 * 24 * 3600), "/");
        }

        // Redirection vers le choix de famille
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
$view->assign("saisie", $saisie); // On passe les données saisies à la vue
$view->display("login.view.php"); 
?>
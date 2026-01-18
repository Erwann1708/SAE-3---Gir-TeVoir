<?php
// controler/choixFamille.ctrl.php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/FDAO.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");

// Sécurité : Si pas connecté, retour login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.ctrl.php");
    exit();
}

$familleDao = new FamilleDAO();
$userDao = new UtilisateurDAO(); // Ajout du DAO Utilisateur
$userId = $_SESSION['user_id'];
$view = new View();

// Récupérer toutes les familles de l'utilisateur
$mesFamilles = $familleDao->getToutesLesFamilles($userId);

// Récupérer les infos de l'utilisateur connecté (pour le "Bonjour Prénom")
$currentUser = $userDao->getById($userId);
$prenomAffichage = $currentUser ? $currentUser->getPrenom() : "Utilisateur";

// ========================================================================
// CAS 1 : TRAITEMENT DU CHOIX (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['famille_id'])) {
    $choixId = (int)$_POST['famille_id'];
    
    $selectedFamille = null;
    foreach($mesFamilles as $fam) {
        if ($fam['famille_id'] == $choixId) {
            $selectedFamille = $fam;
            break;
        }
    }

    if ($selectedFamille) {
        $_SESSION['famille_id'] = $selectedFamille['famille_id'];
        $_SESSION['famille_nom'] = $selectedFamille['nom'];
        $_SESSION['role_famille'] = $selectedFamille['role'];

        header("Location: home.ctrl.php"); 
        exit();
    } else {
        $view->assign("erreur", "Famille invalide ou accès refusé.");
    }
}

// ========================================================================
// CAS 2 : AUTOMATISATION (Si une seule famille)
// ========================================================================
if (count($mesFamilles) === 1) {
    $uniqueFamille = $mesFamilles[0];
    $_SESSION['famille_id'] = $uniqueFamille['famille_id'];
    $_SESSION['famille_nom'] = $uniqueFamille['nom'];
    $_SESSION['role_famille'] = $uniqueFamille['role'];
    
    header("Location: home.ctrl.php");
    exit();
}

// ========================================================================
// CAS 3 : AFFICHAGE
// ========================================================================
$view->assign("familles", $mesFamilles);
$view->assign("user_prenom", $prenomAffichage); // On passe le vrai prénom
$view->display("choixFamille.view.php");
?>
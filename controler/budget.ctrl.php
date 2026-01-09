<?php
// Démarrage de la session
session_start();

// 1. INCLUSIONS
include_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/DepenseDAO.php");
require_once(__DIR__."/../model/Depense.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php"); // Nécessaire pour la désérialisation en session
require_once(__DIR__."/../model/Famille.class.php");

// 2. INITIALISATION
$view = new View();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();

// ========================================================================
// CHOIX DU MODE DE FONCTIONNEMENT
// ========================================================================

/* // --- MODE NORMAL (PRODUCTION) : A DÉCOMMENTER QUAND LA CONNEXION MARCHE ---
// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur'])) {
    header("Location: login.ctrl.php");
    exit();
}

// 2. Récupérer l'utilisateur et sa famille
$user = $_SESSION['utilisateur'];
$mesFamilles = $user->getFamilles();

if (empty($mesFamilles)) {
    // Si l'utilisateur n'a pas de famille, on peut rediriger ou afficher une erreur
    // Pour l'instant, on arrête tout
    die("Erreur : Vous n'avez pas de famille associée.");
}

// On prend la première famille par défaut
$maFamille = $mesFamilles[0];
$familleId = $maFamille->getId();
$userId = $user->getId();
*/


// --- MODE DÉVELOPPEUR (ACTUEL) : ID FORCÉS ---
// A SUPPRIMER une fois que le bloc du dessus fonctionne
$familleId = 1; 
$userId = 1; 
// ---------------------------------------------


// ========================================================================
// 3. TRAITEMENT DU FORMULAIRE (AJOUT DÉPENSE)
// ========================================================================
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_depense') {
    $titre = $_POST['titre'];
    $montant = (float)$_POST['montant'];
    $categorie = $_POST['categorie']; 
    
    // On récupère le budget pour avoir son ID
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    
    if ($budgetTemp) {
        $nouvelleDepense = new Depense($titre, $montant, $categorie);
        // On sauvegarde en base
        $depenseDao->save($budgetTemp->getId(), $userId, $nouvelleDepense);
    }
    
    // Pattern PRG (Post-Redirect-Get) pour éviter le renvoi du formulaire
    header("Location: budget.ctrl.php");
    exit();
}

// ========================================================================
// 4. RÉCUPÉRATION ET AFFICHAGE (GET)
// ========================================================================

// Récupération du budget
$leBudget = $budgetDao->getByFamilleId($familleId);

// Création automatique si inexistant (Sécurité)
if ($leBudget === null) {
    $budgetDao->create($familleId);
    $leBudget = $budgetDao->getByFamilleId($familleId);
}

// Envoi à la vue
$view->assign("budget", $leBudget);
$view->display("budget.view.php");
?>
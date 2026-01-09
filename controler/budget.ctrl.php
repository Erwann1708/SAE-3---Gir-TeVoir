<?php
// controler/budget.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

include_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/DepenseDAO.php");
require_once(__DIR__."/../model/Depense.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php"); 
require_once(__DIR__."/../model/Famille.class.php");

$view = new View();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();

$familleId = 1; 
$userId = 1; 

// ========================================================================
// 1. TRAITEMENT DES FORMULAIRES (POST)
// ========================================================================

// A. AJOUTER DÉPENSE (Montant Positif)
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_depense') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']); // On force le positif
    $categorie = $_POST['categorie']; 
    
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $nouvelleDepense = new Depense($titre, $montant, $categorie);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouvelleDepense);
    }
    header("Location: budget.ctrl.php");
    exit();
}

// B. AJOUTER REVENU (Montant Négatif en BD pour le différencier)
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_revenu') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']); 
    $categorie = $_POST['categorie']; // On doit mettre une catégorie valide BD
    
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        // ASTUCE : On stocke en NÉGATIF pour dire "C'est un revenu"
        $montantNegatif = -1 * $montant; 
        $nouveauRevenu = new Depense($titre, $montantNegatif, $categorie);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouveauRevenu);
    }
    header("Location: budget.ctrl.php");
    exit();
}

// C. SUPPRIMER
if (isset($_POST['action']) && $_POST['action'] === 'supprimer_depense') {
    $idDepense = (int)$_POST['id_depense'];
    $depenseDao->delete($idDepense); 
    header("Location: budget.ctrl.php");
    exit();
}

// D. MODIFIER
if (isset($_POST['action']) && $_POST['action'] === 'modifier_depense') {
    $id = (int)$_POST['id_depense'];
    $titre = $_POST['titre'];
    $montant = (float)$_POST['montant'];
    $categorie = $_POST['categorie'];
    
    // Si c'est un revenu (input hidden is_revenu=1), on remet le moins
    $isRevenu = isset($_POST['is_revenu']) && $_POST['is_revenu'] == '1';
    $montantFinal = $isRevenu ? (-1 * abs($montant)) : abs($montant);

    $depenseModifiee = new Depense($titre, $montantFinal, $categorie);
    $depenseModifiee->setId($id);
    $depenseDao->update($depenseModifiee);
    
    header("Location: budget.ctrl.php");
    exit();
}


// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET) - FILTRES DATE
// ========================================================================

$leBudget = $budgetDao->getByFamilleId($familleId);
if ($leBudget === null) {
    $budgetDao->create($familleId);
    $leBudget = $budgetDao->getByFamilleId($familleId);
}

// --- GESTION DATES ---
// Par défaut : 'day' (Jour) et Date d'Aujourd'hui
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'day'; 
$dateRef = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); 

$startDate = $dateRef;
$endDate = $dateRef;

if ($mode === 'month') {
    $startDate = date('Y-m-01', strtotime($dateRef));
    $endDate = date('Y-m-t', strtotime($dateRef));
} elseif ($mode === 'year') {
    $startDate = date('Y-01-01', strtotime($dateRef));
    $endDate = date('Y-12-31', strtotime($dateRef));
}

// --- RÉCUPÉRATION DONNÉES FILTRÉES ---
$mesDepenses = $depenseDao->getByBudgetAndPeriod($leBudget->getId(), $startDate, $endDate);
$leBudget->setDepenses($mesDepenses); // Mise à jour de l'objet pour la vue

// --- CALCUL DES TOTAUX ---
$soldeGlobal = 0.0; 
$stats = [
    'Logement' => 0, 'Vie quotidienne' => 0, 'Santé' => 0, 
    'Transports et véhicules' => 0, 'Loisirs' => 0
];

foreach ($mesDepenses as $depense) {
    $m = $depense->getMontant(); // Peut être positif (Dépense) ou négatif (Revenu)
    
    // 1. Mise à jour du Solde Global
    // Solde = Solde - Dépense.
    // Si m = 50 (Dépense) -> Solde diminue de 50.
    // Si m = -100 (Revenu) -> Solde - (-100) -> Solde augmente de 100.
    $soldeGlobal -= $m; 
    
    // 2. Mise à jour des Catégories (UNIQUEMENT LES DÉPENSES)
    // On ne veut PAS voir les revenus dans les cartes "Courses" ou "Loyer"
    if ($m > 0) {
        $cat = $depense->getCategorie();
        if (isset($stats[$cat])) {
            $stats[$cat] -= $m;
        }
    }
}

// --- ENVOI A LA VUE ---
$view->assign("budget", $leBudget);
$view->assign("soldeGlobal", $soldeGlobal);
$view->assign("stats", $stats);
$view->assign("currentMode", $mode);
$view->assign("currentDate", $dateRef);

$view->display("budget.view.php"); //
?>
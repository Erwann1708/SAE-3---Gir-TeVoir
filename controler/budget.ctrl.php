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
require_once(__DIR__."/../model/Projet.class.php");
require_once(__DIR__."/../model/ProjetDAO.php");

$view = new View();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();
$projetDao = new ProjetDAO();

$familleId = 1; 
$userId = 1; 

// ========================================================================
// 1. TRAITEMENT DES FORMULAIRES (POST)
// ========================================================================

// A. AJOUTER DÉPENSE
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_depense') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']);
    $categorie = $_POST['categorie']; 
    
    // CORRECTION : Récupération de la date
    $date = $_POST['date']; 
    
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        // CORRECTION : On passe la date en 5ème argument (-1 est l'ID temporaire)
        $nouvelleDepense = new Depense($titre, $montant, $categorie, -1, $date);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouvelleDepense);

        $_SESSION['feedback'] = ["Dépense ajoutée avec succès", "success"];
    }
    // Astuce : On recharge la page à la date de l'opération pour la voir
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// B. AJOUTER REVENU
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_revenu') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']); 
    $categorie = $_POST['categorie']; 
    
    // CORRECTION : Récupération de la date
    $date = $_POST['date']; 
    
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $montantNegatif = -1 * $montant; 
        // CORRECTION : On passe la date ici aussi
        $nouveauRevenu = new Depense($titre, $montantNegatif, $categorie, -1, $date);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouveauRevenu);
    
        $_SESSION['feedback'] = ["Revenu ajoutée avec succès", "success"];
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// C. SUPPRIMER
if (isset($_POST['action']) && $_POST['action'] === 'supprimer_depense') {
    $idDepense = (int)$_POST['id_depense'];
    $depenseDao->delete($idDepense); 

    $_SESSION['feedback'] = ["Dépense supprimé avec succès", "success"];

    header("Location: budget.ctrl.php");
    exit();
}

// D. MODIFIER
if (isset($_POST['action']) && $_POST['action'] === 'modifier_depense') {
    $id = (int)$_POST['id_depense'];
    $titre = $_POST['titre'];
    $montant = (float)$_POST['montant'];
    $categorie = $_POST['categorie'];
    
    // CORRECTION : Récupération de la date pour la modification
    $date = $_POST['date']; 
    
    $isRevenu = isset($_POST['is_revenu']) && $_POST['is_revenu'] == '1';
    $montantFinal = $isRevenu ? (-1 * abs($montant)) : abs($montant);

    // CORRECTION : On recrée l'objet avec la bonne date
    $depenseModifiee = new Depense($titre, $montantFinal, $categorie, $id, $date);
    $depenseDao->update($depenseModifiee);

    $_SESSION['feedback'] = ["Modification réussie", "success"];

    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// E. AJOUTER PROJET
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_projet') {
    $nom = $_POST['nom_projet'];
    $cible = abs((float)$_POST['montant_cible']);
    
    // On met 0 par défaut dans la base de données, car le calcul se fera 
    // dynamiquement dans la Vue avec le Solde Global.
    $actuel = 0; 
    
    $date = $_POST['date'] ?? date('Y-m-d'); 

    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $nouveauProjet = new Projet($nom, $cible, $actuel);
        $projetDao->save($budgetTemp->getId(), $nouveauProjet);

        $_SESSION['feedback'] = ["Pojet financier ajouté avec succès", "success"];
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// F. SUPPRIMER PROJET
if (isset($_POST['action']) && $_POST['action'] === 'supprimer_projet') {
    $idProjet = (int)$_POST['id_projet'];
    $projetDao->delete($idProjet);

    $_SESSION['feedback'] = ["Projet financier supprimé avec succès", "success"];

    header("Location: budget.ctrl.php");
    exit();
}

// G. MODIFIER PROJET
if (isset($_POST['action']) && $_POST['action'] === 'modifier_projet') {
    $id = (int)$_POST['id_projet'];
    $nom = $_POST['nom_projet'];
    $cible = abs((float)$_POST['montant_cible']);
    $date = $_POST['date'] ?? date('Y-m-d');

    // On crée un objet temporaire avec les nouvelles infos
    $projetModif = new Projet($nom, $cible, 0, $id); 
    
    // On appelle la méthode update du DAO
    $projetDao->update($projetModif);

    $_SESSION['feedback'] = ["Projet financier modifié avec succès", "success"];
    
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}


// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET)
// ========================================================================

$leBudget = $budgetDao->getByFamilleId($familleId);
if ($leBudget === null) {
    $budgetDao->create($familleId);
    $leBudget = $budgetDao->getByFamilleId($familleId);
}

// --- GESTION DATES ---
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

// On récupère les dépenses
$mesDepenses = $depenseDao->getByBudgetAndPeriod($leBudget->getId(), $startDate, $endDate);
$leBudget->setDepenses($mesDepenses);

// --- CALCUL DES TOTAUX ---
$soldeGlobal = 0.0; 
$stats = [
    'LOYER' => 0, 
    'COURSES' => 0, 
    'MEDICAMENTS' => 0, 
    'DIVERS' => 0, 
    'MATERIEL_MEDICAL' => 0,
    'AIDE' => 0
];

foreach ($mesDepenses as $depense) {
    $m = $depense->getMontant(); // Positif = Dépense, Négatif = Revenu
    
    $soldeGlobal -= $m; 
    
    // Si c'est une dépense, on l'ajoute aux stats (en valeur positive pour l'affichage)
    if ($m > 0) { 
        $cat = $depense->getCategorie();
        if (isset($stats[$cat])) {
            $stats[$cat] -= $m; 
        }
    }
}

$mesProjets = $projetDao->getByBudget($leBudget->getId());
$view->assign("mesProjets", $mesProjets); // On passe la variable à la vue


$view->assign("budget", $leBudget);
$view->assign("soldeGlobal", $soldeGlobal);
$view->assign("stats", $stats);
$view->assign("currentMode", $mode);
$view->assign("currentDate", $dateRef);

$view->display("budget.view.php");
?>
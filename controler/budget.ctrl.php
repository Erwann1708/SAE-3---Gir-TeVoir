<?php
// controler/budget.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/DepenseDAO.php");
require_once(__DIR__."/../model/Depense.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php"); 
require_once(__DIR__."/../model/famille.class.php"); 
require_once(__DIR__."/../model/Projet.class.php");
require_once(__DIR__."/../model/ProjetDAO.php");   
require_once(__DIR__."/../model/FDAO.php");

$view = new View();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();
$projetDao = new ProjetDAO();
$familleDao = new FamilleDAO();

// ========================================================================
// 0. VÉRIFICATION DE LA CONNEXION ET RÉCUPÉRATION DU CONTEXTE
// ========================================================================

// 1. Est-ce que l'utilisateur est connecté ?
if (!isset($_SESSION['user_id'])) {
    header("Location: login.ctrl.php");
    exit();
}

$userId = $_SESSION['user_id'];

// 2. RECUPERATION DE LA FAMILLE ACTIVE
if (isset($_SESSION['famille_id'])) {
    $familleId = $_SESSION['famille_id'];
} else {
    $maFamille = $familleDao->getByUserId($userId);

    if ($maFamille === null) {
        header("Location: choixFamille.ctrl.php");
        exit();
    } else {
        $familleId = $maFamille->getId();
        $_SESSION['famille_id'] = $familleId;
        $_SESSION['famille_nom'] = $maFamille->getNom();
    }
}

// ========================================================================
// 1. TRAITEMENT DES FORMULAIRES (POST)
// ========================================================================

// A. AJOUTER DÉPENSE
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_depense') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']);
    $categorie = $_POST['categorie']; 
    $date = $_POST['date']; 
    
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $nouvelleDepense = new Depense($titre, $montant, $categorie, -1, $date);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouvelleDepense);
        $_SESSION['feedback'] = ["Dépense ajoutée avec succès", "success"];
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// B. AJOUTER REVENU
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_revenu') {
    $titre = $_POST['titre'];
    $montant = abs((float)$_POST['montant']); 
    $categorie = $_POST['categorie']; 
    $date = $_POST['date']; 
    
    // --- GESTION SALAIRE (Tag dans le titre) ---
    if ($categorie === 'SALAIRE') {
        $categorie = 'DIVERS';
        $titre = "[SALAIRE] " . $titre;
    }

    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $montantNegatif = -1 * $montant; 
        $nouveauRevenu = new Depense($titre, $montantNegatif, $categorie, -1, $date);
        $depenseDao->save($budgetTemp->getId(), $userId, $nouveauRevenu);
        $_SESSION['feedback'] = ["Revenu ajouté avec succès", "success"];
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// C. SUPPRIMER DÉPENSE
if (isset($_POST['action']) && $_POST['action'] === 'supprimer_depense') {
    $idDepense = (int)$_POST['id_depense'];
    $depenseDao->delete($idDepense); 
    $_SESSION['feedback'] = ["Dépense supprimée avec succès", "success"];
    header("Location: budget.ctrl.php");
    exit();
}

// D. MODIFIER DÉPENSE / REVENU
if (isset($_POST['action']) && $_POST['action'] === 'modifier_depense') {
    $id = (int)$_POST['id_depense'];
    $titre = $_POST['titre'];
    $montant = (float)$_POST['montant'];
    $categorie = $_POST['categorie'];
    $date = $_POST['date']; 
    
    // --- GESTION SALAIRE (Tag dans le titre) ---
    if ($categorie === 'SALAIRE') {
        $categorie = 'DIVERS';
        $titre = "[SALAIRE] " . $titre;
    }
    
    $isRevenu = isset($_POST['is_revenu']) && $_POST['is_revenu'] == '1';
    $montantFinal = $isRevenu ? (-1 * abs($montant)) : abs($montant);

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
    $actuel = 0; 
    $date = $_POST['date'] ?? date('Y-m-d'); 

    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    if ($budgetTemp) {
        $nouveauProjet = new Projet($nom, $cible, $actuel);
        $projetDao->save($budgetTemp->getId(), $nouveauProjet);
        $_SESSION['feedback'] = ["Projet financier ajouté avec succès", "success"];
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// F. SUPPRIMER PROJET (ANNULATION AVEC REMBOURSEMENT)
if (isset($_POST['action']) && $_POST['action'] === 'supprimer_projet') {
    $idProjet = (int)$_POST['id_projet'];
    $budgetTemp = $budgetDao->getByFamilleId($familleId);
    
    // On récupère le projet pour savoir combien il faut rembourser
    $mesProjetsTemp = $projetDao->getByBudget($budgetTemp->getId());
    $projetCible = null;
    foreach($mesProjetsTemp as $p) {
        if ($p->getId() === $idProjet) { $projetCible = $p; break; }
    }

    if ($projetCible && $projetCible->getMontantActuel() > 0) {
        // On recrédite l'argent sur le budget global (Création d'un Revenu)
        $montantRembourse = $projetCible->getMontantActuel();
        $titre = "Remboursement Projet : " . $projetCible->getNom();
        // Revenu = Montant négatif dans la table dépense
        $remboursement = new Depense($titre, -1 * $montantRembourse, 'DIVERS', -1, date('Y-m-d'));
        $depenseDao->save($budgetTemp->getId(), $userId, $remboursement);
        
        $_SESSION['feedback'] = ["Projet annulé : " . number_format($montantRembourse, 2) . "€ remboursés sur le budget.", "success"];
    } else {
        $_SESSION['feedback'] = ["Projet supprimé.", "success"];
    }

    $projetDao->delete($idProjet);
    header("Location: budget.ctrl.php");
    exit();
}

// --- NOUVEAU : PROJET ABOUTI (SUCCÈS SANS REMBOURSEMENT) ---
if (isset($_POST['action']) && $_POST['action'] === 'projet_abouti') {
    $idProjet = (int)$_POST['id_projet'];
    // On supprime juste le projet, l'argent est considéré comme "dépensé"
    $projetDao->delete($idProjet);
    $_SESSION['feedback'] = ["Félicitations ! Projet abouti.", "success"];
    header("Location: budget.ctrl.php");
    exit();
}

// G. MODIFIER PROJET
if (isset($_POST['action']) && $_POST['action'] === 'modifier_projet') {
    $id = (int)$_POST['id_projet'];
    $nom = $_POST['nom_projet'];
    $cible = abs((float)$_POST['montant_cible']);
    $date = $_POST['date'] ?? date('Y-m-d');

    // On passe 0 en montant actuel car la méthode update du DAO ne met à jour que Nom et Cible
    $projetModif = new Projet($nom, $cible, 0, $id); 
    $projetDao->update($projetModif);

    $_SESSION['feedback'] = ["Projet financier modifié avec succès", "success"];
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}

// H. CONTRIBUER AU PROJET (TIRELIRE)
if (isset($_POST['action']) && $_POST['action'] === 'ajouter_contribution_projet') {
    $idProjet = (int)$_POST['id_projet'];
    $montantContrib = abs((float)$_POST['montant_contribution']);
    $date = $_POST['date'] ?? date('Y-m-d');

    if ($montantContrib > 0) {
        $budgetTemp = $budgetDao->getByFamilleId($familleId);
        
        // Récupérer le projet concerné pour avoir son montant actuel
        $mesProjetsTemp = $projetDao->getByBudget($budgetTemp->getId());
        $leProjet = null;
        foreach($mesProjetsTemp as $p) {
            if ($p->getId() === $idProjet) { $leProjet = $p; break; }
        }

        if ($leProjet && $budgetTemp) {
            // Mettre à jour la cagnotte du projet
            $nouveauMontant = $leProjet->getMontantActuel() + $montantContrib;
            $projetDao->updateMontant($idProjet, $nouveauMontant);

            // Créer la dépense pour déduire du budget global
            $titreDepense = "Epargne projet : " . $leProjet->getNom();
            $nouvelleDepense = new Depense($titreDepense, $montantContrib, 'DIVERS', -1, $date);
            $depenseDao->save($budgetTemp->getId(), $userId, $nouvelleDepense);

            $_SESSION['feedback'] = ["Argent ajouté au projet !", "success"];
        }
    }
    header("Location: budget.ctrl.php?date=" . $date);
    exit();
}


// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET)
// ========================================================================

$leBudget = $budgetDao->getByFamilleId($familleId);

// Si le budget n'existe pas encore pour cette famille, on le crée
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
    'AIDE' => 0,
    'SALAIRE' => 0 // Ajouté pour cohérence, même si géré via DIVERS en BDD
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
$view->assign("mesProjets", $mesProjets);

$view->assign("budget", $leBudget);
$view->assign("soldeGlobal", $soldeGlobal);
$view->assign("stats", $stats);
$view->assign("currentMode", $mode);
$view->assign("currentDate", $dateRef);

$view->display("budget.view.php");
?>
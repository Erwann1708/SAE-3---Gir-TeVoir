<?php
// controler/ajout_depense_solo.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header("Location: login.ctrl.php");
    exit();
}

// Vérification du rôle (doit être 'AUTRE')
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'AUTRE') {
    // Redirection vers la page d'accueil si l'utilisateur n'a pas le bon rôle
    header("Location: home.ctrl.php");
    exit();
}

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/DepenseDAO.php");
require_once(__DIR__."/../model/FDAO.php");
require_once(__DIR__."/../model/BudgetDAO.php");

$view = new View();
$userDao = new UtilisateurDAO();
$depenseDao = new DepenseDAO();
$familleDao = new FamilleDAO();
$budgetDao = new BudgetDAO();

$userId = $_SESSION['user_id'];
$user = $userDao->getById($userId);

// Récupérer la famille de l'utilisateur (un utilisateur AUTRE n'a qu'une seule famille)
$familles = $familleDao->getToutesLesFamilles($userId);

if (empty($familles)) {
    // Si l'utilisateur n'a pas de famille, erreur
    $view->assign("erreur", "Aucune famille associée à votre compte.");
    $view->display("erreur.view.php");
    exit();
}

// On prend la première (et seule) famille de l'utilisateur
$famille = $familles[0];
$familleId = $famille['famille_id'];

// Récupérer le budget de la famille
$budget = $budgetDao->getByFamilleId($familleId);
if (!$budget) {
    // Créer un budget s'il n'existe pas
    $budget = new Budget(0.0);
    $budget->setFamilleId($familleId);
    $budgetDao->create($familleId);
    $budget = $budgetDao->getByFamilleId($familleId);
}

// Récupérer l'historique des dépenses de l'utilisateur
$depenses = $depenseDao->getDepensesByUtilisateur($userId);

// Traitement du formulaire d'ajout de dépense
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['montant'], $_POST['libelle'], $_POST['categorie'])) {
    $montant = (float)$_POST['montant'];
    $libelle = trim($_POST['libelle']);
    $categorie = $_POST['categorie'];
    $date = date('Y-m-d');
    
    // Validation des données
    if ($montant <= 0) {
        $view->assign("erreur", "Le montant doit être supérieur à zéro.");
    } elseif (empty($libelle)) {
        $view->assign("erreur", "Veuillez saisir un libellé pour cette dépense.");
    } else {
        // Création de la dépense avec les paramètres obligatoires
        $depense = new Depense($libelle, $montant, $categorie, -1, $date);
        
        // Appel à la méthode save avec les paramètres attendus
        if ($depenseDao->save($budget->getId(), $userId, $depense)) {
            // Mise à jour du montant total du budget
            $nouveauMontant = $budget->getMontant() + $montant;
            $budget->setMontant($nouveauMontant);
            $budgetDao->update($budget);
            
            // Recharger la liste des dépenses
            $depenses = $depenseDao->getDepensesByUtilisateur($userId);
            $view->assign("succes", "La dépense a bien été enregistrée.");
        } else {
            $view->assign("erreur", "Une erreur est survenue lors de l'enregistrement de la dépense.");
        }
    }
}

// Préparation des données pour la vue
$view->assign("prenom", $user->getPrenom());
$view->assign("depenses", $depenses);
$view->assign("categories", [
    'COURSES' => 'Courses',
    'LOYER' => 'Loyer',
    'MEDICAMENTS' => 'Médicaments',
    'MATERIEL_MEDICAL' => 'Matériel médical',
    'DIVERS' => 'Divers',
    'AIDE' => 'Aide'
]);

// Affichage de la vue
$view->display("ajout_depense_solo.view.php");
?>

<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../framework/DAL.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/FamilleDAO.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/CookieDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/Famille.class.php");
require_once(__DIR__."/../model/Budget.class.php");
require_once(__DIR__."/../model/Cookie.class.php");

$view = new View();
$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$budgetDao = new BudgetDAO();
$cookieDao = new CookieDAO();
$dal = DAL::get();
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données d'inscription
    $nom = $_POST['nom'] ?? "";
    $prenom = $_POST['prenom'] ?? "";
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $mdp_confirm = $_POST['mdp_confirm'] ?? "";
    $nom_famille = $_POST['nom_famille'] ?? "";

    // Récupération des consentements cookies (checkboxes)
    $consent_cgu = isset($_POST['read_cgu']);
    $consent_necessary = isset($_POST['necessary']);
    $consent_functional = isset($_POST['functional']);
    $consent_performance = isset($_POST['performance']);
    $consent_ads = isset($_POST['ads']);

    // Vérifications de base
    if (!$consent_cgu || !$consent_necessary) {
        $feedback = "Vous devez accepter les CGU et les cookies nécessaires.";
    } elseif ($mdp !== $mdp_confirm) {
        $feedback = "Les mots de passe ne sont pas identiques.";
    } elseif ($userDao->getByEmail($mail) !== null) {
        $feedback = "Cet email est déjà utilisé.";
    } else {
        try {
            $dal->beginTransaction();

            // 1. Sauvegarde de l'Utilisateur
            $user = new Utilisateur($nom, $prenom, $mail, $mdp);
            $user->hacherEtFixerMotDePasse($mdp);
            if (!$userDao->save($user)) {
                throw new Exception("Erreur lors de l'enregistrement de l'utilisateur.");
            }

            // 2. Sauvegarde de la Famille (Lien membre_famille inclus dans le DAO)
            $famille = new Famille($user, $nom_famille);
            if (!$familleDao->save($famille)) {
                throw new Exception("Erreur lors de la création de la famille.");
            }

            // 3. Sauvegarde du Budget
            $budget = new Budget(0);
            $budget->setFamilleId($famille->getId());
            if (!$budgetDao->save($budget)) {
                throw new Exception("Erreur lors de la création du budget.");
            }




      // 4. Préparation et Sauvegarde du consentement Cookie
// On capture les booléens explicitement
$cookie = new Cookie(
    $consent_cgu,
    $consent_necessary,
    $consent_functional,
    $consent_performance,
    $consent_ads
);

    // On lie le cookie à l'utilisateur qui vient d'être créé (ID récupéré via RETURNING)
$cookie->setUtilisateurId($user->getId());

if (!$cookieDao->save($cookie)) {
    throw new Exception("Erreur lors de l'enregistrement des préférences cookies.");
}

// Validation finale
$dal->commit();

            header("Location: login.ctrl.php?success=1");
            exit();

        } catch (Exception $e) {
            if ($dal->inTransaction()) {
                $dal->rollBack();
            }
            $feedback = $e->getMessage();
        }
    }
}

$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");
<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../framework/DAL.php"); // Nécessaire pour gérer la transaction
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/FamilleDAO.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/Famille.class.php");
require_once(__DIR__."/../model/Budget.class.php");

$view = new View();
$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$budgetDao = new BudgetDAO();
$dal = DAL::get(); // On récupère l'instance de connexion
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? "";
    $prenom = $_POST['prenom'] ?? "";
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $nom_famille = $_POST['nom_famille'] ?? "";
    $mdp_confirm = $_POST['mdp_confirm'] ?? "";

    if ($mdp !== $mdp_confirm) {
        $feedback = "Les mots de passe ne sont pas identiques.";
    } elseif ($userDao->getByEmail($mail) !== null) {
        $feedback = "Cet email est déjà utilisé.";
    } else {
        try {
            // DÉBUT DE LA TRANSACTION
            $dal->beginTransaction();

            // 1. Créer et sauvegarder l'Utilisateur
            $user = new Utilisateur($nom, $prenom, $mail, $mdp);
            $user->hacherEtFixerMotDePasse($mdp);
            if (!$userDao->save($user)) {
                throw new Exception("Erreur lors de l'enregistrement de l'utilisateur.");
            }

            // 2. Créer et sauvegarder la Famille
            $famille = new Famille($user, $nom_famille);
            if (!$familleDao->save($famille)) {
                throw new Exception("Erreur lors de la création de la famille.");
            }

            // 3. Créer et sauvegarder le Budget
            $budget = new Budget(0);
            $budget->setFamilleId($famille->getId());
            if (!$budgetDao->save($budget)) {
                throw new Exception("Erreur lors de la création du budget.");
            }

            // TOUT S'EST BIEN PASSÉ : On valide définitivement
            $dal->commit();

            header("Location: login.ctrl.php?success=1");
            exit();

        } catch (Exception $e) {
            // UNE ERREUR EST SURVENUE : On annule tout (Undo)
            if ($dal->inTransaction()) {
                $dal->rollBack();
            }
            $feedback = $e->getMessage();
        }
    }
}

$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");
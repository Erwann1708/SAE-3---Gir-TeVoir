<?php
// controler/createaccount.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

$view = new View();
$userDao = new UtilisateurDAO();
$budgetDao = new BudgetDAO();
$feedback = "";

// ========================================================================
// 1. TRAITEMENT DE L'INSCRIPTION (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? "";
    $prenom = $_POST['prenom'] ?? "";
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";

    if ($userDao->getByEmail($mail) !== null) {
        $feedback = "Cet email est déjà lié à un compte ";
    } else {
        //  Création de l'objet Utilisateur (le mdp est en clair ici)
        $newUser = new Utilisateur($nom, $prenom, $mail, $mdp);

        //  C'est ICI qu'on utilise ta fonction de hachage ! 
        $newUser->hacherEtFixerMotDePasse($mdp);

        //  Enregistrement en base de données
        if ($userDao->save($newUser)) {
            //  On crée automatiquement un budget pour cet utilisateur
            // On récupère l'ID que le DAO vient de mettre à jour
            $budgetDao->createForUser($newUser->getId());

            //  Succès ! On redirige vers le login
            header("Location: login.ctrl.php?success=1");
            exit();
        } else {
            $feedback = "Oups, une erreur est survenue lors de l'enregistrement. ";
        }
    }
}

// ========================================================================
// 2. AFFICHAGE DE LA VUE
// ========================================================================
$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");
?>
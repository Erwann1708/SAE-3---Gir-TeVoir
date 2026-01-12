<?php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/BudgetDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../framework/Mailer.php"); 

// Affichage des erreurs pour le développement
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$view = new View();
$userDao = new UtilisateurDAO();
$budgetDao = new BudgetDAO();
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération sécurisée des champs
    $nom = $_POST['nom'] ?? "";
    $prenom = $_POST['prenom'] ?? "";
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";

    // 1. Vérifier si l'utilisateur existe déjà en base
    $existingUser = $userDao->getByEmail($mail);

    if ($existingUser !== null) {
        // --- CAS 1 : L'utilisateur existe ET est déjà actif ---
        if ($userDao->estActif($mail)) {
            $feedback = "Cet email est déjà lié à un compte actif. Veuillez vous connecter.";
        } 
        // --- CAS 2 : L'utilisateur existe MAIS n'est pas actif (inscription non finie) ---
        else {
            // On considère que c'est une nouvelle tentative : on met à jour les infos
            $newUser = new Utilisateur($nom, $prenom, $mail, $mdp);
            $newUser->hacherEtFixerMotDePasse($mdp); // Hash du nouveau mot de passe
            
            // On génère un nouveau code
            $code = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

            // APPEL DE LA NOUVELLE MÉTHODE DAO (updateInactiveUser)
            if ($userDao->updateInactiveUser($newUser, $code)) {
                // On renvoie l'email
                if (Mailer::envoyerCodeVerification($mail, $prenom, $code)) {
                    $_SESSION['mail_a_verifier'] = $mail;
                    header("Location: verifyemail.ctrl.php");
                    exit();
                } else {
                    $feedback = "Compte mis à jour, mais échec de l'envoi de l'email.";
                }
            } else {
                $feedback = "Erreur technique lors de la réactivation du compte.";
            }
        }
    } else {
        // --- CAS 3 : Nouvel utilisateur
        $newUser = new Utilisateur($nom, $prenom, $mail, $mdp);
        $newUser->hacherEtFixerMotDePasse($mdp);

        // Génération du code
        $code = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        // Sauvegarde (le save gère maintenant l'expiration si vous avez mis à jour le DAO)
        if ($userDao->save($newUser, $code)) {
            
            // --- Budget temporairement désactivé (méthode manquante) ---
            // $budgetDao->createForUser($newUser->getId());

            // Envoi de l'email
            if (Mailer::envoyerCodeVerification($mail, $prenom, $code)) {
                $_SESSION['mail_a_verifier'] = $mail;
                header("Location: verifyemail.ctrl.php");
                exit();
            } else {
                $feedback = "Compte créé mais impossible d'envoyer l'email (Erreur SMTP).";
            }
        } else {
            $feedback = "Erreur lors de l'enregistrement en base de données.";
        }
    }
}

$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");
?>
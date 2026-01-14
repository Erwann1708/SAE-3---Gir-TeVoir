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
require_once(__DIR__."/../framework/Mailer.php"); 

$view = new View();
$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$budgetDao = new BudgetDAO();
$cookieDao = new CookieDAO();
$dal = DAL::get();
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? "";
    $prenom = $_POST['prenom'] ?? "";
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $mdp_confirm = $_POST['mdp_confirm'] ?? "";
    $nom_famille = $_POST['nom_famille'] ?? "";

    $consent_cgu = isset($_POST['read_cgu']);
    $consent_necessary = isset($_POST['necessary']);
    $consent_functional = isset($_POST['functional']);
    $consent_performance = isset($_POST['performance']);
    $consent_ads = isset($_POST['ads']);

    if (!$consent_cgu || !$consent_necessary) {
        $feedback = "Vous devez accepter les CGU et les cookies nécessaires.";
    } elseif ($mdp !== $mdp_confirm) {
        $feedback = "Les mots de passe ne sont pas identiques.";
    } else {
        
        // --- LOGIQUE CORRIGÉE : GESTION INTELLIGENTE DES UTILISATEURS ---
        
        // 1. On récupère l'utilisateur s'il existe
        $utilisateurExistant = $userDao->getByEmail($mail);

        // CAS A : Il existe ET est déjà actif -> Erreur bloquante
        if ($utilisateurExistant !== null && $userDao->estActif($mail)) {
            $feedback = "Cet email est déjà lié à un compte actif. Veuillez vous connecter.";
        } 
        
        // CAS B : Il existe MAIS n'a pas validé son compte -> On met à jour et on renvoie le mail
        elseif ($utilisateurExistant !== null && !$userDao->estActif($mail)) {
             try {
                // On génère un NOUVEAU code
                $verifCode = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
                
                // On crée un objet temporaire avec les infos (au cas où il a corrigé son nom/mdp)
                $userMaj = new Utilisateur($nom, $prenom, $mail, $mdp);
                $userMaj->hacherEtFixerMotDePasse($mdp);

                // On met à jour l'utilisateur existant dans la BDD
                if ($userDao->updateInactiveUser($userMaj, $verifCode)) {
                    
                    // On renvoie l'email
                    if (Mailer::envoyerCodeVerification($mail, $prenom, $verifCode)) {
                        $_SESSION['mail_a_verifier'] = $mail;
                        header("Location: verifyemail.ctrl.php");
                        exit();
                    } else {
                        throw new Exception("Erreur lors de l'envoi de l'email.");
                    }
                } else {
                    throw new Exception("Impossible de mettre à jour le compte existant.");
                }
             } catch (Exception $e) {
                 $feedback = $e->getMessage();
             }
        }
        
        // CAS C : Il n'existe pas du tout -> Création complète (ton ancien code)
        else {
            try {
                $dal->beginTransaction();

                $verifCode = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

                // 1. Sauvegarde Utilisateur
                $user = new Utilisateur($nom, $prenom, $mail, $mdp);
                $user->hacherEtFixerMotDePasse($mdp);
                
                if (!$userDao->save($user, $verifCode)) {
                    throw new Exception("Erreur lors de l'enregistrement de l'utilisateur.");
                }

                // 2. Sauvegarde Famille
                $famille = new Famille($user, $nom_famille);
                if (!$familleDao->save($famille)) {
                    throw new Exception("Erreur lors de la création de la famille.");
                }
                
                // Ajout du rôle Admin
                if (!$familleDao->addMember($user, Role::ADMIN, $famille)) {
                     throw new Exception("Erreur lors de l'ajout du membre admin.");
                }

                // 3. Sauvegarde Budget
                $budget = new Budget(0);
                $budget->setFamilleId($famille->getId());
                if (!$budgetDao->save($budget)) {
                    throw new Exception("Erreur lors de la création du budget.");
                }

                // 4. Sauvegarde Cookies
                $cookie = new Cookie($consent_cgu, $consent_necessary, $consent_functional, $consent_performance, $consent_ads);
                $cookie->setUtilisateurId($user->getId());
                if (!$cookieDao->save($cookie)) {
                    throw new Exception("Erreur lors de l'enregistrement des cookies.");
                }

                // Envoi Email
                if (Mailer::envoyerCodeVerification($mail, $prenom, $verifCode)) {
                    $dal->commit();
                    $_SESSION['mail_a_verifier'] = $mail;
                    header("Location: verifyemail.ctrl.php");
                    exit();
                } else {
                    throw new Exception("Erreur lors de l'envoi de l'email de vérification.");
                }

            } catch (Exception $e) {
                if ($dal->inTransaction()) { $dal->rollBack(); }
                $feedback = "Erreur technique : " . $e->getMessage();
            }
        }
    }
}

$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");
?>
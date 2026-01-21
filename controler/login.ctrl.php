<?php
// controler/login.ctrl.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/Application.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/FDAO.php");

$view = new View();
$app = Application::getInstance();
$userDao = new UtilisateurDAO();
$feedback = "";

// Initialisation du tableau pour la persistance des données
$saisie = ['mail' => ''];

// ========================================================================
// 1. TRAITEMENT DU FORMULAIRE (POST)
// ========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = $_POST['mail'] ?? "";
    $mdp = $_POST['mdp'] ?? "";
    $seRappeler = isset($_POST['seRappeler']);

    // On sauvegarde l'email saisi pour le renvoyer à la vue
    $saisie['mail'] = $mail;

    // --- Vérification plus fine ---
    
    // Etape 1 : On vérifie d'abord si l'email existe
    $utilisateurExistant = $userDao->getByEmail($mail);

    if ($utilisateurExistant === null) {
        // CAS 1 : L'email n'existe pas du tout en base
        $feedback = "Aucun compte n'est associé à cet email.";
    } else {
        // CAS 2 : L'email existe, on tente l'authentification complète (vérification mdp + actif)
        $user = $app->authentifier($mail, $mdp);

        if ($user !== null) {
            // Authentification réussie
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_nom'] = $user->getNom();
            $_SESSION['user_prenom'] = $user->getPrenom();

            // Gestion du cookie "Se rappeler"
            if ($seRappeler) {
                setcookie("user_email", $mail, time() + (30 * 24 * 3600), "/");
            }

            // Récupération du rôle depuis la table membre_famille
            $familleDao = new FamilleDAO();
            $familles = $familleDao->getToutesLesFamilles($user->getId());
            
            // On vérifie si l'utilisateur a au moins une famille
            if (!empty($familles)) {
                // On prend la première famille (un utilisateur AUTRE n'en a normalement qu'une)
                $role = $familles[0]['role'];
                $_SESSION['role'] = $role; // Stockage du rôle en session
                
                // Si l'utilisateur a le rôle 'AUTRE', on le redirige directement vers la page d'ajout de dépenses
                if ($role === 'AUTRE') {
                    header("Location: ajout_depense_solo.ctrl.php");
                } else {
                    // Sinon, on le redirige vers le choix de famille
                    header("Location: choixFamille.ctrl.php");
                }
            } else {
                // Cas où l'utilisateur n'a pas de famille (normalement ne devrait pas arriver)
                header("Location: choixFamille.ctrl.php");
            }
            exit();
        } else {
            // CAS 3 : Mot de passe incorrect (ou compte inactif selon votre logique Application::authentifier)
            $feedback = "Mot de passe incorrect.";
        }
    }
}

// ========================================================================
// 2. PRÉPARATION DE L'AFFICHAGE (GET)
// ========================================================================
$view->assign("erreur", $feedback);
$view->assign("saisie", $saisie); 
$view->display("login.view.php"); 
?>
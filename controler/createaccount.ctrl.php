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
require_once(__DIR__."/../model/CookieDAO.php");
require_once(__DIR__."/../model/Cookie.class.php");


$cookieDao = new CookieDAO();


// Si consentement est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['consent_submit'])) {
    $consent = [
        'read'        => true,
        'necessary'   => true,
        'functional'  => isset($_POST['functional']),
        'performance' => isset($_POST['performance']),
        'ads'         => isset($_POST['ads'])
    ];

    $cookie = new Cookie(
        $consent['read'],
        $consent['necessary'],
        $consent['functional'],
        $consent['performance'],
        $consent['ads']
    );

    // utilisateur_id = -1 pour temporaire
    $cookieDao->save($cookie);

    // on veut rediriger pour ne pas resoumettre le formulaire
    header("Location: createaccount.ctrl.php?cookie_saved=1");
    exit();
}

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
            
            // --- Gestion des cookies temporairse ---
           if ($userDao->save($newUser)) {
            
                $userId = $newUser->getId();

                if (isset($_COOKIE['cookieConsent'])) {
                    $consent = json_decode($_COOKIE['cookieConsent'], true);

                    if ($consent) {
                        $cookie = new Cookie(
                            $consent['read'],
                            $consent['necessary'],
                            $consent['functional'],
                            $consent['performance'],
                            $consent['ads']
                        );
                        $cookie->setUtilisateurId($userId);

                        $cookieDAO = new CookieDAO();
                        $cookieDAO->save($cookie);
                    }
                }

                setcookie('cookieConsent', '', time() - 3600, '/');
                        
            // -----------------------------------------
        
        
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
}

// ========================================================================
// 2. AFFICHAGE DE LA VUE
// ========================================================================
$view->assign("erreur", $feedback);
$view->display("createaccount.view.php");










// ========================================================================
// 3. CHOIX DES COOKIES
// ========================================================================
/*if ($userDao->save($newUser)) {

    $userId = $newUser->getId();

    if (isset($_COOKIE['cookieConsent'])) {
        $consent = json_decode($_COOKIE['cookieConsent'], true);

        if ($consent) {
            $cookie = new Cookie(
                $consent['read'],
                $consent['necessary'],
                $consent['functional'],
                $consent['performance'],
                $consent['ads']
            );
            $cookie->setUtilisateurId($userId);

            $cookieDAO = new CookieDAO();
            $cookieDAO->save($cookie);
        }
    }

    // Nettoyage
    setcookie("cookieConsent", "", time() - 3600, "/");
}
*/

/*Je veux quand je tombe sur cette page avant que l'utilisateur se connect, 
la page des cookie s'affiche et demande les cookie à l'user.
si valider, un choix set inserer dans table cookie avec l'id -1
une fois inscris et le compte créer, le choix cookie -1 on fait setID (celui du nouveaucompte user)
Je sui*/

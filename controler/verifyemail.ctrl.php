<?php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../framework/Mailer.php"); 

$view = new View();
$userDao = new UtilisateurDAO();
$erreur = "";
$succes = ""; 

//Sécurité
if (!isset($_SESSION['mail_a_verifier'])) {
    header("Location: createaccount.ctrl.php");
    exit();
}
$email = $_SESSION['mail_a_verifier'];

// --- GESTION DU BOUTON RENVOYER --- //
if (isset($_GET['action']) && $_GET['action'] === 'resend') {
    
    //On crée un nouveau code
    $nouveauCode = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    
    //On l'enregistre dans la base
    if ($userDao->modifierCode($email, $nouveauCode)) {
        
        //On récupère le prénom pour le mail
        $user = $userDao->getByEmail($email);
        $prenom = $user ? $user->getPrenom() : "";

        //On renvoie le mail
        if (Mailer::envoyerCodeVerification($email, $prenom, $nouveauCode)) {
            $succes = "Un nouveau code a été envoyé !";
        } else {
            $erreur = "Erreur lors de l'envoi du mail.";
        }
    } else {
        $erreur = "Erreur technique.";
    }
}


//Vérification du code (Formulaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = ($_POST['c1'] ?? '') . ($_POST['c2'] ?? '') . ($_POST['c3'] ?? '') . ($_POST['c4'] ?? '');

    if ($userDao->verifierEtActiver($email, $code)) {
        unset($_SESSION['mail_a_verifier']);
        
        // Connexion auto
        $user = $userDao->getByEmail($email);
        if ($user) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_nom'] = $user->getNom();
            
            // Vérifier si l'utilisateur est de la catégorie AUTRE
            require_once(__DIR__."/../model/FDAO.php");
            $familleDao = new FamilleDAO();
            $familles = $familleDao->getToutesLesFamilles($user->getId());
            
            // Si l'utilisateur a une famille et que son rôle est AUTRE, on le redirige vers ajout_depense_solo.ctrl.php
            if (!empty($familles) && $familles[0]['role'] === 'AUTRE') {
                $_SESSION['role'] = 'AUTRE';
                header("Location: ajout_depense_solo.ctrl.php");
            } else {
                header("Location: choixFamille.ctrl.php");
            }
            exit();
        } else {
            $erreur = "Code incorrect.";
        }
    } else {
        $erreur = "Code incorrect.";
    }
}

$view->assign("erreur", $erreur);
$view->assign("succes", $succes); // On passe le message de succès à la vue
$view->assign("email", $email);
$view->display("verifyemail.view.php");
?>
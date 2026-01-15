<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/UtilisateurDAO.php');
require_once(__DIR__ . '/../model/FamilleDAO.php');
require_once(__DIR__ . '/../model/InvitationDAO.php');
require_once(__DIR__ . '/../framework/Mailer.php');

// Vérif connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.ctrl.php");
    exit();
}

$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$invitationDao = new InvitationDAO();
$userId = $_SESSION['user_id'];
$message = "";

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // 1. INVITATION
    if ($_POST['action'] === 'invite') {
        $emailInvite = $_POST['email_invite'] ?? '';
        $roleInvite = $_POST['role_invite'] ?? 'AIDANT';
        
        $famille = $familleDao->getByUserId($userId);

        if ($famille) {
            // Code unique
            $codeInvit = "INV-" . strtoupper(substr(uniqid(), -5));

            if ($invitationDao->create($emailInvite, $famille->getId(), $roleInvite, $codeInvit)) {
                if (Mailer::envoyerInvitation($emailInvite, $codeInvit, $roleInvite)) {
                    $message = "Invitation envoyée à $emailInvite !";
                } else {
                    $message = "Invitation créée mais erreur d'envoi mail.";
                }
            } else {
                $message = "Erreur : Une invitation existe déjà pour cet email.";
            }
        } else {
            $message = "Erreur : Aucune famille trouvée pour votre compte.";
        }
    }

    // 2. SUPPRESSION COMPTE
    elseif ($_POST['action'] === 'supprimer_compte') {
        if ($userDao->delete($userId)) {
            session_destroy();
            header("Location: ../index.php"); 
            exit();
        } else {
            $message = "Erreur technique lors de la suppression.";
        }
    }

    // 3. MODIFICATION PROFIL
    elseif ($_POST['action'] === 'modifier_infos') {
        $nouveauNom = $_POST['new_nom'] ?? '';
        $nouveauPrenom = $_POST['new_prenom'] ?? '';

        if (!empty($nouveauNom) && !empty($nouveauPrenom)) {
            if ($userDao->updateInfo($userId, $nouveauNom, $nouveauPrenom)) {
                header("Location: account.ctrl.php");
                exit();
            } else {
                $message = "Erreur update infos.";
            }
        } else {
            $message = "Champs vides.";
        }
    }
}

// --- PRÉPARATION DE L'AFFICHAGE ---
$user = $userDao->getById($userId);

// Récupération de la famille et des membres
$famille = $familleDao->getByUserId($userId);
$listeMembres = [];

if ($famille) {
    $listeMembres = $familleDao->getMembres($famille->getId());
}

$view = new View();
$view->assign('user', $user);
$view->assign('membres', $listeMembres); // On passe la liste à la vue
$view->assign('message', $message);
$view->display('account.view.php');
?>
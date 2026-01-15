<?php

session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/UtilisateurDAO.php');


$userDao = new UtilisateurDAO();
$userId = $_SESSION['user_id'];
$message = "";

// 2. Traitements des formulaires (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // CAS 1 : Suppression du compte
    if ($_POST['action'] === 'supprimer_compte') {
        if ($userDao->delete($userId)) {
            session_destroy();
            header("Location: ../index.php"); 
            exit();
        } else {
            $message = "Erreur technique : impossible de supprimer le compte.";
        }
    }

    // CAS 2 : Modification du profil (NOUVEAU)
    elseif ($_POST['action'] === 'modifier_infos') {
        $nouveauNom = $_POST['new_nom'] ?? '';
        $nouveauPrenom = $_POST['new_prenom'] ?? '';

        // Petite validation pour éviter les noms vides
        if (!empty($nouveauNom) && !empty($nouveauPrenom)) {
            if ($userDao->updateInfo($userId, $nouveauNom, $nouveauPrenom)) {
                // On recharge la page pour voir les changements
                header("Location: account.ctrl.php");
                exit();
            } else {
                $message = "Erreur lors de la mise à jour des informations.";
            }
        } else {
            $message = "Veuillez remplir tous les champs.";
        }
    }
}

// 3. Affichage de la vue "Mon Compte"
$user = $userDao->getById($userId);
$view = new View();
$view->assign('user', $user);
$view->assign('message', $message);
$view->display('account.view.php');
?>
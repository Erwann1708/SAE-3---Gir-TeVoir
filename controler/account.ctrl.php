<?php

session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/UtilisateurDAO.php');


$userDao = new UtilisateurDAO();
$userId = $_SESSION['user_id'];
$message = "";

// 2. Traitement de la suppression (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer_compte') {
    
    // On tente la suppression
    if ($userDao->delete($userId)) {
        // Succès : on détruit la session et on redirige vers l'accueil
        session_destroy();
        header("Location: ../index.php"); 
        exit();
    } else {
        $message = "Erreur technique : impossible de supprimer le compte.";
    }
}

// 3. Affichage de la vue "Mon Compte"
$user = $userDao->getById($userId);
$view = new View();
$view->assign('user', $user);
$view->assign('message', $message);
$view->display('account.view.php');
?>
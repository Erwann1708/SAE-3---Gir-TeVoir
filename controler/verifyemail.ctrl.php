<?php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");

$view = new View();
$userDao = new UtilisateurDAO();
$erreur = "";

// Si l'utilisateur arrive ici sans s'être inscrit juste avant
if (!isset($_SESSION['mail_a_verifier'])) {
    header("Location: createaccount.ctrl.php");
    exit();
}

$email = $_SESSION['mail_a_verifier'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On reconstitue le code (car il est souvent en 4 champs input séparés)
    $code = ($_POST['c1'] ?? '') . ($_POST['c2'] ?? '') . ($_POST['c3'] ?? '') . ($_POST['c4'] ?? '');

    if ($userDao->verifierEtActiver($email, $code)) {
        // SUCCÈS !
        unset($_SESSION['mail_a_verifier']);
        // On redirige vers le login
        header("Location: login.ctrl.php");
        exit();
    } else {
        $erreur = "Code incorrect.";
    }
}

$view->assign("erreur", $erreur);
$view->display("verifyemail.view.php"); //
?>
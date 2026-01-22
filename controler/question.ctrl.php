<?php
// On démarre la session
//$debut_script = microtime(true); // Pour le test de perf

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");
session_start();
//
// Construction de la vue
//

$view = new View();

// ---  RECUPERATION DES DONNÉES ---
$savedData = isset($_SESSION['quiz_data']) ? $_SESSION['quiz_data'] : [];
$view->assign('savedData', $savedData);

//Charge la vue
$view->display("question.view.php");
?>
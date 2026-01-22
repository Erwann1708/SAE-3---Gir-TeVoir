<?php
// controler/simulator.ctrl.php
//$debut_script = microtime(true); // Pour le test de perf


//Toujours démarrer la session en premier pour récupérer l'utilisateur connecté
session_start();

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

$view = new View();

// Charge la vue
$view->display("simulator.view.php");
?>
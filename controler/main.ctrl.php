<?php
include_once(__DIR__."/../framework/view.class.php");


//Construction de l'appli unique
$app = new Application();

// Construction de la vue
$view = new View();

global $app, $view;
//Charge la vue
$view->display("main.view.php");
?>
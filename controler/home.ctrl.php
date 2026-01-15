<?php
session_start();
// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

//
// Construction de la vue
//

$view = new View();

//Charge la vue
$view->display("home.view.php");
?>
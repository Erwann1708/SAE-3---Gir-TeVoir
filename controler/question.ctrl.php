<?php

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");
session_start();
//
// Construction de la vue
//

$view = new View();

//Charge la vue
$view->display("question.view.php")
?>
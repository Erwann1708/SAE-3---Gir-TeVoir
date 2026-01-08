<?php

require_once 'model/DepenseDAO.php';
// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

//
// Construction de la vue
//

$view = new View();

//Charge la vue
$view->display("budget.view.php")
?>
<?php
// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

if(isset($_POST['accountDelete'])){
    $_SESSION['feedback'] = ["Membre supprimé avec succès", "info"];
}if(isset($_POST['accountAdd'])){
    //$_SESSION['feedback'] = ["Invitation envoyée avec succès", "succès"];
}

$view = new View();
//Charge la vue
$view->display("account.view.php")
?>
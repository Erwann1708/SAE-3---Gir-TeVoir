<?php

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

if (isset($_POST['submit'])){
    $mail = $_POST['mail'] ?? " ";
    $mdp = $_POST['mdp'] ?? " ";
    $seRappeler = $_POST["seRappeler"];

    //Tester si les identifiants correspondent à un compte
    //On identifie l'user qui correspond
    //si oui : ouvrir $app et faire choisirFamille()
    //Sinon : Afficher feedback d'erreur
    //$view->assign() avec l'user et la famille lié
    
}


//Charge la vue
$view->display("login.view.php");


?>
<?php
require_once(__DIR__."/../framework/view.class.php");

$view = new View();

// On récupère le choix du formulaire (méthode POST)
$choice = $_POST['choice'] ?? "";

if ($choice === 'new') {
    // Affiche directement la vue pour créer une nouvelle famille
    $view->display("createaccount.view.php");
} 
elseif ($choice === 'join') {
    // Affiche directement la vue pour rejoindre une famille existante
    $view->display("joinaccount.view.php");
} 
else {
    // Si accès sans POST ou choix invalide, retour à la sélection
    $view->display("choixInscription.view.php");
}
<?php
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");

$view = new View();

// On récupère l'utilisateur (ID 1 par défaut pour le test)
$userDAO = new UtilisateurDAO();
$view->utilisateur = $userDAO->getById(1);

// Données fictives pour les alertes
$view->alertes = [
    ['titre' => 'Aide n°1', 'date' => '15/02/2026'],
    ['titre' => 'Document n°2', 'date' => '10/03/2026']
];

$view->display("home.view.php");
?>
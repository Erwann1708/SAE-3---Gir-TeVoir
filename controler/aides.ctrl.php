<?php
session_start();

include_once(__DIR__."/../framework/view.class.php");
include_once(__DIR__."/../model/aideDAO.php");

$familleId = 1; 
$dao = new AideDAO(); 

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_aide') {
    $nomAide = $_POST['nom_aide'] ?? null;
    
    if ($nomAide) {
        $dao->suivreAide($nomAide, $familleId);
    }
    
    // Si c'est le bouton Radio (AJAX), on répond juste "success" et on s'arrête
    if (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1') {
        echo "success";
        exit;
    }
    
    // Sécurité : si jamais le JS plante, ça redirige quand même
    header("Location: aides.ctrl.php");
    exit;
}

// --- AFFICHAGE PAGE VOS AIDES ---
$mesAides = $dao->getAidesSuivies($familleId);
$view = new View();
$view->assign("mesAides", $mesAides);
$view->display("aides.view.php");
?>
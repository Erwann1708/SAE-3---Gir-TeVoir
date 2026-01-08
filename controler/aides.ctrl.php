<?php
session_start();

include_once(__DIR__."/../framework/view.class.php");
include_once(__DIR__."/../model/aideDAO.php");

// famille connectée (ID 1)
$familleId = 1; 

$dao = new AideDAO(); 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_aide') {
    $nomAide = $_POST['nom_aide'] ?? null;
    
    if ($nomAide) {
        $dao->suivreAide($nomAide, $familleId);
    }
    
    header("Location: aides.ctrl.php");
    exit;
}
$mesAides = $dao->getAidesSuivies($familleId);

$view = new View();
$view->assign("mesAides", $mesAides);
$view->display("aides.view.php");
?>
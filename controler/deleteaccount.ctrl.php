<?php
session_start();

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

$_SESSION['feedback'] = ["Compte supprimé avec succès", "info"];


header("Location: /controler/main.ctrl.php");
exit;
?>
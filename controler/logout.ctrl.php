<?php
// controler/logout.ctrl.php
session_start();

require_once(__DIR__."/../model/Application.class.php");

// Appel à la logique centrale
Application::getInstance()->deconnecter();

// Retour à la case départ
header("Location: login.ctrl.php");
exit();
?>
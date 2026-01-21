<?php

session_start();

require_once(__DIR__."/../framework/view.class.php");

$view = new View();

$view->display("faq.view.php");
?>
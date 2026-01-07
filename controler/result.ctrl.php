<?php
// controler/result.ctrl.php

include_once(__DIR__."/../framework/view.class.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // On redirige vers le questionnaire
    header("Location: question.ctrl.php");
    exit;
}

$q1_accompagne = $_POST['aidant1'] ?? 'non';
$q2_non_pro    = $_POST['sub-q1_1'] ?? 'non';
$q3_quotidien  = $_POST['sub-q1_2'] ?? 'non';

$fonction      = $_POST['fonction'] ?? 'non'; 
$age           = isset($_POST['user_age']) ? intval($_POST['user_age']) : 0;
$pays          = $_POST['pays'] ?? '';
$nationalite   = $_POST['nationalite'] ?? '';
$titreSejour   = $_POST['rep-q3'] ?? 'non';
$logement      = $_POST['user_logement'] ?? '';
$gir           = isset($_POST['user_Gir']) ? intval($_POST['user_Gir']) : 0;
$frais         = $_POST['frais'] ?? 'non';


$isSituationReguliere = ($nationalite === 'France') || ($nationalite === 'autreNat' && $titreSejour === 'oui');

// --- Statut Aidant ---
$isAidant = ($q1_accompagne === 'oui' && $q2_non_pro === 'oui' && $q3_quotidien === 'oui');

// --- APA (Allocation Personnalisée d'Autonomie) ---
$eligibleLogementAPA = in_array($logement, ['domPerso', 'proche', 'autonomie']);
$eligibleGirAPA      = ($gir >= 1 && $gir <= 4);
$isApaEligible       = ($age >= 60 && $pays === 'France' && $isSituationReguliere && $eligibleLogementAPA && $eligibleGirAPA);

// --- ASH (Aide Sociale à l'Hébergement) ---
$eligibleLogementASH     = in_array($logement, ['ephad', 'autonomie']);
$ressourcesInsuffisantes = ($frais === 'oui');
$isAshEligible           = ($age >= 65 && $pays === 'France' && $isSituationReguliere && $eligibleLogementASH && $ressourcesInsuffisantes);

// --- AJPA (Allocation Journalière du Proche Aidant) ---
$isAjpaEligible = ($isAidant && $fonction === 'oui' && $gir >= 1 && $gir <= 4);

// --- Ma Prime Adapt' ---
$isPrimeAdaptEligible = ($age >= 70);

// --- APL (Aide Personnalisée au Logement) ---
$eligibleLogementAPL = in_array($logement, ['domPerso', 'proche']);
$isAplEligible       = ($pays === 'France' && $isSituationReguliere && $eligibleLogementAPL);

// --- Aides aux Vacances / Répit ---
$isVacancesEligible = $isAidant;


// 4. Préparation et Affichage de la Vue
$view = new View();

// On passe toutes les variables calculées à la vue
$view->assign('isAidant', $isAidant);
$view->assign('isApaEligible', $isApaEligible);
$view->assign('isAshEligible', $isAshEligible);
$view->assign('isAjpaEligible', $isAjpaEligible);
$view->assign('isPrimeAdaptEligible', $isPrimeAdaptEligible);
$view->assign('isAplEligible', $isAplEligible);
$view->assign('isVacancesEligible', $isVacancesEligible);
// On peut aussi passer le GIR pour l'affichage
$view->assign('gir', $gir);

$view->display("result.view.php");
?>
<?php
//$debut_script = microtime(true); // Pour le test de perf

// On démarre la session si ce n'est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once(__DIR__."/../framework/view.class.php");
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: question.ctrl.php");
    exit;
}

// --- SAUVEGARDE EN SESSION ---
$_SESSION['quiz_data'] = $_POST;
// -----------------------------------------------

// Réponses liées au statut d'aidant
$q1_accompagne = $_POST['aidant1'] ?? 'non';
$q2_non_pro    = $_POST['sub-q1_1'] ?? 'non';
$q3_quotidien  = $_POST['sub-q1_2'] ?? 'non';

// Informations sur l'aidant et l'aidé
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

// --- APA ---
$eligibleLogementAPA = in_array($logement, ['domPerso', 'proche', 'autonomie']);
$eligibleGirAPA      = ($gir >= 1 && $gir <= 4);
$isApaEligible       = ($age >= 60 && $pays === 'France' && $isSituationReguliere && $eligibleLogementAPA && $eligibleGirAPA);

// --- ASH ---
$eligibleLogementASH     = in_array($logement, ['ephad', 'autonomie']);
$ressourcesInsuffisantes = ($frais === 'oui');
$isAshEligible           = ($age >= 65 && $pays === 'France' && $isSituationReguliere && $eligibleLogementASH && $ressourcesInsuffisantes);

// --- AJPA ---
$isAjpaEligible = ($isAidant && $fonction === 'oui' && $gir >= 1 && $gir <= 4);

// --- Ma Prime Adapt' ---
$isPrimeAdaptEligible = ($age >= 70);

// --- APL ---
$eligibleLogementAPL = in_array($logement, ['domPerso', 'proche']);
$isAplEligible       = ($pays === 'France' && $isSituationReguliere && $eligibleLogementAPL);

// --- Aides aux Vacances / Répit ---
$isVacancesEligible = $isAidant;

$view = new View();

// On "injecte" les résultats (booléens true/false) dans la vue
// La vue utilisera ces variables pour afficher "Éligible" (Vert) ou "Non éligible" (Rouge)
$view->assign('isAidant', $isAidant);
$view->assign('isApaEligible', $isApaEligible);
$view->assign('isAshEligible', $isAshEligible);
$view->assign('isAjpaEligible', $isAjpaEligible);
$view->assign('isPrimeAdaptEligible', $isPrimeAdaptEligible);
$view->assign('isAplEligible', $isAplEligible);
$view->assign('isVacancesEligible', $isVacancesEligible);
$view->assign('gir', $gir);

$view->display("result.view.php");
?>
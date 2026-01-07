<?php
require_once __DIR__ . '/../model/Utilisateur.class.php';
require_once __DIR__ . '/../model/Famille.class.php';
require_once __DIR__ . '/../model/Role.enum.php';
require_once __DIR__ . '/../model/Application.class.php';

function assertTrue($cond, $msg) {
    if ($cond) {
        echo "OK : $msg\n";
    } else {
        echo "ECHEC : $msg\n";
    }
}

//Instance unique
$app1 = Application::getInstance();
$app2 = Application::getInstance();
assertTrue($app1 === $app2, "Application::getInstance() renvoie toujours la même instance");

// Test 2 : choisirFamille avec une seule famille
$admin = new Utilisateur("Dupont", "Jean", "admin@test.com", "secret");
$famille = new Famille($admin, "FamilleTest");

// Une seule famille -> doit retourner cette famille
try {
    $choisie = $app1->choisirFamille($admin);
    echo "ECHEC : Exception attendue pour plusieurs familles sans ID\n";
} catch (RuntimeException $e) {
    echo "OK : Exception levée pour plusieurs familles sans ID\n";
}

/*
// Test 3 : choisirFamille avec plusieurs familles sans ID -> exception attendue
$famille2 = new Famille($admin, "DeuxièmeFamille");
try {
    $app1->choisirFamille($admin);
    echo "ECHEC : Exception attendue pour plusieurs familles sans ID\n";
} catch (RuntimeException $e) {
    echo "OK : Exception levée pour plusieurs familles sans ID\n";
}

// Test 4 : choisirFamille avec ID invalide -> exception attendue
try {
    $app1->choisirFamille($admin, 999); // ID inexistant
    echo "ECHEC : Exception attendue pour ID invalide\n";
} catch (InvalidArgumentException $e) {
    echo "OK : Exception levée pour ID invalide\n";
}

// Test 5 : detruireSession (on peut juste appeler pour vérifier qu'il n'y a pas d'erreur)
$app1->detruireSession();
echo "OK : detruireSession() appelé sans erreur\n";

// Tests non implémentés : creerCompte et authentifier
try {
    $app1->creerCompte("Test", "test@test.com", "pwd", new DateTime());
    echo "ECHEC : creerCompte devrait lever LogicException\n";
} catch (LogicException $e) {
    echo "OK : creerCompte() non implémenté lève LogicException\n";
}

try {
    $app1->authentifier("test@test.com", "pwd");
    echo "ECHEC : authentifier devrait lever LogicException\n";
} catch (LogicException $e) {
    echo "OK : authentifier() non implémenté lève LogicException\n";
}
*/
echo "\nTests Application terminés\n";

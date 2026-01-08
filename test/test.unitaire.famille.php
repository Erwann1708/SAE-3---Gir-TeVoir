<?php
require_once __DIR__ . '/../model/Utilisateur.class.php';
require_once __DIR__ . '/../model/Famille.class.php';
require_once __DIR__ . '/../model/Role.enum.php';

// fonctions d'assertions simples
function assertTrue($cond, $msg) {
    if ($cond) {
        echo "OK : $msg\n";
    } else {
        echo "ECHEC : $msg\n";
    }
}

$admin = new Utilisateur("Dupont", "Jean", "admin@test.com", "secret");
$famille = new Famille($admin, "FamilleTest");


//Creation de la famille
assertTrue($famille->getAidantAdmin() === $admin, "L'admin est bien assigné");
assertTrue($famille->getCodeInvitation() != null, "Le code d'invitation existe");
assertTrue($famille->getId() == -1, "L'Id est correcte");
assertTrue(count($famille->getAidants()) === 0, "Aidants vide au départ");
assertTrue(count($famille->getPersonnelsPro()) === 0, "PersonnelsPro vide au départ");
assertTrue($famille->getPersonneAides() == null, "PersonneAides null au départ");

//Ajouter un aidant
$aidant = new Utilisateur("Aidant", "Marie", "aidant@test.com", "abcd");
$famille->ajouterMembre($aidant, Role::AIDANT);
assertTrue(in_array($aidant, $famille->getAidants()), "L'utilisateur AIDANT est bien ajouté");
assertTrue(count($famille->getAidants()) === 1, "Il y a 1 aidant");

//Ajouter un pro
$pro = new Utilisateur("Pro", "Luc", "pro@test.com", "pass");
$famille->ajouterMembre($pro, Role::PERSONNEL_PRO);
assertTrue(in_array($pro, $famille->getPersonnelsPro()), "Le personnel PRO est bien ajouté");
assertTrue(count($famille->getPersonnelsPro()) === 1, "Il y a 1 personnel pro");

// Ajouter un aidé
$aide = new Utilisateur("Dupont", "Paul", "aide@test.com", "1234");
$famille->ajouterMembre($aide, Role::AIDE);
assertTrue($famille->getPersonneAides() === $aide, "L'utilisateur DUPONT Paul est bien ajouté");
assertTrue(count($famille->getAidants()) === 1, "Il y a 1 personne aidés");


// Ajouter un deuxième aidant
$aidant = new Utilisateur("Pierre", "Marie", "aidant@test.com", "abcd");
$famille->ajouterMembre($aidant, Role::AIDANT);
assertTrue(in_array($aidant, $famille->getAidants()), "L'utilisateur PIERRE Marie est bien ajouté");
assertTrue(count(value: $famille->getAidants()) === 2, "Il y a 2 aidants");

// Supprimer un aidant
$famille->supprimerMembre($aidant, Role::AIDANT);
assertTrue(!in_array($aidant, $famille->getAidants()), "L'utilisateur AIDANT a été supprimé");
assertTrue(count(value: $famille->getAidants()) === 1, "Il ne reste qu'un aidant");

// Supprimer admin vivant -> doit lever exception
try {
    $famille->supprimerMembre($admin, Role::ADMIN);
    echo "ECHEC : Admin vivant supprimé (erreur attendue)\n";
} catch (Exception $e) {
    echo "OK : Impossible de supprimer un admin vivant\n";
}

// Faire mourir l'admin et supprimer
$admin->mourir();
$famille->supprimerMembre($admin, Role::ADMIN);
assertTrue($famille->getAidantAdmin() === null, "Admin mort supprimé avec succès");

// Tester exception si on ajoute un deuxième aidé
$autreAide = new Utilisateur("Autre", "Aide", "autre@test.com", "pwd");
try {
    $famille->ajouterMembre($autreAide, Role::AIDE);
    echo "ECHEC : Deuxième AIDE ajouté (erreur attendue)\n";
} catch (Exception $e) {
    echo "OK : Exception levée pour deuxième AIDE\n";
}

echo "\n🎉 Tests Famille terminés\n";

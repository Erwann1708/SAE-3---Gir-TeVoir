<?php

require_once __DIR__ . '/../model/Utilisateur.class.php';
require_once __DIR__ . '/../model/Famille.class.php';
require_once __DIR__ . '/../model/Role.enum.php';

function assertTrue($condition, $message) {
    if (!$condition) {
        echo "ECHEC : $message\n";
    } else {
        echo "OK : $message\n";
    }
}

$user = new Utilisateur("Dupont", "Jean", "jean@dupont.fr", "secret");


// Création d'un user
assertTrue($user->getNom() === "Dupont", "Nom correct");
assertTrue($user->getPrenom() === "Jean", "Prénom correct");
assertTrue($user->getEmail() === "jean@dupont.fr", "Email correct");
assertTrue($user->estVivant() === true, "Utilisateur vivant par défaut");

// Mot de passe
assertTrue($user->verifierMotDePasse("secret"), "Mot de passe valide");
assertTrue(!$user->verifierMotDePasse("mauvais"), "Mot de passe invalide");

// Vie / mort
$user->mourir();
assertTrue(!$user->estVivant(), "Utilisateur mort");

$user->vivre();
assertTrue($user->estVivant(), "Utilisateur vivant");

// Famille
/*A TESTER APRES LE TEST DE FAMILLE
$famille = new Famille($user, "FamilleDeUser");

assertTrue(count($user->getFamilles()) === 1, "Famille ajoutée");

$user->supprimerFamille($famille);
assertTrue(count($user->getFamilles()) === 0, "Famille supprimée");
*/
echo "\n Tests terminés\n";



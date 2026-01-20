<?php
require_once (__DIR__ . '/../model/Utilisateur.class.php');
require_once (__DIR__ . '/../model/Fichier.class.php');

// fonctions d'assertions simples
function assertTrue($cond, $msg) {
    if ($cond) {
        echo "OK : $msg\n";
    } else {
        echo "ECHEC : $msg\n";
    }
}

$utilisateur = new Utilisateur("nom", "prenom", "utilisateur@test.com", "mdp");

// test pour l'initialisation
$date = "2023-12-25";
$nom = "sae.zip";
$fichier = new Fichier($nom, $date, $utilisateur);

assertTrue($fichier->getNom() === $nom, "nom correct");
assertTrue($fichier->getDateModification() === $date, "date correct");
assertTrue($fichier->getTaille() == 0.0, "taille correct");

// test rechercher()
$fichier2 = new Fichier("photo.jpg", "2024-01-01", $utilisateur);
assertTrue($fichier2->rechercher("photo.jpg") === "photo.jpg", "fichier retrouvé");
assertTrue($fichier2->rechercher("image.png") === "", "fichier pas retrouvé");

// test afficher()
echo "test affichage : \n";
$fichier3 = new Fichier("note.txt", "2024-01-01", $utilisateur);
$fichier3->afficher(); 

echo "\n\n tests fichier terminés\n";
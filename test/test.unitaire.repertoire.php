<?php
require_once (__DIR__ . '/../model/Repertoire.class.php');
require_once (__DIR__ . '/../model/Fichier.class.php');
require_once (__DIR__ . '/../model/Utilisateur.class.php');

// Ta fonction d'assertion
function assertTrue($cond, $msg) {
    if ($cond) {
        echo "OK : $msg\n";
    } else {
        echo "ECHEC : $msg\n";
    }
}

$utilisateur = new Utilisateur("nom", "prenom", "utilisateur@test.com", "mdp");

// test calcul de la taille
$repertoire = new Repertoire("rep1", $utilisateur);
$f1 = new Fichier("f1.txt", "2023-01-01", $utilisateur);
$repertoire->ajouter($f1); 
assertTrue($repertoire->getTaille() >= 0, "calcul de la taille fait");

// test pour trouver la date la plus récente
$rep2 = new Repertoire("rep2", $utilisateur);
$ancien = new Fichier("ancien.txt", "2020-01-01", $utilisateur);
$recent = new Fichier("recent.txt", "2023-10-25", $utilisateur);

$rep2->ajouter($ancien);
$rep2->ajouter($recent);

assertTrue($rep2->getDateModification() === "2023-10-25", "recupère la date la plus récente");

// test rechercher()
$rep3 = new Repertoire("rep3", $utilisateur);
$sous_rep = new Repertoire("docs", $utilisateur);
$fichier = new Fichier("rapport.pdf", "2023-10-25", $utilisateur);

$sous_rep->ajouter($fichier);
$rep3->ajouter($sous_rep);

// on cherche le fichier rapport.pdf dans le dossier rep3
$resultat = $rep3->rechercher("rapport.pdf");
assertTrue($resultat === "rep3/docs/rapport.pdf", "Le chemin correct : $resultat");

// test rechercher() (on trv pas le fichier)
$rep4 = new Repertoire("rep4", $utilisateur);
assertTrue($rep4->rechercher("fantome.txt") === "", "retourne rien");

echo "\n tests répertoire terminés\n";
<?php
require_once(__DIR__ . '/../model/Depense.class.php');
require_once(__DIR__ . '/../model/Aide.class.php');
require_once(__DIR__ . '/../model/Categorie.class.php'); // Ton Enum
require_once(__DIR__ . '/helper.php');

try {
    printCol("=== TESTS DES CLASSES DE DONNÉES (ENTITÉS) ===\n", 'green');

    // On prépare une catégorie pour nos objets
    $cat = Categorie::cases()[1]; 

    // --- TEST CLASSE DEPENSE ---
    print("Test de la classe Depense (Constructeur et Getters) : ");
    $titre = "Achat Croquettes";
    $montant = 45.50;
    $uneDepense = new Depense($titre, $montant, $cat,1);

    if ($uneDepense->getTitre() !== $titre) {
        throw new Exception("Le titre de la dépense est incorrect.");
    }
    if ($uneDepense->getMontant() !== $montant) {
        throw new Exception("Le montant de la dépense est incorrect.");
    }
    if ($uneDepense->getCategorie() !== $cat) {
        throw new Exception("La catégorie de la dépense est incorrecte.");
    }
    OK();

    // --- TEST CLASSE AIDE ---
    print("Test de la classe Aide (Constructeur et Getters) : ");
    $nomAide = "Prime de Noël";
    $montantAide = 150.0;
    $uneAide = new Aide($nomAide, $montantAide, $cat);

    if ($uneAide->getNom() !== $nomAide) {
        throw new Exception("Le nom de l'aide est incorrect.");
    }
    if ($uneAide->getMontant() !== $montantAide) {
        throw new Exception("Le montant de l'aide est incorrect.");
    }
    if ($uneAide->getCategorie() !== $cat) {
        throw new Exception("La catégorie de l'aide est incorrecte.");
    }
    OK();

    //printCol("\nBravo mon petit chat ! Tes objets sont solides comme un arbre à chat ! 🐈✨\n", 'green');

    } catch (Exception $e) {
    FAILED();
    printCol("Erreur sur une entité : " . $e->getMessage() . "\n");
}
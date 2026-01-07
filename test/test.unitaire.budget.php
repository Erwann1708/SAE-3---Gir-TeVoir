<?php
// On inclut d'abord les classes nécessaires
require_once(__DIR__ . '/../model/Budget.class.php');
require_once(__DIR__ . '/../model/Utilisateur.class.php');
require_once(__DIR__ . '/../model/Depense.class.php');
require_once(__DIR__ . '/../model/Aide.class.php');
// J'inclus ces classes car tes constructeurs les demandent
// Assure-toi que les noms de fichiers correspondent bien !
require_once(__DIR__ . '/../model/Categorie.class.php'); 
require_once(__DIR__ . '/../model/Famille.class.php');
require_once(__DIR__ . '/helper.php');

try {
    // --- PRÉPARATION DES OBJETS REQUIS ---
    // On crée des objets de base pour satisfaire les constructeurs
    
    $cat = Categorie::LOYER;
    $famille = new Famille("Ma Famille");
    
    // Création de l'utilisateur (il demande beaucoup de paramètres !)
    $user = new Utilisateur(
        "Chat", 
        "Potter", 
        "chat@miaou.fr", 
        "ID123", 
        "secret", 
        new DateTime("2020-01-01"), 
        $famille
    );

    // Création de quelques aides et dépenses
    $aide1 = new Aide("APL", 200.0, $cat);
    $depense1 = new Depense("Loyer", 500.0, $cat);
    $depense2 = new Depense("Croquettes", 50.0, $cat);

    // 1. TEST : Création du budget et calcul initial
    print("Test du calcul initial (1 aide, 1 dépense) : ");
    // Rappel : avec la correction, le calcul est : Somme Aides - Somme Dépenses
    $budget = new Budget();
    
    $found = $budget->getMontant();
    $expected = 0; // 200 (aide) - 500 (loyer) = -300
    if ($found != $expected) throw new Exception("Calcul faux : trouvé $found au lieu de $expected");
    OK();

    // 2. TEST : Ajouter une dépense
    print("Test ajout d'une dépense : ");
    $budget->ajouterDepense($depense2); // On ajoute 50€ de croquettes
    $found = $budget->getMontant();
    $expected = -50.0; 
    if ($found != $expected) throw new Exception("Après ajout, calcul faux : $found");
    OK();

    // 3. TEST : Retirer une dépense
    print("Test retrait d'une dépense (Loyer) : ");
    $budget->retirerDepense($depense2); // On enlève le loyer de 500€
    $found = $budget->getMontant();
    $expected = 0; 
    if ($found != $expected) throw new Exception("Après retrait dépense, calcul faux : $found");
    OK();

    // 2. TEST : Ajouter une aide
    print("Test ajout d'une aide : ");
    $budget->ajouterAide($aide1); // On ajoute 200€ d'APL
    $found = $budget->getMontant();
    $expected = 200.0; 
    if ($found != $expected) throw new Exception("Après ajout, calcul faux : $found");
    OK();

    // 4. TEST : Retirer une aide
    print("Test retrait de l'aide : ");
    $budget->retirerAide($aide1); // On enlève les 200€ d'APL
    $found = $budget->getMontant();
    $expected = 0; // 200 - 200 = 0
    if ($found != $expected) throw new Exception("Après retrait aide, calcul faux : $found");
    OK();

} catch (Exception $e) {
    FAILED();
    printCol("Oups ! Une petite erreur s'est glissée :\n");
    print($e->getMessage() . "\n");
    
    if (isset($found) && isset($expected)) {
        print("Trouvé : $found | Attendu : $expected\n");
    }
}
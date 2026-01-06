<?php
require_once(__DIR__ . '/../model/Budget.class.php');
require_once(__DIR__ . '/../model/Depense.class.php');
require_once(__DIR__ . '/../model/Aide.class.php');
require_once(__DIR__ . '/../model/Utilisateur.class.php');
require_once(__DIR__ . '/helper.php');

try {
    // --- PRÉPARATION ---
    // On crée un utilisateur de test
    $user = new Utilisateur(['nom' => 'Testeur']);
    
    // On crée quelques objets pour nos tests
    $depense1 = new Depense(['titre' => 'Croquettes', 'montant' => 20]);
    $depense2 = new Depense(['titre' => 'Litière', 'montant' => 10]);
    $aide1 = new Aide(['nom' => 'Cadeau Mamie', 'montant' => 50]);

    // 1. TEST : Instanciation et calcul initial
    print("Test du calcul initial (1 aide, 1 dépense) : ");
    $budget = new Budget([$depense1], [$aide1], $user);
    
    $found = $budget->calculerBudget();
    $expected = 30; // 50 (aide) - 20 (depense) = 30
    if ($found != $expected) throw new Exception("Calcul faux : $found au lieu de $expected");
    OK();

    // 2. TEST : Ajouter une dépense
    print("Test ajout d'une dépense : ");
    $budget->ajouterDepense($depense2);
    $found = $budget->calculerBudget();
    $expected = 20; // 50 - 20 - 10 = 20
    if ($found != $expected) throw new Exception("Après ajout, calcul faux : $found");
    OK();

    // 3. TEST : Retirer une dépense
    print("Test retrait d'une dépense : ");
    $budget->retirerDepense($depense1); // On retire les croquettes (20)
    $found = $budget->calculerBudget();
    $expected = 40; // 50 - 10 = 40
    if ($found != $expected) throw new Exception("Après retrait, calcul faux : $found");
    OK();

    // 4. TEST : Retirer une aide
    print("Test retrait de la seule aide : ");
    $budget->retirerAide($aide1);
    $found = $budget->calculerBudget();
    $expected = -10; // 0 - 10 = -10
    if ($found != $expected) throw new Exception("Après retrait aide, calcul faux : $found");
    OK();

} catch (Exception $e) {
    FAILED();
    printCol("Erreur dans la logique de la classe Budget :\n");
    print($e->getMessage() . "\n");
    printCol("Détails de l'objet Budget au moment de l'erreur :\n");
    var_dump($budget);
}
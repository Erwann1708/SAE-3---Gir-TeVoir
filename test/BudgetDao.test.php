<?php
// ========================================================================
// TEST BUDGET DAO (Final Version)
// ========================================================================
require_once 'framework/DAL.php';
require_once 'model/BudgetDAO.php';
require_once 'model/Depense.class.php';
require_once 'model/Utilisateur.class.php';

require_once 'test/helper.php'; 

print_err("=== Lancement des tests BudgetDAO ===\n\n");

$dal = DAL::get();

// IDs FIXES (5000)
$testUserId = 5000;
$testFamilleId = 5000;
$testBudgetId = 5000;

// ========================================================================
// 0. NETTOYAGE PRÉVENTIF
// ========================================================================
try {
    $dal->prepare("DELETE FROM depense WHERE budget_id = $testBudgetId")->execute();
    $dal->prepare("DELETE FROM budget WHERE budget_id = $testBudgetId")->execute();
    $dal->prepare("DELETE FROM famille WHERE famille_id = $testFamilleId")->execute();
    $dal->prepare("DELETE FROM utilisateur WHERE utilisateur_id = $testUserId")->execute();
} catch (Exception $e) {
    // On ignore
}

try {
    $budgetDao = new BudgetDAO();

    // ========================================================================
    // 1. SETUP : CRÉATION DES DONNÉES
    // ========================================================================
    print_err("1. Creation de l'environnement de test (IDs 5000)... ");

    // 1.1 Utilisateur
    $sqlUser = "INSERT INTO utilisateur (utilisateur_id, nom, prenom, mdp, email, datenaissance) 
                VALUES ($testUserId, 'Testeur', 'Budget', 'Secret123', 'testeur.budget@test.com', '2000-01-01')";
    $dal->prepare($sqlUser)->execute();

    // 1.2 Famille (Juste l'ID comme vu précédemment)
    $dal->prepare("INSERT INTO famille (famille_id) VALUES ($testFamilleId)")->execute();

    // 1.3 Budget
    $dal->prepare("INSERT INTO budget (budget_id, famille_id) 
                   VALUES ($testBudgetId, $testFamilleId)")->execute();

    // 1.4 Dépense
    // --- CORRECTION ICI : On met 'DIVERS' au lieu de 'LOISIRS' ---
    // car 'LOISIRS' n'est pas autorisé par ta contrainte CHECK
    $sqlDepense = "INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep) 
                   VALUES ($testBudgetId, $testUserId, 'Loisirs', 'Test Unitaire', 50.00, CURRENT_DATE)";
    $dal->prepare($sqlDepense)->execute();
    
    OK(); 

    // ========================================================================
    // 2. EXÉCUTION DES TESTS
    // ========================================================================

    // --- TEST A : Récupération ---
    print_err("2. Test recuperation budget (getByFamilleId)... ");
    $monBudget = $budgetDao->getByFamilleId($testFamilleId);

    if ($monBudget !== null && $monBudget instanceof Budget) {
        OK();
    } else {
        FAILED();
        print_err("   -> Erreur : Objet null ou type incorrect.\n");
    }

    // --- TEST B : Vérification IDs ---
    print_err("3. Test coherence des IDs... ");
    if ($monBudget->getId() == $testBudgetId && $monBudget->getFamilleId() == $testFamilleId) {
        OK();
    } else {
        FAILED();
        print_err("   -> IDs incorrects (Attendu: B=$testBudgetId F=$testFamilleId, Recu: B=" . $monBudget->getId() . " F=" . $monBudget->getFamilleId() . ")\n");
    }

    // --- TEST C : Injection dépenses ---
    print_err("4. Test injection des depenses... ");
    $depenses = $monBudget->getDepenses();
    if (count($depenses) > 0 && $depenses[0]->getTitre() === 'Test Unitaire') {
        OK();
    } else {
        FAILED();
        print_err("   -> Erreur : Pas de depense trouvee ou mauvais titre.\n");
    }

    // --- TEST D : Calcul Solde ---
    print_err("5. Test calcul du solde (-50.00)... ");
    $soldeAttendu = -50.0;
    if (abs($monBudget->getMontant() - $soldeAttendu) < 0.001) {
        OK();
    } else {
        FAILED();
        print_err("   -> Erreur Solde (Attendu: $soldeAttendu, Recu: " . $monBudget->getMontant() . ")\n");
    }

} catch (Exception $e) {
    print_err("\n");
    FAILED();
    print_err("ERREUR CRITIQUE : " . $e->getMessage() . "\n");
} finally {
    // ========================================================================
    // 3. NETTOYAGE FINAL
    // ========================================================================
    print_err("\nNettoyage de la base de donnees... ");
    
    if ($dal) {
        $dal->prepare("DELETE FROM depense WHERE budget_id = $testBudgetId")->execute();
        $dal->prepare("DELETE FROM budget WHERE budget_id = $testBudgetId")->execute();
        $dal->prepare("DELETE FROM famille WHERE famille_id = $testFamilleId")->execute();
        $dal->prepare("DELETE FROM utilisateur WHERE utilisateur_id = $testUserId")->execute();
    }
    OK();
    print_err("Fin des tests.\n");
}
?>
<?php
// On inclut les fichiers nécessaires (vérifie bien tes chemins !)
require_once(__DIR__ . '/../model/DepenseDAO.php');
require_once(__DIR__ . '/../model/Depense.class.php');

// Fonctions d'aide (OK, printCol...) fournies par le prof
require_once(__DIR__ . '/../test/helper.php');

try {
    // --- 0. Initialisation ---
    print("Création de l'objet DepenseDAO : ");
    $dao = new DepenseDAO();
    OK();

    // ATTENTION : Il faut des ID existants dans ta base pour budget et utilisateur !
    // Si tu n'as pas de budget n°1 ou d'user n°1, change ces valeurs.
    $budgetIdTest = 1; 
    $userIdTest = 1; 

    // --- 1. Test d'INSERTION (save) ---
    print("Test d'insertion (save) : ");
    
    // On crée un objet Dépense (sans ID pour l'instant)
    $depense = new Depense("Test Pizza", 12.50, "Alimentation");
    
    // On tente la sauvegarde
    if (!$dao->save($budgetIdTest, $userIdTest, $depense)) {
        throw new Exception("La méthode save() a retourné false.");
    }

    // Vérification que l'ID a bien été mis à jour par le DAO
    $newId = $depense->getId();
    if ($newId == -1) {
        throw new Exception("L'ID de l'objet n'a pas été mis à jour après insertion.");
    }
    
    print('(id=' . $newId . ') : ');
    OK();


    // --- 2. Test de LECTURE UNIQUE (getById) ---
    print("Vérification de l'insertion (getById) : ");
    
    $readDepense = $dao->getById($newId);
    
    // Vérification si l'objet est trouvé
    if ($readDepense === null) {
        throw new Exception("La dépense ID $newId est introuvable en base.");
    }

    // Vérification des valeurs
    $expectedTitre = "Test Pizza";
    if ($readDepense->getTitre() != $expectedTitre) {
        printCol("\nTrouvé : " . $readDepense->getTitre() . "\n");
        printCol("Attendu : " . $expectedTitre . "\n");
        throw new Exception("Le titre récupéré ne correspond pas.");
    }
    OK();


    // --- 3. Test de LECTURE GROUPEE (getByBudget) ---
    print("Test de lecture par budget (getByBudget) : ");
    
    $liste = $dao->getByBudget($budgetIdTest);
    
    if (empty($liste)) {
        throw new Exception("La liste retournée est vide (alors qu'on vient d'insérer).");
    }

    // On cherche notre dépense dans la liste
    $found = false;
    foreach ($liste as $d) {
        if ($d->getId() == $newId) {
            $found = true;
            break;
        }
    }

    if (!$found) {
        throw new Exception("La dépense créée n'apparaît pas dans la liste du budget.");
    }
    OK();


    // --- 4. Test de MISE A JOUR (update) ---
    print("Test de mise à jour (update) : ");
    
    // On modifie l'objet localement
    $depense->setMontant(20.00);
    $depense->setTitre("Pizza XL");
    
    // On envoie en base
    if (!$dao->update($depense)) {
        throw new Exception("La méthode update() a retourné false.");
    }

    // On relit en base pour être sûr que ça a changé là-bas aussi
    $checkUpdate = $dao->getById($newId);
    if ($checkUpdate->getMontant() != 20.00) {
        printCol("\nMontant en base : " . $checkUpdate->getMontant() . "\n");
        printCol("Attendu : 20.00\n");
        throw new Exception("Le montant n'a pas été modifié en base.");
    }
    OK();


    // --- 5. Test de SUPPRESSION (delete) ---
    print("Test de suppression (delete) : ");
    
    if (!$dao->delete($newId)) {
        throw new Exception("La méthode delete() a retourné false.");
    }

    // On vérifie qu'elle n'existe plus
    if ($dao->getById($newId) !== null) {
        throw new Exception("La dépense existe toujours en base après suppression.");
    }
    OK();

} catch (Exception $e) {
    printCol("\nErreur sur DepenseDAO : " . $e->getMessage() . "\n");
}
?>
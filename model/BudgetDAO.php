<?php

class BudgetDAO {

/*--------------------------------------------------------*/
/*---------------------Methodes CRUD--------------------- */


    /**
     * CREATE : Sauvegarde une dépense dans la base de données
     */
    public function saveDepense(int $userId, int $budgetId, Depense $depense): bool {
        $dal = DAL::get();
        $stmt = $dal->prepare("
            INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep) 
            VALUES (:bid, :uid, :cat, :nom, :mt, CURRENT_DATE)
        ");

        return $stmt->execute([
            'bid' => $budgetId,
            'uid' => $userId,
            'cat' => $depense->getCategorie(),
            'nom' => $depense->getTitre(),
            'mt'  => $depense->getMontant()
        ]);
    }

}






?>
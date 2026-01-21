<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Projet.class.php');

class ProjetDAO {
    
    /**
     * Récupère tous les projets associés à un budget donné.
     * @param int $budgetId L'ID du budget.
     * @return Projet[] Liste des projets.
     */
    public function getByBudget(int $budgetId): array {
        $dal = DAL::get();
        $sql = "SELECT * FROM projet WHERE budget_id = :bid ORDER BY projet_id DESC";
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['bid' => $budgetId]);
            $projets = [];
            while ($row = $stmt->fetch()) {
                $projets[] = new Projet(
                    $row['nom'], 
                    (float)$row['montant_cible'], 
                    (float)$row['montant_actuel'], 
                    (int)$row['projet_id']
                );
            }
            return $projets;
        } catch (PDOException $e) { return []; }
    }


    /**
     * Enregistre un nouveau projet dans la base de données.
     * @param int $budgetId L'ID du budget associé.
     * @param Projet $projet Le projet à enregistrer.
     * @return bool Succès ou échec de l'opération.
     */
    public function save(int $budgetId, Projet $projet): bool {
        $dal = DAL::get();
        $sql = "INSERT INTO projet (budget_id, nom, montant_cible, montant_actuel) VALUES (:bid, :nom, :cible, :actuel)";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'bid' => $budgetId,
                'nom' => $projet->getNom(),
                'cible' => $projet->getMontantCible(),
                'actuel' => $projet->getMontantActuel()
            ]);
        } catch (PDOException $e) { return false; }
    }

    /**
     * Met à jour un projet existant dans la base de données.
     * @param Projet $projet Le projet à mettre à jour.
     * @return bool Succès ou échec de l'opération.
     */
    public function update(Projet $projet): bool {
        $dal = DAL::get();
        // On ne met à jour QUE le nom et le montant cible
        $sql = "UPDATE projet SET nom = :nom, montant_cible = :cible WHERE projet_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'nom' => $projet->getNom(),
                'cible' => $projet->getMontantCible(),
                'id' => $projet->getId()
            ]);
        } catch (PDOException $e) { return false; }
    }


    /**
     * Supprime un projet de la base de données.
     * @param int $id L'ID du projet à supprimer.
     * @return bool Succès ou échec de l'opération.
     */
    public function delete(int $id): bool {
        $dal = DAL::get();
        return $dal->prepare("DELETE FROM projet WHERE projet_id = :id")->execute(['id' => $id]);
    }
    

    /**
     * Met à jour le montant actuel d'un projet.
     * @param int $id L'ID du projet.
     * @param float $nouveauMontant Le nouveau montant actuel.
     * @return bool Succès ou échec de l'opération.
     */
    public function updateMontant(int $id, float $nouveauMontant): bool {
        $dal = DAL::get();
        return $dal->prepare("UPDATE projet SET montant_actuel = :mt WHERE projet_id = :id")
                   ->execute(['mt' => $nouveauMontant, 'id' => $id]);
    }
}
?>
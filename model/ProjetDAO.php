<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Projet.class.php');

class ProjetDAO {
    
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

    public function delete(int $id): bool {
        $dal = DAL::get();
        return $dal->prepare("DELETE FROM projet WHERE projet_id = :id")->execute(['id' => $id]);
    }
    
    // Pour ajouter de l'argent au projet (optionnel pour l'instant mais utile)
    public function updateMontant(int $id, float $nouveauMontant): bool {
        $dal = DAL::get();
        return $dal->prepare("UPDATE projet SET montant_actuel = :mt WHERE projet_id = :id")
                   ->execute(['mt' => $nouveauMontant, 'id' => $id]);
    }
}
?>
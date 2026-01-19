<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Depense.class.php');

class DepenseDAO {

    
    // --- CREATE (Avec la vraie date) ---
    public function save(int $budgetId, int $userId, Depense $depense): bool {
        $dal = DAL::get();
        // On remplace CURRENT_DATE par :date_dep
        $sql = "INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep) 
                VALUES (:bid, :uid, :cat, :nom, :mt, :date_dep)";
        try {
            $stmt = $dal->prepare($sql);
            $success = $stmt->execute([
                'bid' => $budgetId,
                'uid' => $userId,
                'cat' => $depense->getCategorie(),
                'nom' => $depense->getTitre(),
                'mt'  => $depense->getMontant(),
                'date_dep' => $depense->getDate() // <--- On envoie la date choisie
            ]);

            if ($success) {
                $depense->setId((int)$dal->lastInsertId());
                return true;
            }
        } catch (PDOException $e) {
            throw new Exception("Erreur SQL : " . $e->getMessage());
        }
        return false;
    }

    // --- READ BY PERIOD (Avec récupération de la date) ---
    public function getByBudgetAndPeriod(int $budgetId, string $dateDebut, string $dateFin): array {
        $dal = DAL::get();
        $sql = "SELECT * FROM depense WHERE budget_id = :bid AND date_dep >= :start AND date_dep <= :end ORDER BY date_dep DESC";
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['bid' => $budgetId, 'start' => $dateDebut, 'end' => $dateFin]);
            $depenses = [];
            while ($row = $stmt->fetch()) {
                // On passe la date au constructeur (5ème paramètre)
                $depenses[] = new Depense(
                    $row['nom'], 
                    (float)$row['montant'], 
                    $row['categorie'], 
                    (int)$row['depense_id'],
                    $row['date_dep'] // <--- Ici
                );
            }
            return $depenses;
        } catch (PDOException $e) { return []; }
    }

    // --- READ BY ID ---
    public function getById(int $depenseId): ?Depense {
        $dal = DAL::get();
        $sql = "SELECT * FROM depense WHERE depense_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['id' => $depenseId]);
            $row = $stmt->fetch();
            if ($row) {
                return new Depense($row['nom'], (float)$row['montant'], $row['categorie'], (int)$row['depense_id'], $row['date_dep']);
            }
            return null;
        } catch (PDOException $e) { return null; }
    }

    // --- UPDATE (Avec date) ---
    public function update(Depense $depense): bool {
        $dal = DAL::get();
        // On met à jour la date aussi
        $sql = "UPDATE depense SET nom = :nom, montant = :mt, categorie = :cat, date_dep = :date_dep WHERE depense_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'nom' => $depense->getTitre(),
                'mt'  => $depense->getMontant(),
                'cat' => $depense->getCategorie(),
                'date_dep' => $depense->getDate(), // <--- Ici
                'id'  => $depense->getId()
            ]);
        } catch (PDOException $e) { return false; }
    }
    
    // --- DELETE ---
    public function delete(int $depenseId): bool {
        $dal = DAL::get();
        $sql = "DELETE FROM depense WHERE depense_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute(['id' => $depenseId]);
        } catch (PDOException $e) { return false; }
    }

    // Méthode héritée (si tu l'utilises encore ailleurs)
    public function getByBudget(int $budgetId): array {
        return $this->getByBudgetAndPeriod($budgetId, '1900-01-01', '2100-12-31');
    }

    // Récupère toutes les dépenses d'un utilisateur spécifique
   public function getDepensesByUtilisateur(int $userId): array {
    $dal = DAL::get();
    // On filtre UNIQUEMENT sur l'utilisateur_id de la table depense
    $sql = "SELECT * FROM depense 
            WHERE utilisateur_id = :userId
            ORDER BY date_dep DESC";
    
    try {
        $stmt = $dal->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        
        $depenses = [];
        while ($row = $stmt->fetch()) {
            $depenses[] = new Depense(
                $row['nom'],
                (float)$row['montant'],
                $row['categorie'],
                (int)$row['depense_id'],
                $row['date_dep']
            );
        }
        return $depenses;
    } catch (PDOException $e) {
        return [];
    }
}
}
?>
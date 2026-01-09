<?php

class DepenseDAO {

/*--------------------------------------------------------*/
/*---------------------Methodes CRUD--------------------- */


    /**
     * CREATE : Sauvegarde une dépense
     * En cas d'erreur, elle lance une Exception pour que le contrôleur puisse afficher un message.
     */
    public function save(int $budgetId, int $userId, Depense $depense): bool {
        $dal = DAL::get();
        // Requête SQL
        $sql = "INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep) VALUES (:bid, :uid, :cat, :nom, :mt, CURRENT_DATE)";
        try {
            $stmt = $dal->prepare($sql);
            $success = $stmt->execute([
                'bid' => $budgetId,
                'uid' => $userId,
                'cat' => $depense->getCategorie(),
                'nom' => $depense->getTitre(),
                'mt'  => $depense->getMontant()
            ]);

            // Si l'insertion marche, on met à jour l'ID de l'objet PHP
            if ($success) {
                $newId = (int)$dal->lastInsertId();
                $depense->setId($newId);
                return true;
            }
            
        } catch (PDOException $e) {
            // On vérifie si c'est une erreur de contrainte (ex: mauvaise catégorie)
            if ($e->getCode() == '23514') { // Code SQL pour violation de CHECK constraint
                throw new Exception("Erreur : La catégorie choisie n'est pas valide.");
            }
            // Pour les autres erreurs techniques
            throw new Exception("Erreur technique lors de l'ajout : " . $e->getMessage());
        }
        return false;
    }

    /**
     * READ : Récupère toutes les dépenses liées à un budget donné.
     * Indispensable pour afficher la liste sur la page Budget.
     */
    public function getByBudget(int $budgetId): array {
        $dal = DAL::get();
        // On récupère toutes les colonnes, notamment depense_id pour pouvoir supprimer plus tard
        $sql = "SELECT * FROM depense WHERE budget_id = :bid ORDER BY date_dep DESC";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['bid' => $budgetId]);
            $depenses = [];
            while ($row = $stmt->fetch()) {
                // On utilise le constructeur : new Depense(titre, montant, categorie, id)
                // Attention : 'nom' dans la BDD correspond au 'titre' de l'objet
                $depense = new Depense(
                    $row['nom'], 
                    (float)$row['montant'], 
                    $row['categorie'],
                    (int)$row['depense_id'] //l'ID généré par SERIAL
                );
                $depenses[] = $depense;
            }
            return $depenses;
        } catch (PDOException $e) {
            error_log("Erreur de lecture des dépenses : " . $e->getMessage());
            return []; // Retourne un tableau vide en cas d'erreur
        }
    }

    /**
     * READ : Récupère une seule dépense par son ID.
     * Utile pour pré-remplir un formulaire de modification.
     */
    public function getById(int $depenseId): ?Depense {
        $dal = DAL::get();
        $sql = "SELECT * FROM depense WHERE depense_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['id' => $depenseId]);
            $row = $stmt->fetch();

            if ($row) {
                return new Depense(
                    $row['nom'], 
                    (float)$row['montant'], 
                    $row['categorie'], 
                    (int)$row['depense_id']
                );
            }
            return null; // Aucune dépense trouvée avec cet ID
        } catch (PDOException $e) {
            error_log("Erreur de lecture d'une dépense : " . $e->getMessage());
            return null;
        }
    }

    /**
     * DELETE : Supprime une dépense via son ID.
     */
    public function delete(int $depenseId): bool {
        $dal = DAL::get();
        $sql = "DELETE FROM depense WHERE depense_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute(['id' => $depenseId]);
        } catch (PDOException $e) {
            error_log("Erreur lors de la suppression de la dépense : " . $e->getMessage());
            return false;
        }
    }

    /**
     * UPDATE : Modifie une dépense existante (ex: erreur de montant).
     */
    public function update(Depense $depense): bool {
        $dal = DAL::get();
        $sql = "UPDATE depense 
                SET nom = :nom, montant = :mt, categorie = :cat 
                WHERE depense_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'nom' => $depense->getTitre(),
                'mt'  => $depense->getMontant(),
                'cat' => $depense->getCategorie(),
                'id'  => $depense->getId()
            ]);
        } catch (PDOException $e) {
            error_log("Erreur de mise à jour de la dépense : " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère les dépenses associées à un budget donné sur une période spécifique.
     * filtre jour, mois, année.
     */
    public function getByBudgetAndPeriod(int $budgetId, string $dateDebut, string $dateFin): array {
        $dal = DAL::get();
        // Sélectionne les dépenses comprises entre les dates (incluses)
        $sql = "SELECT * FROM depense 
                WHERE budget_id = :bid 
                AND date_dep >= :start 
                AND date_dep <= :end 
                ORDER BY date_dep DESC"; 
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['bid' => $budgetId, 'start' => $dateDebut, 'end' => $dateFin]);
            $depenses = [];
            while ($row = $stmt->fetch()) {
                $depenses[] = new Depense($row['nom'], (float)$row['montant'], $row['categorie'], (int)$row['depense_id']);
            }
            return $depenses;
        } catch (PDOException $e) { return []; }
    }

}






?>
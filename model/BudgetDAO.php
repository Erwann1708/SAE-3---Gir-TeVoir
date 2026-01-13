<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Budget.class.php');
require_once(__DIR__ . '/DepenseDAO.php');
require_once(__DIR__ . '/AideDAO.php');

class BudgetDAO {


/**
 * Sauvegarde un objet Budget en base de données.
 */
public function save(Budget $budget): bool {
    $sql = "INSERT INTO budget (famille_id, montant) VALUES (:fid, :montant) RETURNING budget_id";
    try {
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([
            'fid'     => $budget->getFamilleId(),
            'montant' => $budget->getMontant()
        ]);

        $row = $stmt->fetch();
        if ($row) {
            $budget->setId((int)$row['budget_id']);
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Erreur BudgetDAO::save : " . $e->getMessage());
        return false;
    }
    }


    /**
     * Récupère le budget associé à une famille donnée.
     * C'est la méthode principale à utiliser dans ton Contrôleur.
     */
    public function getByFamilleId(int $familleId): ?Budget {
        $dal = DAL::get();
        
        // On cherche la ligne dans la table 'budget' qui correspond à cette famille
        $sql = "SELECT * FROM budget WHERE famille_id = :fid";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['fid' => $familleId]);
            $row = $stmt->fetch();

            // Si cette famille n'a pas encore de budget dans la base
            if (!$row) {
                return null; 
            }

            // 1. Création de l'objet Budget
            // On initialise à 0, le montant se mettra à jour en ajoutant les dépenses/aides
            $budget = new Budget(0.0);
            
            // 2. Remplissage des IDs (grâce aux Setters que tu as ajoutés)
            $budget->setId((int)$row['budget_id']);
            $budget->setFamilleId((int)$row['famille_id']);

            // 3. Récupération et injection automatique des DÉPENSES
            // C'est ici que la magie opère : on appelle DepenseDAO
            $depenseDao = new DepenseDAO();
            
            // Important : on cherche les dépenses liées à l'ID DU BUDGET (pas celui de la famille)
            $mesDepenses = $depenseDao->getByBudget($budget->getId());

            foreach ($mesDepenses as $uneDepense) {
                // Cette méthode ajoute la dépense à la liste ET met à jour le montant du budget
                $budget->ajouterDepense($uneDepense);
            }

            
            
            $aideDao = new AideDAO();
            $mesAides = $aideDao->getByBudget($budget->getId());
            foreach ($mesAides as $uneAide) {
                $budget->ajouterAide($uneAide);
            }
            

            return $budget;

        } catch (PDOException $e) {
            // En cas d'erreur technique (ex: base de données éteinte)
            error_log("Erreur BudgetDAO::getByFamilleId : " . $e->getMessage());
            return null;
        }
    }

    /**
     * Permet de créer un budget vide pour une famille qui n'en a pas encore.
     * (Utile pour l'inscription d'une nouvelle famille)
     */
    public function create(int $familleId): bool {
        $sql = "INSERT INTO budget (famille_id) VALUES (:fid)";
        try {
            $dal = DAL::get();
            $stmt = $dal->prepare($sql);
            return $stmt->execute(['fid' => $familleId]);
        } catch (PDOException $e) {
            return false;
        }
    }


    /**
     * Récupère les dépenses associées à un budget donné sur une période spécifique.
     * filtre jour, mois, année.
     */
    public function getByBudgetAndPeriod(int $budgetId, string $dateDebut, string $dateFin): array {
        $dal = DAL::get();
        // On filtre par budget ET par date (inclusive)
        $sql = "SELECT * FROM depense 
                WHERE budget_id = :bid 
                AND date_dep >= :start 
                AND date_dep <= :end 
                ORDER BY date_dep DESC";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute([
                'bid'   => $budgetId,
                'start' => $dateDebut,
                'end'   => $dateFin
            ]);
            
            $depenses = [];
            while ($row = $stmt->fetch()) {
                $depense = new Depense(
                    $row['nom'], 
                    (float)$row['montant'], 
                    $row['categorie'],
                    (int)$row['depense_id']
                );
                // On pourrait aussi setter la date dans l'objet si ta classe Depense le gère
                // $depense->setDate($row['date_dep']); 
                $depenses[] = $depense;
            }
            return $depenses;
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
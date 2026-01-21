<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Budget.class.php');
require_once(__DIR__ . '/DepenseDAO.php');
require_once(__DIR__ . '/AideDAO.php');

class BudgetDAO {


/**
 * Enregistre un nouveau budget dans la base de données.
 * @param Budget $budget Le budget à enregistrer.
 * @return bool Succès ou échec de l'opération.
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
     * @param int $familleId L'ID de la famille.
     * @return Budget|null Le budget ou null si non trouvé.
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

            //Création de l'objet Budget
            // On initialise à 0, le montant se mettra à jour en ajoutant les dépenses/aides
            $budget = new Budget(0.0);
            
            //Remplissage des IDs (grâce aux Setters que tu as ajoutés)
            $budget->setId((int)$row['budget_id']);
            $budget->setFamilleId((int)$row['famille_id']);

            //Récupération et injection automatique des DÉPENSES
            $depenseDao = new DepenseDAO();
            
            //on cherche les dépenses liées à l'ID DU BUDGET 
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
            
            error_log("Erreur BudgetDAO::getByFamilleId : " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée un nouveau budget pour une famille donnée.
     * @param int $familleId L'ID de la famille.
     * @return bool Succès ou échec de l'opération.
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
     * Met à jour un budget existant dans la base de données.
     * @param Budget $budget Le budget à mettre à jour.
     * @return bool Succès ou échec de l'opération.
     */
    public function update(Budget $budget): bool {
        $sql = "UPDATE budget SET montant = :montant WHERE budget_id = :id";
        try {
            $dal = DAL::get();
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'montant' => $budget->getMontant(),
                'id' => $budget->getId()
            ]);
        } catch (PDOException $e) {
            error_log("Erreur BudgetDAO::update : " . $e->getMessage());
            return false;
        }
    }

    


    
}
?>
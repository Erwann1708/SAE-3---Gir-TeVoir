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
     * Met à jour le montant d'un budget existant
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
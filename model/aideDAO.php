<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Aide.class.php');
require_once(__DIR__ . '/Categorie.enum.php'); 

class AideDAO {

    public function getAidesSuivies(int $familleId): array {
        $sql = "SELECT a.aide_id, a.nom, sa.statut 
                FROM suivi_aide sa
                JOIN aide a ON sa.aide_id = a.aide_id
                WHERE sa.famille_id = :familleId
                ORDER BY a.aide_id DESC";
        
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':familleId' => $familleId]);
        return $stmt->fetchAll();
    }

    public function suivreAide(string $nomAide, int $familleId): bool {
        $dal = DAL::get();
        try {
            // Récupérer ou Créer le Budget
            $sqlBudget = "SELECT budget_id FROM budget WHERE famille_id = :familleId LIMIT 1";
            $stmt = $dal->prepare($sqlBudget);
            $stmt->execute([':familleId' => $familleId]);
            $res = $stmt->fetch();

            if ($res) {
                $budgetId = $res['budget_id'];
            } else {
                $dal->prepare("INSERT INTO budget (famille_id) VALUES (:id)")->execute([':id' => $familleId]);
                $budgetId = $dal->lastInsertId();
            }

            // Vérif doublon
            $sqlCheck = "SELECT aide_id FROM aide WHERE nom = :nom AND budget_id = :bid";
            $stmtCheck = $dal->prepare($sqlCheck);
            $stmtCheck->execute([':nom' => $nomAide, ':bid' => $budgetId]);
            $existing = $stmtCheck->fetch();

            if ($existing) {
                $aideId = $existing['aide_id'];
                $checkSuivi = $dal->prepare("SELECT 1 FROM suivi_aide WHERE aide_id = :aid AND famille_id = :fid");
                $checkSuivi->execute([':aid' => $aideId, ':fid' => $familleId]);
                if($checkSuivi->fetch()) return false;
            } else {
                $sqlInsert = "INSERT INTO aide (nom, budget_id, montant) VALUES (:nom, :bid, 0)";
                $stmtInsert = $dal->prepare($sqlInsert);
                $stmtInsert->execute([':nom' => $nomAide, ':bid' => $budgetId]);
                $aideId = $dal->lastInsertId();
            }

            $sqlSuivi = "INSERT INTO suivi_aide (aide_id, famille_id, statut, fichier_ajoute) 
                         VALUES (:aid, :fid, 'EN_COURS', FALSE)";
            return $dal->prepare($sqlSuivi)->execute([':aid' => $aideId, ':fid' => $familleId]);

        } catch (PDOException $e) {
            return false;
        }
    }

    public function getByBudget(int $budgetId): array {
        $dal = DAL::get();
        $sql = "SELECT * FROM aide WHERE budget_id = :bid";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute([':bid' => $budgetId]);
            $aides = [];
            
            while ($row = $stmt->fetch()) {
                //On force la catégorie AIDE
                $aide = new Aide(
                    $row['nom'], 
                    (float)$row['montant'], 
                    Categorie::AIDE 
                );
                
                // On définit l'ID
                $aide->setId((int)$row['aide_id']);
                
                $aides[] = $aide;
            }
            return $aides;
            
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
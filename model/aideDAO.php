<?php
require_once(__DIR__ . '/../framework/DAL.php');

class AideDAO {

    // Récupérer la liste pour l'affichage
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

    // Ajouter une aide (depuis le bouton "Suivre cette aide")
    public function suivreAide(string $nomAide, int $familleId): bool {
        $dal = DAL::get();
        
        try {
            // 1. Récupérer ou Créer le Budget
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

            // 2. Vérifier si l'aide existe déjà dans la table 'aide' (pour éviter les doublons de noms)
            $sqlCheck = "SELECT aide_id FROM aide WHERE nom = :nom AND budget_id = :bid";
            $stmtCheck = $dal->prepare($sqlCheck);
            $stmtCheck->execute([':nom' => $nomAide, ':bid' => $budgetId]);
            $existing = $stmtCheck->fetch();

            if ($existing) {
                $aideId = $existing['aide_id'];
                // Vérifier si elle est DÉJÀ suivie par la famille
                $checkSuivi = $dal->prepare("SELECT 1 FROM suivi_aide WHERE aide_id = :aid AND famille_id = :fid");
                $checkSuivi->execute([':aid' => $aideId, ':fid' => $familleId]);
                if($checkSuivi->fetch()) return false; // Déjà suivi, on ne fait rien
            } else {
                // Créer l'aide
                $sqlInsert = "INSERT INTO aide (nom, budget_id, montant) VALUES (:nom, :bid, 0)";
                $stmtInsert = $dal->prepare($sqlInsert);
                $stmtInsert->execute([':nom' => $nomAide, ':bid' => $budgetId]);
                $aideId = $dal->lastInsertId();
            }

            // 3. Créer le lien de suivi
            $sqlSuivi = "INSERT INTO suivi_aide (aide_id, famille_id, statut, fichier_ajoute) 
                         VALUES (:aid, :fid, 'EN_COURS', FALSE)";
            return $dal->prepare($sqlSuivi)->execute([':aid' => $aideId, ':fid' => $familleId]);

        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
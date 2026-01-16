<?php
require_once(__DIR__ . '/../framework/DAL.php');

class SuiviAideDAO {

    public function updateStatut(int $aideId, int $familleId, string $nouveauStatut): bool {
        $sql = "UPDATE suivi_aide SET statut = :statut WHERE aide_id = :aid AND famille_id = :fid";
        $dal = DAL::get();
        return $dal->prepare($sql)->execute([':statut' => $nouveauStatut, ':aid' => $aideId, ':fid' => $familleId]);
    }

    public function supprimerSuivi(int $aideId, int $familleId): bool {
        $dal = DAL::get();
        // Récupérer l'alerte ID avant de supprimer
        $stmt = $dal->prepare("SELECT alerte_id FROM suivi_aide WHERE aide_id = :aid AND famille_id = :fid");
        $stmt->execute([':aid' => $aideId, ':fid' => $familleId]);
        $res = $stmt->fetch();

        // Supprimer le suivi
        $ok = $dal->prepare("DELETE FROM suivi_aide WHERE aide_id = :aid AND famille_id = :fid")->execute([':aid' => $aideId, ':fid' => $familleId]);

        // Supprimer l'alerte orpheline
        if ($ok && $res && $res['alerte_id']) {
            $dal->prepare("DELETE FROM Alerte WHERE alerte_id = :alid")->execute([':alid' => $res['alerte_id']]);
        }
        return $ok;
    }

    public function creerRappel(int $aideId, int $familleId, string $dateAcceptation, string $frequence): bool {
        $dal = DAL::get();
        try {
            $dateDebut = new DateTime($dateAcceptation);
            $dateExpiration = clone $dateDebut;
            $dateRappel = clone $dateDebut;

            // LOGIQUE 3 SEMAINES / 1 SEMAINE
            if ($frequence === 'mensuel') {
                // L'aide dure 1 mois
                $dateExpiration->modify('+1 month');
                
                // Le rappel se déclenche 7 jours AVANT la fin
                $dateRappel = clone $dateExpiration;
                $dateRappel->modify('-7 days');
                
            } elseif ($frequence === 'annuel') {
                $dateExpiration->modify('+1 year');
                // Rappel 1 mois avant pour l'annuel (classique)
                $dateRappel->modify('+1 year');
                $dateRappel->modify('-1 month');
            } else {
                return false;
            }

            // Insertion Alerte
            $sqlAlerte = "INSERT INTO Alerte (famille_id, aide_id, date_expiration, date_rappel) 
                          VALUES (:fid, :aid, :dateExp, :dateRap)";
            $dal->prepare($sqlAlerte)->execute([
                ':fid' => $familleId, ':aid' => $aideId,
                ':dateExp' => $dateExpiration->format('Y-m-d'),
                ':dateRap' => $dateRappel->format('Y-m-d')
            ]);
            $alerteId = $dal->lastInsertId();

            return $dal->prepare("UPDATE suivi_aide SET alerte_id = :alid WHERE aide_id = :aid AND famille_id = :fid")
                       ->execute([':alid' => $alerteId, ':aid' => $aideId, ':fid' => $familleId]);

        } catch (Exception $e) { return false; }
    }
    
    // Valider le renouvellement (pousse les dates)
    public function validerRenouvellement(int $aideId, int $familleId): bool {
        $dal = DAL::get();
        $info = $this->getInfoRappel($aideId, $familleId);
        if (!$info) return false;

        try {
            $dateExp = new DateTime($info['date_expiration']);
            
            // On regarde l'écart actuel entre rappel et exp pour deviner la fréquence
            $dateRapActuelle = new DateTime($info['date_rappel']);
            $diffJours = $dateRapActuelle->diff($dateExp)->days;

            // Nouvelle date d'expiration
            if ($diffJours < 40) { // C'était du Mensuel
                $dateExp->modify('+1 month');
                
                // Nouveau rappel = Nouvelle Expiration - 7 jours
                $newDateRap = clone $dateExp;
                $newDateRap->modify('-7 days');
            } else { // C'était de l'Annuel
                $dateExp->modify('+1 year');
                
                // Nouveau rappel = Nouvelle Expiration - 1 mois
                $newDateRap = clone $dateExp;
                $newDateRap->modify('-1 month');
            }

            $sql = "UPDATE Alerte SET date_expiration = :de, date_rappel = :dr WHERE alerte_id = :alid";
            return $dal->prepare($sql)->execute([
                ':de' => $dateExp->format('Y-m-d'),
                ':dr' => $newDateRap->format('Y-m-d'),
                ':alid' => $info['alerte_id']
            ]);

        } catch (Exception $e) { return false; }
    }

    public function getInfoRappel(int $aideId, int $familleId) {
        $sql = "SELECT al.alerte_id, al.date_expiration, al.date_rappel 
                FROM suivi_aide sa
                JOIN Alerte al ON sa.alerte_id = al.alerte_id
                WHERE sa.aide_id = :aid AND sa.famille_id = :fid";
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':aid' => $aideId, ':fid' => $familleId]);
        return $stmt->fetch();
    }
}
?>
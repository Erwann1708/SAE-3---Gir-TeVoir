<?php
require_once(__DIR__ . '/../framework/DAL.php');

class FichierDAO {

    // Récupère les fichiers en passant par la table de liaison
    public function getFichiersByAide(int $familleId, int $aideId): array {
        $sql = "SELECT f.fichier_id, f.nom, f.date_creation 
                FROM fichier f
                JOIN documents_aides da ON f.fichier_id = da.fichier_id
                WHERE da.famille_id = :fid AND da.aide_id = :aid
                ORDER BY f.date_creation DESC";
        
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':fid' => $familleId, ':aid' => $aideId]);
        return $stmt->fetchAll();
    }

    public function getFichierById(int $fichierId) {
        $sql = "SELECT nom, contenu FROM fichierAide WHERE fichier_id = :id";
        
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':id' => $fichierId]);
        return $stmt->fetch();
    }

    // Ajoute le fichier ET crée le lien
    public function ajouterFichier(int $familleId, int $userId, int $aideId, string $nomFichier, string $contenuBase64): bool {
        $dal = DAL::get();
        
        try {
            //  Création du fichier
            $sqlFichier = "INSERT INTO fichierAide (famille_id, utilisateur_id, nom, date_creation, contenu) 
                           VALUES (:fid, :uid, :nom, CURRENT_DATE, :contenu)";
            $stmt = $dal->prepare($sqlFichier);
            $stmt->execute([
                ':fid' => $familleId,
                ':uid' => $userId,
                ':nom' => $nomFichier,
                ':contenu' => $contenuBase64
            ]);
            
            $fichierId = $dal->lastInsertId();

            //  Création du lien
            $sqlLien = "INSERT INTO documents_aides (aide_id, fichier_id, famille_id) 
                        VALUES (:aid, :fid, :famid)";
            $stmtLien = $dal->prepare($sqlLien);
            $stmtLien->execute([
                ':aid' => $aideId,
                ':fid' => $fichierId,
                ':famid' => $familleId
            ]);

            // Mise à jour statut
            $dal->prepare("UPDATE suivi_aide SET fichier_ajoute = TRUE WHERE aide_id = :aid AND famille_id = :fid")
                ->execute([':aid' => $aideId, ':fid' => $familleId]);

            return true;

        } catch (Exception $e) {
            return false;
        }
    }
}
?>
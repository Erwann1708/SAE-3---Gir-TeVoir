<?php
require_once(__DIR__ . '/../framework/DAL.php');

/**
 * La classe FichierDAO gère l'accès aux données pour les fichiers.
 * Elle permet d'effectuer des requêtes SQL pour récupérer, insérer et lier 
 * des documents stockés en base de données.
 */
class FichierDAO {

    /**
     * Récupère la liste des fichiers associés à une aide.
     * Effectue une jointure via la table de liaison 'documents_aides'.
     * Retourne un tableau de résultats trié par date de création.
     * @param int $familleId L'ID de la famille.
     * @param int $aideId L'ID de l'aide.
     * @return array Tableau des fichiers associés.
     */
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

    /**
     * Récupère les détails complets d'un fichier par son ID.
     * @param int $fichierId L'ID du fichier.
     * @return array|null Détails du fichier ou null s'il n'existe pas.
     */
    public function getFichierById(int $fichierId) {
        $sql = "SELECT nom, contenu FROM fichierAide WHERE fichier_id = :id";
        
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':id' => $fichierId]);
        return $stmt->fetch();
    }

    /**
     * Ajoute un nouveau fichier en base de données et crée les liens nécessaires.
     * Cette méthode gère l'insertion du fichier, la liaison avec l'aide et
     * la mise à jour du statut de suivi.
     * @param int $familleId L'ID de la famille.
     * @param int $userId L'ID de l'utilisateur.
     * @param int $aideId L'ID de l'aide.
     * @param string $nomFichier Le nom du fichier.
     * @param string $contenuBase64 Le contenu du fichier encodé en base64.
     * @return bool Succès ou échec de l'opération.
     */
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
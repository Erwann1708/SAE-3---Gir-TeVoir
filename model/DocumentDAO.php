 <?php

require_once(__DIR__ . '/../framework/DAL.php');

/**
 * La classe DocumentDAO gère la persistance des documents et des dossiers.
 * Elle permet d'agréger les éléments de l'arborescence (fichiers et répertoires)
 * pour une famille donnée.
 */
class DocumentDAO {


    /**
     * Récupère l'ensemble des documents d'une famille.
     * Fusionne les résultats des deux types d'éléments dans un seul tableau.
     * @param int $familleId L'ID de la famille.
     * @return array Tableau des documents (fichiers et dossiers).
     */
    public function getDocumentsFamille(int $familleId): array {

        return array_merge(

            $this->getDossiersParFamille($familleId),

            $this->getFichiersParFamille($familleId)

        );

    }

    /**
     * Récupère les dossiers d'une famille.
     * @param int $familleId L'ID de la famille.
     * @return array Tableau des dossiers.
     */
    public function getDossiersParFamille(int $familleId): array {

        $dal = DAL::get();

        $stmt = $dal->prepare("SELECT * FROM dossier WHERE famille_id = :fid");

        $stmt->execute([':fid' => $familleId]);

        return $stmt->fetchAll();

    }

    /**
     * Récupère les fichiers d'une famille.
     * @param int $familleId L'ID de la famille.
     * @return array Tableau des fichiers.
     */
    public function getFichiersParFamille(int $familleId): array {

        $dal = DAL::get();

        $stmt = $dal->prepare("SELECT * FROM fichier WHERE famille_id = :fid");

        $stmt->execute([':fid' => $familleId]);

        return $stmt->fetchAll();

    }

    /**
     * Crée un dossier simple pour une famille donnée.
     * @param string $nom Nom du dossier.
     * @param int $familleId L'ID de la famille.
     * @return bool Succès ou échec de l'opération.
     */
    public function creerDossierSimple(string $nom, int $familleId): bool {
    $dal = DAL::get();
    $sql = "INSERT INTO dossier (famille_id, nom) VALUES (:fid, :nom)";
    return $dal->prepare($sql)->execute([
        ':fid' => $familleId,
        ':nom' => $nom
    ]);
}


    /**
     * Enregistre un fichier dans un dossier spécifique.
     * Si le dossierId est 0, le fichier est enregistré à la racine (dossier_id NULL).
     * @param string $nom Nom du fichier.
     * @param int $dossierId L'ID du dossier (0 pour la racine).
     * @param int $familleId L'ID de la famille.
     * @param int $utilisateurId L'ID de l'utilisateur.
     * @return bool Succès ou échec de l'opération.
     */
    public function saveFichierInDossier(string $nom, int $dossierId, int $familleId, int $utilisateurId): bool {
    $dal = DAL::get();

    try {
        // Si dossierId est 0, on met NULL pour que le fichier apparaisse à la racine
        $realDossierId = ($dossierId === 0) ? null : $dossierId;

        // On insère TOUT dans la table fichier directement
        $sql = "INSERT INTO fichier (famille_id, utilisateur_id, nom, date_creation, dossier_id)
                VALUES (:fam, :uid, :nom, CURRENT_DATE, :did)";
        
        $stmt = $dal->prepare($sql);
        return $stmt->execute([
            ':fam' => $familleId,
            ':uid' => $utilisateurId,
            ':nom' => $nom,
            ':did' => $realDossierId
        ]);

    } catch (PDOException $e) {
        echo "Erreur SQL : " . $e->getMessage();
        return false;
    }
}

} 
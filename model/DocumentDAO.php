 <?php

require_once(__DIR__ . '/../framework/DAL.php');


class DocumentDAO {


    public function getDocumentsFamille(int $familleId): array {

        return array_merge(

            $this->getDossiersParFamille($familleId),

            $this->getFichiersParFamille($familleId)

        );

    }


    public function getDossiersParFamille(int $familleId): array {

        $dal = DAL::get();

        $stmt = $dal->prepare("SELECT * FROM dossier WHERE famille_id = :fid");

        $stmt->execute([':fid' => $familleId]);

        return $stmt->fetchAll();

    }


    public function getFichiersParFamille(int $familleId): array {

        $dal = DAL::get();

        $stmt = $dal->prepare("SELECT * FROM fichier WHERE famille_id = :fid");

        $stmt->execute([':fid' => $familleId]);

        return $stmt->fetchAll();

    }

    public function creerDossierSimple(string $nom, int $familleId): bool {
    $dal = DAL::get();
    $sql = "INSERT INTO dossier (famille_id, nom) VALUES (:fid, :nom)";
    return $dal->prepare($sql)->execute([
        ':fid' => $familleId,
        ':nom' => $nom
    ]);
}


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
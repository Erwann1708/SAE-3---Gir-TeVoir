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

            // Étape 1 : Créer le fichier

            $sqlFichier = "INSERT INTO fichier (famille_id, utilisateur_id, nom, date_creation)

                           VALUES (:fam, :uid, :nom, CURRENT_DATE) RETURNING fichier_id";

           

            $stmt = $dal->prepare($sqlFichier);

            $stmt->execute([

                ':fam' => $familleId,

                ':uid' => $utilisateurId,

                ':nom' => $nom

            ]);

           

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) return false;

            $fichierId = $row['fichier_id'];


            // Étape 2 : Créer le lien dans Dossier_fichier

            $sqlLien = "INSERT INTO Dossier_fichier (dossier_id, fichier_id)

                        VALUES (:did, :fid)";

           

            return $dal->prepare($sqlLien)->execute([

                ':did' => $dossierId,

                ':fid' => $fichierId

            ]);


        } catch (PDOException $e) {

            // TRÈS IMPORTANT : Cela va afficher l'erreur réelle dans ton terminal Docker

            echo "\n--- ERREUR SQL DETECTEE ---\n";

            echo $e->getMessage() . "\n";

            echo "---------------------------\n";

            return false;

        }

    }

} 
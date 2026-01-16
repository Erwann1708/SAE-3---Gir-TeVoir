<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Utilisateur.class.php');


class UtilisateurDAO {

    /**
     * CREATE : Enregistre un nouvel utilisateur en base de données.
     * @param Utilisateur $user L'objet à persister
     * @return bool Succès ou échec de l'opération
     */
    public function save(Utilisateur $user, string $codeVerification): bool {
        $dal = DAL::get();
        // On insère le code et on force est_actif à FALSE
        $sql = "INSERT INTO utilisateur (nom, prenom, email, mdp, code_verification, est_actif) 
                VALUES (:nom, :prenom, :email, :mdp, :code, FALSE)";
        
        try {
            $stmt = $dal->prepare($sql);
            $success = $stmt->execute([
                'nom'    => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'email'  => $user->getEmail(),
                'mdp'    => $user->getMotDePasseHash(),
                'code'   => $codeVerification 
            ]);

            if ($success) {
                $user->setId((int)$dal->lastInsertId());
                return true;
            }
        } catch (PDOException $e) {
            error_log("Erreur Save : " . $e->getMessage());
        }
        return false;
    }

    /**
     * Vérifie le code de vérification et active le compte si correct.
     * @param string $email L'email de l'utilisateur
     */
    public function verifierEtActiver(string $email, string $codeSoumis): bool {
        $dal = DAL::get();
        // Vérifie si le mail et le code correspondent
        $sql = "SELECT utilisateur_id FROM utilisateur WHERE email = :email AND code_verification = :code";
        $stmt = $dal->prepare($sql);
        $stmt->execute(['email' => $email, 'code' => $codeSoumis]);
        
        if ($stmt->fetch()) {
            // Si OK, on active le compte et on vide le code
            $dal->prepare("UPDATE utilisateur SET est_actif = TRUE, code_verification = NULL WHERE email = :email")
                ->execute(['email' => $email]);
            return true;
        }
        return false;
    }

    /**
     * READ : Récupère un utilisateur par son identifiant unique.
     * @param int $id ID technique en base
     * @return Utilisateur|null
     */
    public function getById(int $id): ?Utilisateur {
        $dal = DAL::get();
        $sql = "SELECT * FROM utilisateur WHERE utilisateur_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();

            if ($row) {
                // On crée l'objet sans passer par le constructeur si celui-ci 
                // contient une logique métier complexe (comme forcer une Famille)
                // Sinon, on adapte l'instanciation ici :
                return $this->mapRowToUtilisateur($row);
            }
        } catch (PDOException $e) {
            error_log("Erreur UtilisateurDAO::getById : " . $e->getMessage());
        }
        return null;
    }

    /**
     * READ : Récupère un utilisateur par son email (utile pour la connexion).
     */
    public function getByEmail(string $email): ?Utilisateur {
        $dal = DAL::get();
        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['email' => $email]);
            $row = $stmt->fetch();

            if ($row) {
                return $this->mapRowToUtilisateur($row);
            }
        } catch (PDOException $e) {
            error_log("Erreur UtilisateurDAO::getByEmail : " . $e->getMessage());
        }
        return null;
    }

    /**
     * Transforme une ligne de résultat SQL en objet Utilisateur.
     * Méthode interne pour éviter la duplication de code.
     */
    private function mapRowToUtilisateur(array $row): Utilisateur {
        // Attention : Adaptez selon les paramètres obligatoires de votre constructeur
        // Si le constructeur demande une Famille, il faudra peut-être la récupérer ici ou 
        // rendre le paramètre optionnel dans le Model.
        
        $user = new Utilisateur(
            $row['nom'],
            $row['prenom'],
            $row['email'],
            $row['mdp'], // Ici on passe le hash directement
            // Instance temporaire ou null selon votre logique
        );
        
        $user->setId((int)$row['utilisateur_id']);
        return $user;
    }


    /**
     * UPDATE : Met à jour les informations d'un utilisateur inactif (avant vérification).
     */
    public function updateInactiveUser(Utilisateur $user, string $codeVerification): bool {
        $dal = DAL::get();
        // On remet à jour nom, prenom, mdp et le code
        $sql = "UPDATE utilisateur 
                SET nom = :nom, prenom = :prenom, mdp = :mdp, code_verification = :code 
                WHERE email = :email AND est_actif = FALSE";
        
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'nom'    => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'mdp'    => $user->getMotDePasseHash(),
                'code'   => $codeVerification,
                'email'  => $user->getEmail()
            ]);
        } catch (PDOException $e) {
            error_log("Erreur Update Inactive : " . $e->getMessage());
            return false;
        }
    }
    
    
    public function estActif(string $email): bool {
        $dal = DAL::get();
        $stmt = $dal->prepare("SELECT est_actif FROM utilisateur WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Met à jour le code de vérification pour un utilisateur donné.
     */
    public function modifierCode(string $email, string $nouveauCode): bool {
        $dal = DAL::get();
        $sql = "UPDATE utilisateur SET code_verification = :code WHERE email = :email";
        
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'code' => $nouveauCode, 
                'email' => $email
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * 
     * Supprime un utilisateur et toutes ses données associées de manière sécurisée.
     */
    public function delete(int $id): bool {
        $dal = DAL::get();
        
        try {
            $dal->beginTransaction();
            $stmt1 = $dal->prepare("DELETE FROM membre_famille WHERE utilisateur_id = :id");
            $stmt1->execute(['id' => $id]);
            $stmt2 = $dal->prepare("DELETE FROM depense WHERE utilisateur_id = :id");
            $stmt2->execute(['id' => $id]);
            $stmt3 = $dal->prepare("DELETE FROM cookie WHERE utilisateur_id = :id");
            $stmt3->execute(['id' => $id]);
            $stmt4 = $dal->prepare("DELETE FROM fichier WHERE utilisateur_id = :id");
            $stmt4->execute(['id' => $id]);
            $stmtFinal = $dal->prepare("DELETE FROM utilisateur WHERE utilisateur_id = :id");
            $stmtFinal->execute(['id' => $id]);

            // Si on arrive ici sans erreur, on valide tout
            $dal->commit();
            return true;

        } catch (PDOException $e) {
            // En cas d'erreur, on annule tout pour ne pas casser la base
            $dal->rollBack();
            error_log("Erreur UtilisateurDAO::delete : " . $e->getMessage());
            return false;
        }
    }

    /**
     * UPDATE : Met à jour uniquement le nom et le prénom d'un utilisateur existant.
     */
    public function updateInfo(int $id, string $nouveauNom, string $nouveauPrenom): bool {
        $dal = DAL::get();
        $sql = "UPDATE utilisateur SET nom = :nom, prenom = :prenom WHERE utilisateur_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'nom'    => $nouveauNom,
                'prenom' => $nouveauPrenom,
                'id'     => $id
            ]);
        } catch (PDOException $e) {
            error_log("Erreur Update Info : " . $e->getMessage());
            return false;
        }
    }
}
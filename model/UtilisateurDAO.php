<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Utilisateur.class.php');


class UtilisateurDAO {

    /**
     * CREATE : Enregistre un nouvel utilisateur en base de données.
     * @param Utilisateur $user L'objet à persister
     * @return bool Succès ou échec de l'opération
     */
    public function save(Utilisateur $user): bool {
        $dal = DAL::get();
        $sql = "INSERT INTO utilisateur ( nom, prenom, email, mdp) 
                VALUES ( :nom, :prenom, :email, :mdp)";
        
        try {
            $stmt = $dal->prepare($sql);
            
            // Le mot de passe est déjà hashé par le setter du Model Utilisateur
            $success = $stmt->execute([
                //'utilisateur_id'     => $user->getId(), // Laisser la base gérer l'auto-incrément
                'nom'    => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'email'  => $user->getEmail(),
                'mdp'    => $user->getMotDePasseHash(), // Récupère le hash
                //'dob'    => $user->getDateDeNaissance()->format('Y-m-d')
            ]);

            if ($success) {
                // On injecte l'ID auto-incrémenté dans l'objet Model
                $user->setId((int)$dal->lastInsertId());
                return true;
            }
        } catch (PDOException $e) {
            error_log("Erreur UtilisateurDAO::save : " . $e->getMessage());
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
            (string)$row['utilisateur_id'],
            $row['mdp'], // Ici on passe le hash directement
            new Famille() // Instance temporaire ou null selon votre logique
        );
        $user->setId((int)$row['utilisateur_id']);
        return $user;
    }

    /**
     * DELETE : Supprime un utilisateur.
     */
    public function delete(int $id): bool {
        $dal = DAL::get();
        $sql = "DELETE FROM utilisateur WHERE utilisateur_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            error_log("Erreur UtilisateurDAO::delete : " . $e->getMessage());
            return false;
        }
    }
}
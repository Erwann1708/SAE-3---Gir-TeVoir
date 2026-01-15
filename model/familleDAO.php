<?php
class FamilleDAO {

    private DAL $dal;

    public function __construct()
    {
        $this->dal = DAL::get();
    }


   public function save(Famille $famille): bool {  
        // 1. Correction de la requête : ajout de la colonne code_invitation
        // On utilise RETURNING pour récupérer l'ID immédiatement avec PostgreSQL
        $sql = "INSERT INTO famille (nom, code_invitation) 
                VALUES (:nom, :code) 
                RETURNING famille_id";
        
        try {
            $dal = DAL::get();
            $stmt = $dal->prepare($sql);
            
            // 2. Exécution avec les deux paramètres nécessaires
            $success = $stmt->execute([
                'nom'  => $famille->getNom(),
                'code' => $famille->getCodeInvitation() // Récupère le code généré par l'objet Famille
            ]);

            if ($success) {
                // 3. Récupération de l'ID via le fetch du RETURNING
                $row = $stmt->fetch();
                if ($row) {
                    $newId = (int)$row['famille_id'];
                    $famille->setId($newId);
                    return true;
                }
            }
            return false;

        } catch (PDOException $e) {
            error_log("Erreur FamilleDAO::save : " . $e->getMessage());
            return false;
        }
    }
    
    //DELETE
    public function delete(int $familleId): bool {
        $sql = "DELETE FROM famille WHERE famille_id = :id";
        
        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute(['id' => $familleId]);
        } catch (PDOException $e) {
            error_log("Erreur lors de la suppression de la famille : " . $e->getMessage());
            return false;
        }
    }

    //UPDATE SET
    public function update(Famille $famille): bool {
        $sql = "UPDATE famille
                SET nom = :nom 
                WHERE famille_id = :id";
        
        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'nom' => $famille->getNom(),
                'id' => $famille->getId()
            ]);
        
        } catch (PDOException $e) {
            error_log("Erreur de mise à jour de la famille : " . $e->getMessage());
            return false;
        }
    }
    
    public function addMember(Utilisateur $user, Role $role, Famille $famille){
       $sql = "INSERT INTO membre_famille (utilisateur_id, famille_id, role) 
            VALUES (:utilisateur_id, :famille_id, :role)";

        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'utilisateur_id' => $user->getId(),
                'famille_id' => $famille->getId(),
                'role' => $role->name
            ]);
        
        } catch (PDOException $e) {
            error_log("Erreur d'ajout de membre de la famille : " . $e->getMessage());
            return false;
        }
    }



    public function deleteMember(Utilisateur $user, Role $role, Famille $famille){
        $sql = "DELETE FROM MEMBRE_FAMILLE
                WHERE utilisateur_id = :utilisateur_id
                AND famille_id = :famille_id";
    
        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'utilisateur_id' => $user->getId(),
                'famille_id' => $famille->getId()
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur de suppression d'un membre de la famille : " . $e->getMessage());
            return false;
        }
    }

    public function findFamilleById(int $id):Famille{
        $sql = "SELECT * FROM Famille where famille_id = :id";
    

        $sql = "SELECT f.famille_id, f.nom AS famille_nom, u.utilisateur_id, u.nom AS user_nom, u.prenom, u.email, u.mdp
        FROM famille f JOIN membre_famille mf 
                           ON mf.famille_id = f.famille_id
                           AND mf.role = 'ADMIN'
                       JOIN utilisateur u
                           ON u.utilisateur_id = mf.utilisateur_id
        WHERE f.famille_id = :id
        ";

        /*try {
            $stmt = $this->dal->prepare($sql);
            $familleTrouve = $stmt->execute([
                'id' => $id
            ]);
            return new Famille($familleTrouve);
            
        } catch (PDOException $e) {
            error_log("Erreur pas de famille correspondant à l'id : " . $e->getMessage());
            return null;
        }
*/
        try {
        $stmt = $this->dal->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // Création de l'utilisateur admin
        $admin = new Utilisateur(
            $row['user_nom'],
            $row['prenom'],
            $row['email'],
            $row['mdp']
        );

        // important : forcer l'id
        $ref = new ReflectionClass($admin);
        $prop = $ref->getProperty('id');
        $prop->setValue($admin, (int)$row['utilisateur_id']);

        // Création de la famille
        $famille = new Famille($admin, $row['famille_nom']);
        $famille->setId((int)$row['famille_id']);

        return $famille;

    } catch (PDOException $e) {
        error_log("Erreur findFamilleById : " . $e->getMessage());
        return null;
    }
    }



    /**
     * Récupère la famille d'un utilisateur donné
     * @param int $userId
     * @return Famille|null
     */
    public function getByUserId(int $userId): ?Famille {
        // SQL basé sur votre schéma : table 'membre_famille'
        $sql = "SELECT famille_id FROM membre_famille WHERE utilisateur_id = :uid LIMIT 1";
        
        try {
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch();
            
            if ($row) {
                // Si on trouve un lien, on charge la famille complète
                return $this->findFamilleById((int)$row['famille_id']);
            }
        } catch (PDOException $e) {
            error_log("Erreur FamilleDAO::getByUserId : " . $e->getMessage());
        }
        return null;
    }
}


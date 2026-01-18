<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/famille.class.php');
require_once(__DIR__ . '/Utilisateur.class.php');
require_once(__DIR__ . '/Role.enum.php');

class FamilleDAO {

    private DAL $dal;

    public function __construct()
    {
        $this->dal = DAL::get();
    }

   public function save(Famille $famille): bool {  
        $sql = "INSERT INTO famille (nom, code_invitation) 
                VALUES (:nom, :code) 
                RETURNING famille_id";
        
        try {
            $stmt = $this->dal->prepare($sql);
            $success = $stmt->execute([
                'nom'  => $famille->getNom(),
                'code' => $famille->getCodeInvitation() 
            ]);

            if ($success) {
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
    
    public function delete(int $familleId): bool {
        try {
            $this->dal->beginTransaction();

            // 1. Supprimer les membres
            $sqlMembres = "DELETE FROM membre_famille WHERE famille_id = :id";
            $this->dal->prepare($sqlMembres)->execute(['id' => $familleId]);

            // 2. Supprimer les invitations
            $sqlInvit = "DELETE FROM invitation WHERE famille_id = :id";
            $this->dal->prepare($sqlInvit)->execute(['id' => $familleId]);

            // 3. Gérer le Budget (plus complexe car il a des dépenses, projets, aides...)
            // On récupère d'abord l'ID du budget
            $stmtB = $this->dal->prepare("SELECT budget_id FROM budget WHERE famille_id = :id");
            $stmtB->execute(['id' => $familleId]);
            $budget = $stmtB->fetch();

            if ($budget) {
                $bid = $budget['budget_id'];
                // Supprimer dépendances du budget (Dépenses, Projets, Aides...)
                $this->dal->prepare("DELETE FROM depense WHERE budget_id = :bid")->execute(['bid' => $bid]);
                $this->dal->prepare("DELETE FROM projet WHERE budget_id = :bid")->execute(['bid' => $bid]);
                
                // Pour les aides, c'est encore plus profond (fichiers, alertes...), 
                // le CASCADE SQL est vraiment recommandé ici !
                $this->dal->prepare("DELETE FROM aide WHERE budget_id = :bid")->execute(['bid' => $bid]);
                
                // Enfin le budget
                $this->dal->prepare("DELETE FROM budget WHERE budget_id = :bid")->execute(['bid' => $bid]);
            }

            // 4. Enfin, supprimer la famille
            $sql = "DELETE FROM famille WHERE famille_id = :id";
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['id' => $familleId]);

            $this->dal->commit();
            return true;

        } catch (PDOException $e) {
            $this->dal->rollBack();
            error_log("Erreur suppression famille: " . $e->getMessage());
            return false;
        }
    }

    public function update(Famille $famille): bool {
        $sql = "UPDATE famille SET nom = :nom WHERE famille_id = :id";
        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'nom' => $famille->getNom(),
                'id' => $famille->getId()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function addMember(Utilisateur $user, $role, Famille $famille){
        // Accepte soit un string, soit un Enum Role
        // Si Role est un enum PHP 8.1+
        $roleStr = ($role instanceof Role) ? $role->name : $role;

       $sql = "INSERT INTO membre_famille (utilisateur_id, famille_id, role) 
            VALUES (:utilisateur_id, :famille_id, :role)";

        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'utilisateur_id' => $user->getId(),
                'famille_id' => $famille->getId(),
                'role' => $roleStr
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteMember(Utilisateur $user, Famille $famille){
        $sql = "DELETE FROM membre_famille
                WHERE utilisateur_id = :utilisateur_id
                AND famille_id = :famille_id";
        try {
            $stmt = $this->dal->prepare($sql);
            return $stmt->execute([
                'utilisateur_id' => $user->getId(),
                'famille_id' => $famille->getId()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function findFamilleById(int $id): ?Famille {
        $sql = "SELECT f.famille_id, f.nom AS famille_nom, u.utilisateur_id, u.nom AS user_nom, u.prenom, u.email, u.mdp
        FROM famille f JOIN membre_famille mf ON mf.famille_id = f.famille_id AND mf.role = 'ADMIN'
        JOIN utilisateur u ON u.utilisateur_id = mf.utilisateur_id
        WHERE f.famille_id = :id LIMIT 1";

        try {
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) return null;

            $admin = new Utilisateur($row['user_nom'], $row['prenom'], $row['email'], $row['mdp']);
            // Astuce pour définir l'ID privé si nécessaire, ou utiliser un setter
            if(method_exists($admin, 'setId')) {
                 $admin->setId((int)$row['utilisateur_id']);
            }

            $famille = new Famille($admin, $row['famille_nom']);
            $famille->setId((int)$row['famille_id']);

            return $famille;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getByUserId(int $userId): ?Famille {
        $sql = "SELECT famille_id FROM membre_famille WHERE utilisateur_id = :uid LIMIT 1";
        try {
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch();
            if ($row) return $this->findFamilleById((int)$row['famille_id']);
        } catch (PDOException $e) {}
        return null;
    }

    // --- NOUVELLE MÉTHODE AJOUTÉE ---
    public function getMembres(int $familleId): array {
        $sql = "SELECT u.nom, u.prenom, mf.role, u.email 
                FROM membre_famille mf
                JOIN utilisateur u ON mf.utilisateur_id = u.utilisateur_id
                WHERE mf.famille_id = :id
                ORDER BY mf.role ASC";
        try {
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['id' => $familleId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }


    
    /**
     * Récupère toutes les familles associées à un utilisateur donné.
     * @param int $userId L'ID de l'utilisateur.
     * @return array Un tableau associatif contenant les familles et les rôles de l'utilisateur.
     */
    public function getToutesLesFamilles(int $userId): array {
        $sql = "SELECT f.famille_id, f.nom, mf.role 
                FROM famille f
                JOIN membre_famille mf ON f.famille_id = mf.famille_id
                WHERE mf.utilisateur_id = :uid
                ORDER BY f.nom ASC";
        
        try {
            $stmt = $this->dal->prepare($sql);
            $stmt->execute(['uid' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getToutesLesFamilles : " . $e->getMessage());
            return [];
        }
    }
}
?>
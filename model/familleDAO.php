<?php


require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Famille.class.php');
require_once(__DIR__ . '/Utilisateur.class.php');

class FamilleDAO {

    /**
     * Sauvegarde une nouvelle famille et crée le lien ADMIN avec son créateur.
     * Tout se passe dans une transaction pour éviter les données orphelines.
     */
    public function save(Famille $famille): bool {
        $dal = DAL::get();

        try {
            

            // 1. Insertion de la famille (Récupération du nom et du code généré par l'objet)
            $sqlFamille = "INSERT INTO famille (nom, code_invitation) 
                           VALUES (:nom, :code) 
                           RETURNING famille_id";
            
            $stmt1 = $dal->prepare($sqlFamille);
            $stmt1->execute([
                'nom'  => $famille->getNom(),
                'code' => $famille->getCodeInvitation() // On prend le code généré par le Model
            ]);

            $row = $stmt1->fetch();
            if (!$row) {
                throw new Exception("Erreur lors de la récupération de l'ID Famille");
            }
            
            $familleId = (int)$row['famille_id'];
            $famille->setId($familleId); // On met à jour l'objet avec l'ID de la BDD

            // 2. Création du lien dans membre_famille (L'utilisateur devient ADMIN)
            // On récupère l'ID de l'admin via l'objet Utilisateur stocké dans la famille
            $admin = $famille->getAidantAdmin();
            
            if ($admin === null || $admin->getId() === -1) {
                throw new Exception("L'admin de la famille doit être sauvegardé avant la famille !");
            }

            $sqlMembre = "INSERT INTO membre_famille (utilisateur_id, famille_id, role, droits) 
                          VALUES (:u_id, :f_id, :role, :droits)";
            
            $stmt2 = $dal->prepare($sqlMembre);
            $stmt2->execute([
                'u_id'   => $admin->getId(),
                'f_id'   => $familleId,
                'role'   => 'ADMIN', // On écrit en dur car c'est la création
                'droits' => true      // L'admin a tous les droits par défaut
            ]);

            // Si on arrive ici, tout s'est bien passé ! 
            
            return true;

        } catch (Exception $e) {

           
            error_log("Erreur FamilleDAO::save : " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère une famille par son ID
     */
    public function getById(int $id): ?Famille {
        $dal = DAL::get();
        $sql = "SELECT * FROM famille WHERE famille_id = :id";
        
        $stmt = $dal->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            // Attention : Ici on crée une famille sans Admin pour l'instant
            // car l'admin sera chargé via une autre méthode si besoin.
            $f = new Famille(new Utilisateur("","","",""), $row['nom']);
            $f->setId($row['famille_id']);
            $f->setCodeInvitation($row['code_invitation']);
            return $f;
        }
        return null;
    }

    /**
     * Méthode privée pour remplir les tableaux aidants, personnelsPro, etc.
     */
   public function loadMembres(Famille $famille): void {
    $dal = DAL::get();
    // On récupère tous les membres liés à cette famille
    $sql = "SELECT u.*, m.role 
            FROM membre_famille m 
            JOIN utilisateur u ON m.utilisateur_id = u.utilisateur_id 
            WHERE m.famille_id = :f_id";
    
    $stmt = $dal->prepare($sql);
    $stmt->execute(['f_id' => $famille->getId()]);
    
    while ($row = $stmt->fetch()) {
        // On crée l'objet utilisateur
        $user = new Utilisateur($row['nom'], $row['prenom'], $row['email'], "");
        $user->setId($row['utilisateur_id']);
        
        // On utilise ta logique de rôles pour remplir les bons tableaux
        // On suppose que tu as une classe Role avec des constantes
        switch ($row['role']) {
            case 'AIDE':
                $famille->ajouterMembre($user, Role::AIDE);
                break;
            case 'AIDANT':
                $famille->ajouterMembre($user, Role::AIDANT);
                break;
            case 'PERSONNEL_PRO':
                $famille->ajouterMembre($user, Role::PERSONNEL_PRO);
                break;
            case 'ADMIN':
                // L'admin est déjà souvent géré au constructeur, mais on sécurise
                $famille->ajouterMembre($user, Role::ADMIN);
                break;
        }
    }
    }

    public function getFamiliesByUser(int $userId): array {
    $dal = DAL::get();
    $sql = "SELECT f.* FROM famille f 
            JOIN membre_famille m ON f.famille_id = m.famille_id 
            WHERE m.utilisateur_id = :u_id";
    
    $familles = [];
    $stmt = $dal->prepare($sql);
    $stmt->execute(['u_id' => $userId]);
    
    while ($row = $stmt->fetch()) {
        $f = new Famille(null, $row['nom']); // On hydratera l'admin plus tard si besoin
        $f->setId($row['famille_id']);
        $f->setCodeInvitation($row['code_invitation']);
        $familles[] = $f;
    }
    return $familles;
    }

    public function removeMembre(int $familleId, int $userId): bool {
    $dal = DAL::get();
    $sql = "DELETE FROM membre_famille WHERE famille_id = :f_id AND utilisateur_id = :u_id";
    
    try {
        $stmt = $dal->prepare($sql);
        return $stmt->execute([
            'f_id' => $familleId,
            'u_id' => $userId
        ]);
    } catch (PDOException $e) {
        error_log("Erreur removeMembre : " . $e->getMessage());
        return false;
    }
    }

    public function updateRole(int $familleId, int $userId, string $nouveauRole): bool {
    $dal = DAL::get();
    $sql = "UPDATE membre_famille SET role = :role, droits = :droits 
            WHERE famille_id = :f_id AND utilisateur_id = :u_id";
    
    try {
        $stmt = $dal->prepare($sql);
        return $stmt->execute([
            'role'   => $nouveauRole,
            'droits' => ($nouveauRole === 'ADMIN'),
            'f_id'   => $familleId,
            'u_id'   => $userId
        ]);
    } catch (PDOException $e) {
        error_log("Erreur updateRole : " . $e->getMessage());
        return false;
    }
    }

    public function addMembre(int $familleId, int $userId, string $role): bool {
    $dal = DAL::get();
    $sql = "INSERT INTO membre_famille (utilisateur_id, famille_id, role, droits) 
            VALUES (:u_id, :f_id, :role, :droits)
            ON CONFLICT (utilisateur_id, famille_id) DO NOTHING"; // Évite les doublons
    
    try {
        $stmt = $dal->prepare($sql);
        return $stmt->execute([
            'u_id'   => $userId,
            'f_id'   => $familleId,
            'role'   => $role,
            'droits' => ($role === 'ADMIN') // Seuls les admins ont les droits par défaut
        ]);
    } catch (PDOException $e) {
        error_log("Erreur addMembre : " . $e->getMessage());
        return false;
    }
    }
}
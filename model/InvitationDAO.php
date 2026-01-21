<?php
// Definition de la classe InvitationDAO pour gérer les invitations dans la base de données
require_once(__DIR__ . '/../framework/DAL.php');

class InvitationDAO {

    /**
     * Crée une nouvelle invitation dans la base de données.
     * @param string $email L'email de l'invité.
     * @param int $familleId L'ID de la famille.
     * @param string $role Le rôle prévu pour l'invité.
     * @param string $code Le code d'invitation unique.
     * @return bool Succès ou échec de l'opération.
     */
    public function create(string $email, int $familleId, string $role, string $code): bool {
        $dal = DAL::get();
        $sql = "INSERT INTO invitation (email, famille_id, role_prevu, code) VALUES (:email, :fid, :role, :code)";
        try {
            return $dal->prepare($sql)->execute([
                'email' => $email,
                'fid' => $familleId,
                'role' => $role,
                'code' => $code
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Récupère une invitation par son code.
     * @param string $code Le code d'invitation.
     * @return array|null Les données de l'invitation ou null si non trouvée
     */
    public function getByCode(string $code): ?array {
        $dal = DAL::get();
        $sql = "SELECT * FROM invitation WHERE code = :code";
        $stmt = $dal->prepare($sql);
        $stmt->execute(['code' => $code]);
        $row = $stmt->fetch();
        return $row ?: null; // Retourne null si pas trouvé
    }

    /**
     * Supprime une invitation par son ID.
     * @param int $id L'ID de l'invitation à supprimer.
     * @return bool Succès ou échec de la suppression
     */
    public function delete(int $id): bool {
        $dal = DAL::get();
        return $dal->prepare("DELETE FROM invitation WHERE invitation_id = :id")->execute(['id' => $id]);
    }


    /**
     * Supprime une invitation par email et famille.
     * @param string $email L'email de l'invité.
     * @param int $familleId L'ID de la famille.
     * @return bool Succès ou échec de la suppression
     */
    public function deleteByEmailAndFamille(string $email, int $familleId): bool {
        $dal = DAL::get();
        // On supprime l'invitation si elle correspond à cet email ET cette famille
        $sql = "DELETE FROM invitation WHERE email = :email AND famille_id = :fid";
        try {
            $dal->prepare($sql)->execute([
                'email' => $email,
                'fid' => $familleId
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
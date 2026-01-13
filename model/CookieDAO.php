<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Utilisateur.class.php');
require_once(__DIR__ . '/Cookie.class.php');

class CookieDAO {

    /**
     * CREATE : Enregistre un nouveau cookie en base de données.
     * @param Cookie $cookie L'objet à persister
     * @return bool Succès ou échec de l'opération
     */
    public function save(Cookie $cookie): bool {
        $dal = DAL::get();
        $sql = "INSERT INTO cookie ( utilisateur_id, read_cgu, necessary, functional, performance, ads)
                VALUES (:utilisateur_id, :read_cgu, :necessary, :functional, :performance, :ads)";
        
        try {
            $stmt = $dal->prepare($sql);
            
            return $stmt->execute([
                'utilisateur_id' => $cookie->getUtilisateurId(),
                'read_cgu' => $cookie->getReadCGU(),
                'necessary' => $cookie->getNecessary(),
                'functional'  => $cookie->getFunctional(),
                'performance'  => $cookie->getPerformance(),
                'ads'  => $cookie->getAds()
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur UtilisateurDAO::save : " . $e->getMessage());
            return false;
        }
    }

    

    /**
     * READ : Récupère un cookie par l'identifiant d'une utilisateur.
     * @param int $id ID technique en base
     * @return Cookie|null
     */
    public function getById(int $id): ?Cookie {
        $dal = DAL::get();
        $sql = "SELECT * FROM cookie WHERE utilisateur_id = :id";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $c = new Cookie(
                    (bool)$row['read_cgu'],
                    (bool)$row['necessary'],
                    (bool)$row['functional'],
                    (bool)$row['performance'],
                    (bool)$row['ads']
                );
                $c->setUtilisateurId((int)$row['utilisateur_id']);
                return $c;

            }
        } catch (PDOException $e) {
            error_log("Erreur CookieDAO::getById : " . $e->getMessage());
        }
        return null;
    }

    /**
     * DELETE : Supprime le choix de cookie d'un utilisateur.
     */
    public function delete(int $id): bool {
        $dal = DAL::get();
        $sql = "DELETE FROM cookie WHERE utilisateur_id = :id";
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            error_log("Erreur CookieDAO::delete : " . $e->getMessage());
            return false;
        }
    }

    public function update(Cookie $cookie): bool {
        $dal = DAL::get();
        $sql = "UPDATE cookie 
                SET utilisateur_id=:utilisateur_id, read_cgu=:read_cgu, necessary=:necessary,
                    functional=:functional, performance=:performance, ads=:ads
                WHERE utilisateur_id=-1"; // mise à jour du cookie temporaire
        try {
            $stmt = $dal->prepare($sql);
            return $stmt->execute([
                'utilisateur_id' => $cookie->getUtilisateurId(),
                'read_cgu'       => $cookie->getReadCGU(),
                'necessary'      => $cookie->getNecessary(),
                'functional'     => $cookie->getFunctional(),
                'performance'    => $cookie->getPerformance(),
                'ads'            => $cookie->getAds()
            ]);
        } catch (PDOException $e) {
            error_log("Erreur CookieDAO::update : " . $e->getMessage());
            return false;
        }
    }
}
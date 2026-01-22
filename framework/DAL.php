<?php

// Classe DAL pour la gestion de la connexion à la base de données PostgreSQL
class DAL {

    // Attributs
    private static $instance = null;
    private PDO $db;

    // Constructeur privé pour le pattern singleton
    //Configuration de la connexion à la base de données PostgreSQL
    private function __construct() {
        $host = getenv('DB_HOST');
        $port = getenv('DB_PORT');
        $dbName = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $password = getenv('DB_PASS');

        $dsn = "pgsql:host=$host;port=$port;dbname=$dbName";

        try {
            $this->db = new PDO($dsn, $user, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erreur DAL : " . $e->getMessage());
        }
    }

    /**
     * Retourne l'instance unique de la classe DAL.
     * @return DAL L'instance de DAL.
     */
    public static function get(): DAL {
        if (is_null(self::$instance)) {
            self::$instance = new DAL();
        }
        return self::$instance;
    }

    /**
     * Prépare une requête SQL.
     * @param string $query La requête SQL à préparer.
     * @return PDOStatement L'objet de la requête préparée.
     * @throws PDOException En cas d'erreur de préparation.
     */
    public function prepare(string $query): PDOStatement {
        return $this->db->prepare($query);
    }

    /**
     * Retourne l'ID de la dernière insertion.
     * @param string|null $name Le nom de la séquence (optionnel).
     * @return string L'ID de la dernière insertion.
     * @throws PDOException En cas d'erreur.
     */
    public function lastInsertId(?string $name = null): string {
        return $this->db->lastInsertId($name);
    }

    // Fonctions pour la gestion des transactions SQL : 

   
    /**
     * Démarre une transaction en base de données.
     * @return bool Succès ou échec de l'opération.
     */
    public function beginTransaction(): bool {
        return $this->db->beginTransaction();
    }

    /**
     * Valide les changements effectués depuis le début de la transaction.
     * @return bool Succès ou échec de l'opération.
     */
    public function commit(): bool {
        return $this->db->commit();
    }

    /**
     * Annule les changements effectués depuis le début de la transaction.
     * @return bool Succès ou échec de l'opération.
     */
    public function rollBack(): bool {
        return $this->db->rollBack();
    }

    /**
     * Vérifie si une transaction est en cours.
     * @return bool Vrai si une transaction est en cours, faux sinon.
     */
    public function inTransaction(): bool {
        return $this->db->inTransaction();
    }
}
?>
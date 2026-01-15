<?php
class DAL {
    private static $instance = null;
    private PDO $db;

    private function __construct() {
        $host = 'db';
        $port = '5432';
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

    public static function get(): DAL {
        if (is_null(self::$instance)) {
            self::$instance = new DAL();
        }
        return self::$instance;
    }

    public function prepare(string $query): PDOStatement {
        return $this->db->prepare($query);
    }

    public function lastInsertId(?string $name = null): string {
        return $this->db->lastInsertId($name);
    }

    // ============================================================
    // FONCTIONS AJOUTÉES POUR LA GESTION DES TRANSACTIONS
    // ============================================================

    /**
     * Démarre une transaction SQL.
     */
    public function beginTransaction(): bool {
        return $this->db->beginTransaction();
    }

    /**
     * Valide les changements en base de données.
     */
    public function commit(): bool {
        return $this->db->commit();
    }

    /**
     * Annule les changements effectués depuis le début de la transaction.
     */
    public function rollBack(): bool {
        return $this->db->rollBack();
    }

    /**
     * Vérifie si une transaction est actuellement en cours.
     */
    public function inTransaction(): bool {
        return $this->db->inTransaction();
    }
}
?>
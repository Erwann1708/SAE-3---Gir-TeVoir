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

    public function lastInsertId(): string {
        return $this->db->lastInsertId();
    }
}
?>
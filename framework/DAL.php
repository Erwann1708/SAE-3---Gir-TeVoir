<?php

/**
 * Data Access Layer (DAL)
 * Gère la connexion PostgreSQL et la préparation des requêtes.
 */
class DAL
{
    // Instance unique du DAL (Singleton)
    private static $instance = null;

    // Objet PDO qui contient la connexion réelle à PostgreSQL
    private PDO $db;
    
    // Pour le debug : garde trace de la dernière requête
    private string $lastQuery = "";

    /**
     * Constructeur privé (on ne peut pas faire "new DAL()" à l'extérieur)
     */
    private function __construct()
    {
        // --- CONFIGURATION POSTGRESQL ---
        $host = '152.77.90.125';
        $port = '5432';
        $dbName = 'girtevoir_db'; // Nom de la base
        $user = 'kochoedj';           //login pgAdmin
        $password = 'team10Girtevoir'; 

        // Data Source Name pour PostgreSQL
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbName";

        try {
            $this->db = new PDO($dsn, $user, $password);
            
            //force PDO à lever des exceptions en cas d'erreur SQL
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            //définit le mode de récupération par défaut : tableau associatif
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Erreur de connexion DAL : " . $e->getMessage());
        }
    }

    /**
     * Méthode statique pour récupérer l'unique instance de la connexion
     */
    public static function get(): DAL
    {
        if (is_null(self::$instance)) {
            self::$instance = new DAL();
        }
        return self::$instance;
    }

    /**
     * Prépare une requête SQL et retourne un objet PDOStatement
     * @param string $query La requête SQL (ex: "SELECT * FROM fichiers WHERE id = ?")
     */
    public function prepare(string $query): PDOStatement
    {
        $this->lastQuery = $query;
        try {
            return $this->db->prepare($query);
        } catch (PDOException $e) {
            die('Erreur DAL (prepare) sur : ' . $query . ' - ' . $e->getMessage());
        }
    }

    /**
     * Récupère l'ID généré lors de la dernière insertion 
     */
    public function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }

    /**
     * Affiche la dernière requête exécutée (pour le debug
     */
    public function debug()
    {
        echo "Dernière requête : " . $this->lastQuery;
    }
}
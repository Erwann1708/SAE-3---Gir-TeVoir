<?php
// model/Application.class.php

// On inclut les dépendances nécessaires
require_once __DIR__ . '/UtilisateurDAO.php';
require_once __DIR__ . '/Utilisateur.class.php';

//****PATTERN SINGLETON****/
class Application
{
    // Instance unique
    private static ?Application $instance = null;

    // Constructeur privé
    private function __construct() { }

    // Méthode statique pour récupérer l'instance unique
    public static function getInstance(): Application
    {
        if (self::$instance === null) {
            self::$instance = new Application();
        }
        return self::$instance;
    }

    // --- 1. GESTION DE L'AUTHENTIFICATION ---

    /**
     * Tente d'authentifier un utilisateur avec email et mot de passe.
     * Retourne l'objet Utilisateur si succès, sinon null.
     */
    public function authentifier(string $email, string $mdp): ?Utilisateur
    {
        $userDao = new UtilisateurDAO();
        $user = $userDao->getByEmail($email);

        // Si l'utilisateur existe et que le mot de passe est bon
        if ($user !== null && $user->verifierMotDePasse($mdp)) {
            return $user;
        }
        
        return null;
    }

    /**
     * Déconnecte l'utilisateur proprement :
     * - Vide et détruit la session
     * - Supprime le cookie "user_email" s'il existe
     */
    public function deconnecter(): void
    {
        // 1. Session PHP
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();     // Vide les variables $_SESSION
            session_destroy();   // Détruit la session sur le serveur
        }

        // 2. Cookie "Se rappeler de moi"
        // On le supprime en mettant sa date d'expiration dans le passé
        if (isset($_COOKIE['user_email'])) {
            setcookie("user_email", "", time() - 3600, "/");
            unset($_COOKIE['user_email']); // On le retire du tableau PHP courant
        }
    }

    // --- 2. GESTION DES FAMILLES ---

    public function choisirFamille(Utilisateur $utilisateur, ?int $familleIdChoisie = null)
    {
        $familles = $utilisateur->getFamilles();

        if (count($familles) === 0) {
            throw new RuntimeException("L'utilisateur n'appartient à aucune famille");
        }

        if ($familleIdChoisie === null) {
            // S'il n'a qu'une seule famille, on la prend par défaut
            if (count($familles) === 1) {
                return $familles[0];
            }
            throw new RuntimeException("Plusieurs familles, ID obligatoire");
        }

        // Sinon on cherche celle qui correspond à l'ID
        foreach ($familles as $famille) {
                if ($famille->getId() === $familleIdChoisie) {
                    return $famille;
                }
        }
        throw new InvalidArgumentException("Famille introuvable");
    }

    // --- 3. AUTRES MÉTHODES ---

    // Empêche de cloner l'instance Application
    private function __clone() {}

    // Empêche d'obtenir une autre instance en deserialisant
    public function __wakeup() {}

    public function creerCompte(string $nom, string $email, string $mdp, DateTime $dateDeNaissance)
    {
        // Logique de création de compte à implémenter plus tard si besoin
        throw new LogicException('Méthode creerCompte() non implémentée.');
    }
}
?>
<?php

//****PATTERN SINGLETON****/
class Application
{
    // Instance unique
    private static ?Application $instance = null;
    //Possède la liste des utilisateurs de l'application
    private array $utilisateurs = [];

    private function __construct()
    {
        // initialisation (DB, session, etc.)
    }

    // 1 ere fois on créé l'App
    // Les suivantes on renvoie l'instance
    public static function getInstance(): Application
    {
        if (self::$instance === null) {
            self::$instance = new Application();
        }
        return self::$instance;
    }
    public function choisirFamille( Utilisateur $utilisateur, ?int $familleIdChoisie = null )
    {
        $familles = $utilisateur->getFamilles();

        if (count($familles) === 1) {
            return reset($familles);
        }
        if ($familleIdChoisie === null) {
            throw new RuntimeException('Erreur : Il y plusieurs familles, il faut en choisir une.');
        }

        if (!isset($familles[$familleIdChoisie])) {
            throw new InvalidArgumentException('Famille invalide.');
        }

        return $familles[$familleIdChoisie];
    }


    // Empêche de cloner l'instance Application
    private function __clone() {}

    // Empêche d'obtenir une autre instance en deserialisant
    private function __wakeup() {}


    //Lancer la SESSION dans index et eteindre avec ça :
    public function detruireSession(): void
    {
        session_destroy();
    }

    public function creerCompte(string $nom, string $email, string $mdp, DateTime $dateDeNaissance)
    {
        // logique de création de compte
        throw new LogicException('Méthode creerCompte() non implémentée.');    }

    public function authentifier(string $email, string $mdp): ?Utilisateur
    {
        // logique d’authentification
        throw new LogicException('Méthode authentifier() non implémentée.');
    }
}

<?php
require_once(__DIR__ . '/Role.enum.php');

/**
 * La classe Utilisateur représente la notion d'utilisateur de l'application. Autrement dit,
 * un utilisateur contient ces identifiant de connexion et les familles auquels il appartient.
 */
class Utilisateur{
    private string $nom;
    private string $prenom;
    private string $email;
    private int $id;
    private string $motDePasse;
    private array $familles;
    private bool $vivant;

    public function __construct(string $nom, string $prenom, string $email, string $motDePasse)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->id = -1;
        // IMPORTANT : On stocke la valeur telle quelle. 
        // Si elle vient du DAO, c'est un hash. 
        // Si elle vient du formulaire d'inscription, le contrôleur doit la hasher avant ou utiliser un setter.
        $this->motDePasse = $motDePasse;
         $this->familles = [];
         $this->vivant = true;
    }

    /* GETTERS / SETTERS */
    public function getNom()
    {
        return $this->nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function getEmail()
    {
        return $this->email;
    }
    
    public function getId()
    {
        return $this->id;
    }
    
    public function getFamilles()
    {
        return $this->familles;
    }

    public function setNom(string $nom)
    {
        $this->nom = $nom;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setPrenom(string $prenom)
    {
        $this->prenom = $prenom;
    }

    /*
    * Cette fonction enlève le hash du mot de passe et vérifie qu'il correspond au mot de
    * passe entrée par l'utilisateur
    */
    // Cette méthode reste correcte : $mdp est le clair (du POST), $this->motDePasse est le hash.
    public function verifierMotDePasse(string $mdp): bool
    {
        return password_verify($mdp, $this->motDePasse);
    }

    // Utilisé UNIQUEMENT pour modifier un mot de passe ou lors de l'inscription
    public function hacherEtFixerMotDePasse(string $mdpClair): void
    {
        $this->motDePasse = password_hash($mdpClair, PASSWORD_DEFAULT);
    }
    
    public function getMotDePasse(): string {
        return $this->motDePasse;
    }

    public function mourir(){
        $this->vivant = false;
    }

    public function vivre(){
        $this->vivant = true;
    }

    /**
     * Permet d'ajouter une nouvelle famille auquel l'utilisateur est membre dans
     * sa liste de famille.
     */
    public function ajouterFamille(Famille $famille, Role $role)
    {
        $this->familles[] = $famille;
    }

    /**
     * Permet de supprimer de la liste de famille, la famille en entrée en paramètre. 
     */
    public function supprimerFamille(Famille $famille)
    {
        foreach ($this->familles as $index => $uneFamille) {
            if($uneFamille === $famille){
                unset($this->familles[$index]); // supprime l'aide financière
                $this->familles = array_values($this->familles); //re indexer le tableau
                return;
            }
        }
    }

    /*
    * Vérifie si l'utilisateur est vivant
    * ( utilisé uniquement si l'utilisateur est admin dans une famille)
    */
    public function estVivant()
    {
        return $this->vivant;
    }
 
    public function getMotDePasseHash(): string
    {
        return $this->motDePasse;
    }

}
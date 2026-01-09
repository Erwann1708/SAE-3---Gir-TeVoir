<?php
class Utilisateur{
    private string $nom;
    private string $prenom;
    private string $email;
    private string $id;
    private string $motDePasse;
    private array $familles;


    private bool $vivant;

    public function __construct(string $nom, string $prenom, string $email, string $motDePasse)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->id = "-1";
        // IMPORTANT : On stocke la valeur telle quelle. 
        // Si elle vient du DAO, c'est un hash. 
        // Si elle vient du formulaire d'inscription, le contrôleur doit la hasher avant ou utiliser un setter.
        $this->motDePasse = $motDePasse;
         $this->familles = [];
         $this->vivant = true;
    }
   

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

    public function ajouterFamille(Famille $famille, Role $role)
    {
        $this->familles[] = $famille;
    }

    public function supprimerFamille(Famille $famille)
    {
        foreach ($this->familles as $index => $uneFamille) {
            if($uneFamille === $famille){
                unset($this->familles[$index]); // suppr l'aide financière
                $this->familles = array_values($this->familles); //re indexer le tableau
                return;
            }
        }
    }

    public function estVivant()
    {
        return $this->vivant;
    }
 
    public function getMotDePasseHash(): string
{
    return $this->motDePasse;
}

}
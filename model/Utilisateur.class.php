<?php
class Utilisateur{
    private string $nom;
    private string $prenom;
    private string $email;
    private string $id;
    private string $motDePasse;
    private DateTime $dateDeNaissance;
    private array $familles = [];


    private bool $vivant;

    public function __construct(string $nom, string $prenom, string $email, string $id, string $motDePasse, Famille $famille)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->id = $id;
        $this->motDePasse = $this->setMotDePasse($motDePasse);
        $this->familles[] = $famille;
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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom)
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom)
    {
        $this->prenom = $prenom;
    }

    public function setMotDePasse(string $mdp, PASSWORD_DEFAULT)
    {
        $this->motDePasse = password_hash($mdp, PASSWORD_DEFAULT);
    }

    public function verifierMotDePasse(string $mdp): bool
    {
        return password_verify($mdp, $this->motDePasse);
    }

    public function mourir(){
        $this->vivant = false;
    }

    public function vivre(){
        $this->vivant = true;
    }

    public function ajouterFamille(Famille $famille)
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
    
}
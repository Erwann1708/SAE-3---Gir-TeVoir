<?php
class Utilisateur{
    private $nom;
    private $prenom;
    private $email;
    private $id;
    private $motDePasse;
    private $dateDeNaissance;
    private $familles = array();

    private bool $vivant;

    public function __construct(string $nom, string $prenom, string $email, string $id, string $motDePasse, DateTime $dateDeNaissance, Famille $famille)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->id = $id;
        $this->motDePasse = $motDePasse;
        $this->dateDeNaissance = $dateDeNaissance;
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
    
    public function getDateDeNaissance()
    {
        return $this->dateDeNaissance;
    }
    
    public function getFamilles()
    {
        return $this->familles;
    }

    public function setNom(string $nom)
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom)
    {
        $this->prenom = $prenom;
    }

    public function setMotDePasse(string $mdp)
    {
        $this->motDePasse = $mdp;
    }

    public function setDateDeNaissance(string $Date)
    {
        $this->dateDeNaissance = $Date;
    }

    public function setMort(){
        $this->vivant = false;
    }

    public function setVivant(){
        $this->vivant = true;
    }

    public function ajouterFamille(Famille $famille)
    {
        $this->familles[] = $famille;
    }

    public function supprimerFamille(Famille $famille)
    {
        foreach ($this->familles as $uneFamille) {
            if($uneFamille == $famille){
                unset($this->familles[$uneFamille]); // suppr l'aide financière
                $this->familles = array_values($this->familles); //re indexer le tableau
            }
        }
    }

    public function estVivant()
    {
        return $this->vivant;
    }
    
}
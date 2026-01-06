<?php
class Utilisateur{
    private $nom;
    private $prenom;
    private $email;
    private $id;
    private $motDePasse;
    private $dateDeNaissance;

    public function __construct(string $nom, string $prenom, string $email, string $id, string $motDePasse, string $dateDeNaissance)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->id = $id;
        $this->motDePasse = $motDePasse;
        $this->dateDeNaissance = $dateDeNaissance;
    }

    public function getNom()
    {

    }

    public function getPrenom()
    {

    }

    public function getEmail()
    {

    }
    
    public function getId()
    {

    }
    
    public function getDateDeNaissance()
    {

    }
    
    public function getFamilles()
    {

    }

    public function setNom(string $nom)
    {

    }

    public function setPrenom(string $prenom)
    {

    }

    public function setMotDePasse(string $mdp)
    {

    }

    public function setDateDeNaissance(string $Date)
    {

    }

    public function ajouterFamille(Famille $famille)
    {

    }

    public function supprimerFamille(Famille $famille)
    {

    }

    public function estVivant()
    {

    }
}
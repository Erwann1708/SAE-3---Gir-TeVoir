<?php
require_once(__DIR__ . '/Categorie.enum.php');
class Aide {
    private $nom;
    private $montant;
    private $categorie;

    public function __construct(string $nom, float $montant, Categorie $categorie)
    {
        $this->nom = $nom;
        $this->montant = $montant;
        $this->categorie = $categorie;
    }

    public function getNom(){
        return $this->nom;
    }

    public function getMontant(){
        return $this->montant;
    }

    public function getCategorie(){
        return $this->categorie;
    }
}



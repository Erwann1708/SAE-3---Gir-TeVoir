<?php

class Depense
{
    private $titre;
    private $montant;
    private $categorie;

    public function __construct(string $titre, float $montant, Categorie $categorie)
    {
        $this->titre = $titre;
        $this->montant = $montant;
        $this->categorie = $categorie;
    }

    public function getMontant() {
        return $this->montant;
    }
    public function getTitre(){
        return $this->titre;
    }
    public function getCategorie(){
        return $this->categorie;
    }
}

<?php

// require_once 'Utilisateur.php'; // À décommenter

abstract class Element {
    protected string $nom;
    protected float $quotaMax;

    public function __construct(string $nom, float $quotaMax) {
        $this->nom = $nom;
        $this->quotaMax = $quotaMax;
    }

    public function getNom(): string {
        return $this->nom;
    }

   
    public function getProprietaire(): Utilisateur {
        return $this->proprietaire;
    }

    /**
     * Méthode pure
     */
    abstract public function getDateModification(): string;

    public function afficher(): void {
        $proprio = $this->getProprietaire();
        
        echo "Nom : " . $this->getNom()
           . " - Propriétaire : " . $proprio->getNom() . "(" . $proprio->getId() . ")"
           . " - Date : " . $this->getDateModification() . PHP_EOL;
    }

    
    public function ajouter(Element $element): void {
        throw new \LogicException("Element::ajouter : Opération Interdite");
    }

    public function supprimer(): void {
        // En PHP, l'équivalent du "delete" est automatique (Garbage Collector).
        // On garde la méthode si elle doit effectuer un nettoyage logique.
        echo "Suppression de l'élément : " . $this->nom . PHP_EOL;
    }

    public function setDateModification(string $date): void {
        $this->dateModification = $date;
    }

    public function __destruct() {
        // Équivalent du destructeur ~Element()
    }
}
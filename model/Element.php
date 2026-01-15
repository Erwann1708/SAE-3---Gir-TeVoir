<?php

abstract class Element {
    // Attributs avec visibilité 'protected' pour que les enfants y aient accès
    protected string $nom;
    protected float $quotaMax;

    public function __construct(string $nom, float $quotaMax = 0.0) {
        $this->nom = $nom;
        $this->quotaMax = $quotaMax;
    }

    public function getNom(): string {
        return $this->nom;
    }

    // Méthode abstraite : on force les enfants à avoir une fonction afficher()
    abstract public function afficher(): void;
    
    // Ajoute ici les autres getters/setters de ton UML (getDateModification, etc.)
}
?>
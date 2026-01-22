<?php

require_once 'Utilisateur.class.php';
/**
 * La classe Element est une classe abstraite servant de base pour 
 * les classes Fichier et Repertoire.
 * Elle définit les propriétés communes et les méthodes de base.
 */

abstract class Element {
    protected string $nom;
    protected float $quotaMax;
    protected Utilisateur $proprietaire;


    /**
     * Constructeur de la classe Element.
     * Initialise les attributs communs à tous les éléments.
     */
    public function __construct(string $nom, float $quotaMax, Utilisateur $proprietaire) {
        $this->nom = $nom;
        $this->quotaMax = $quotaMax;
        $this->proprietaire = $proprietaire;
    }


    /**
     * Retourne le nom de l'élément.
     * @return string Nom de l'élément.
     */
    public function getNom(): string {
        return $this->nom;
    }

   /**
    * Retourne le propriétaire de l'élément.
    * @return Utilisateur Propriétaire de l'élément.
    */
    public function getProprietaire(): Utilisateur {
        return $this->proprietaire;
    }

    /**
     * Methode pure (abstraite) à implémenter dans les classes dérivées.
     * Retourne la date de modification de l'élément.
     * @return string Date de modification au format AAAA-MM-JJ.
     */
    abstract public function getDateModification(): string;

    public function afficher(): void {
        $proprio = $this->getProprietaire();
        
        echo "Nom : " . $this->getNom()
           . " - Propriétaire : " . $proprio->getNom() . "(" . $proprio->getId() . ")"
           . " - Date : " . $this->getDateModification() . PHP_EOL;
    }

    /**
     * Tente d'ajouter un élément.
     * Par défaut, cette opération est interdite (on peut seulement ajouter des éléments dans les dossiers).
     */
    public function ajouter(Element $element): void {
        throw new \LogicException("Element::ajouter : Opération Interdite");
    }

    /**
     * Supprime l'élément.
     * Par défaut, cette méthode affiche un message.
     */
    public function supprimer(): void {
        // "delete" est automatique (Garbage Collector).
        // On garde la méthode si elle doit effectuer un nettoyage logique.
        echo "Suppression de l'élément : " . $this->nom . PHP_EOL;
    }

    /**
     * Modifie la date de l'élément.
     * @param string $date Nouvelle date au format AAAA-MM-JJ.
     * @return void
     */
    public function setDateModification(string $date): void {
        $this->dateModification = $date;
    }

    /**
     * Destructeur de la classe Element.
     */
    public function __destruct() {
        // Nettoyage automatique par le Garbage Collector de PHP
    }
}
<?php

class Depense {
    // Attributs privés pour respecter l'encapsulation
    private ?int $id;
    private string $titre;
    private float $montant;
    private string $categorie;

    /**
     * Le constructeur tel qu'utilisé dans ton DAO :
     * new Depense($titre, $montant, $categorie, $id)
     */
    public function __construct(string $titre, float $montant, string $categorie, int $id = -1) {
        $this->id = $id;
        $this->titre = $titre;
        $this->montant = $montant;
        $this->categorie = $categorie;
    }

    /*--------------------------------------------------------*/
    /*----------------------- Getters ----------------------- */
    /*--------------------------------------------------------*/

    public function getId(): ?int {
        return $this->id;
    }

    public function getTitre(): string {
        return $this->titre;
    }

    public function getMontant(): float {
        return $this->montant;
    }

    public function getCategorie(): string {
        return $this->categorie;
    }

    /*--------------------------------------------------------*/
    /*----------------------- Setters ----------------------- */
    /*--------------------------------------------------------*/

    /**
     * Utilisé par le DAO après un INSERT pour donner l'ID généré par Postgres
     */
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setTitre(string $titre): void {
        $this->titre = $titre;
    }

    public function setMontant(float $montant): void {
        $this->montant = $montant;
    }

    public function setCategorie(string $categorie): void {
        $this->categorie = $categorie;
    }
}
<?php

class Depense {
    // Attributs privés pour respecter l'encapsulation
    private ?int $id;
    private string $titre;
    private float $montant;
    private string $categorie;
    private $date;

    /**
     * Le constructeur tel qu'utilisé dans ton DAO :
     * new Depense($titre, $montant, $categorie, $id)
     */
    public function __construct(string $titre, float $montant, string $categorie, int $id = -1,$date = null) {
        $this->id = $id;
        $this->titre = $titre;
        $this->montant = $montant;
        $this->categorie = $categorie;
        // Si aucune date n'est donnée, on prend celle d'aujourd'hui
        $this->date = ($date === null) ? date('Y-m-d') : $date;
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

    public function getDate() { return $this->date; }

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

    public function setDate($d) { $this->date = $d; }
}
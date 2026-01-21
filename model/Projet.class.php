<?php
class Projet {

// Attributs
    private ?int $id;
    private string $nom;
    private float $montantCible;
    private float $montantActuel;


    ///Constructeur , id a -1 par defaut car auto increment
    public function __construct(string $nom, float $montantCible, float $montantActuel = 0, int $id = -1) {
        $this->id = $id;
        $this->nom = $nom;
        $this->montantCible = $montantCible;
        $this->montantActuel = $montantActuel;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getMontantCible(): float { return $this->montantCible; }
    public function getMontantActuel(): float { return $this->montantActuel; }

    // Setters
    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setMontantCible(float $montant): void { $this->montantCible = $montant; }
}
?>
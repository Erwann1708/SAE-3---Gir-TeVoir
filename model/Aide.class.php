<?php
require_once(__DIR__ . '/Categorie.enum.php');
/**
 * La classe Aide représente la notion aide financière. Autrement dit
 * l'aide est une source de revenu utilisé pour calculer les budgets.
 */
class Aide {
    private int $id = -1; //id par défaut avant l'incrémentation en Base de données
    private string $nom;
    private float $montant;
    private Categorie $categorie;

    public function __construct(string $nom, float $montant, Categorie $categorie)
    {
        $this->nom = $nom;
        $this->montant = $montant;
        $this->categorie = $categorie;
    }

    // AJOUT DES GETTERS/SETTERS
    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getMontant(): float {
        return $this->montant;
    }

    public function getCategorie(): Categorie {
        return $this->categorie;
    }
}
?>
<?php
class Budget{
    private $depenses;
    private $aides;
    private $montant;
    private $utilisateur;

    public function __construct(float $montant = 0)
    {
        $this->montant = $montant;
        $this->depenses = [];
        $this->aides = [];
    }

    public function getByUser() {
    }

    public function ajouterDepense(Depense $depense) {
        $this->depenses[] = $depense;
        // on soustrait la dépense au budget directement plus besoin de la calcuer après
        $this->montant -= $depense->getMontant();
    }

    public function ajouterAide(Aide $aide){
        $this->aides[] = $aide;
        // on ajoute l'aide au budget directement plus besoin de la calcuer après
        $this->montant += $aide->getMontant();
    }

    public function historiqueBudget(): string {
        $historique = "--- HISTORIQUE DES DÉPENSES ---\n";
        foreach ($this->depenses as $uneDepense) {
            $historique .= "- " . $uneDepense->getTitre() . " [" . $uneDepense->getCategorie()->name . "] : " . $uneDepense->getMontant() . "€\n";
        }
        
        $historique .= "\n--- HISTORIQUE DES AIDES ---\n";
        foreach ($this->aides as $uneAide) {
            $historique .= "- " . $uneAide->getNom() . " [" . $uneAide->getCategorie()->name . "] : " . $uneAide->getMontant() . "€\n";
        }

        return $historique;
    }
/*
    public function retirerDepense(Depense $depense){
        foreach ($this->depenses as $index=>$uneDepense) {
            if($uneDepense === $depense){
                unset($this->depenses[$index]); // suppr la depense
                $this->depenses = array_values($this->depenses); //re indexer le tableau
                return;
            }
        }
    }

    public function retirerAide(Aide $aide){
        foreach ($this->aides as $index=>$uneAide) {
            if($uneAide == $aide){
                unset($this->aides[$index]); // suppr l'aide financière
                $this->aides = array_values($this->aides); //re indexer le tableau
            }
        }
    }
        */
    public function retirerDepense(Depense $depense) {
        // On cherche la clé ($key) associée à la dépense
        foreach ($this->depenses as $key => $uneDepense) {
            // Identité stricte : est-ce exactement le même objet ?
            if ($uneDepense === $depense) {
                unset($this->depenses[$key]); // On retire l'élément à cet index
                $this->depenses = array_values($this->depenses); // On bouche le trou
                break; // On arrête de chercher, on l'a trouvé !
            }
        }
        $this->montant += $depense->getMontant(); // On ajoute la dépense retirée au budget
    }

    public function retirerAide(Aide $aide) {
        foreach ($this->aides as $key => $uneAide) {
            if ($uneAide === $aide) {
                unset($this->aides[$key]); 
                $this->aides = array_values($this->aides);
                break;
            }
        }
        $this->montant -= $aide->getMontant(); // On soustrait l'aide retirée du budget
    }

    public function getMontant(): float {
        return $this->montant;
    }
        

    
}
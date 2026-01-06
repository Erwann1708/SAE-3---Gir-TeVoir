<?php
class Budget{
    private $depenses;
    private $aides;

    private $utilisateur;

    public function __construct(array $depenses, array $aides, Utilisateur $utilisateur)
    {
        $this->depenses = $depenses;
        $this->aides = $aides;
        $this->utilisateur = $utilisateur;
    }

    public function getByUser() {
    }

    public function ajouterDepense(Depense $depense) {
        $this->depenses[] = $depense;
    }

    public function ajouterAide(Aide $aide){
        $this->aides[] = $aide;
    }

    public function afficherBudget(){
        foreach ($this->depenses as $index=>$uneDepense) {
            echo $uneDepense->getTitre() . $uneDepense->getCategorie() . $uneDepense->getMontant() .  "\n";
        }
        foreach ($this->aides as $index=>$uneAide) {
            echo $uneAide->getNom() . $uneAide->getCategorie() . $uneAide->getMontant() .  "\n";
        }
    }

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

    public function calculerBudget(){
        $somme = 0;
        foreach ($this->aides as $index=> $uneAide) {
            $somme = $somme + $uneAide->getMontant();
        }

        foreach ($this->depenses as $uneDepense) {
            $somme = $somme + $uneDepense->getMontant();
        }

        return $somme;
    }
}
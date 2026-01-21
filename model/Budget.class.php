<?php
/**
 * La classe Budget représente la notion de gestion financière. Autrement dit,
 * le budget représente la somme des dépenses et des aides financières.
 */
class Budget {
    private $depenses;
    private $aides;
    private $montant;
    
    // Identifiants par défaut avant incrémentation en base de données
    private int $id = -1; 
    
    //On stocke l'ID de la famille ---
    private int $familleId = -1; 

    public function __construct(float $montant = 0)
    {
        $this->montant = $montant;
        $this->depenses = [];
        $this->aides = [];
    }

    // GETTERS / SETTERS
    public function setId(int $id): void { 
        $this->id = $id; 
    }
    
    public function getId(): int { 
        return $this->id; 
    }

    public function setFamilleId(int $id): void { 
        $this->familleId = $id; 
    }

    public function getFamilleId(): int { 
        return $this->familleId; 
    }
    
    public function getMontant(): float {
        return $this->montant;
    }
    
    public function setMontant(float $montant): void {
        $this->montant = $montant;
    }

    public function getDepenses(): array { 
        return $this->depenses; 
    }
    
    public function getAides(): array { 
        return $this->aides; 
    }

    /*
    * Ajoute une nouvelle dépense à la liste de dépense
    */
    public function ajouterDepense(Depense $depense) {
        $this->depenses[] = $depense;
        // Calcul automatique du reste à vivre
        $this->montant -= $depense->getMontant();
    }

    /**
     * Remplace la liste actuelle des dépenses par une nouvelle liste filtrée.
     * Utile pour l'affichage par date.
     */
    public function setDepenses(array $nouvellesDepenses) {
        $this->depenses = $nouvellesDepenses;
    }

    /*
    * Ajoute une nouvelle aide financière à la liste d'aide
    */
    public function ajouterAide(Aide $aide){
        $this->aides[] = $aide;
        // Calcul automatique
        $this->montant += $aide->getMontant();
    }
    /**
     * renvoie une chaine de caractère qui récapitule le contenu du budget
     */
    public function historiqueBudget(): string {
        $historique = "--- HISTORIQUE DES DÉPENSES ---\n";
        foreach ($this->depenses as $uneDepense) {
            // Petite sécurité si getCategorie renvoie une string ou un objet
            $cat = $uneDepense->getCategorie();
            // Si c'est un objet (Enum ou classe), on prend ->name, sinon on affiche direct
            $nomCat = is_object($cat) ? $cat->name : $cat; 
            
            $historique .= "- " . $uneDepense->getTitre() . " [" . $nomCat . "] : " . $uneDepense->getMontant() . "€\n";
        }
        
        $historique .= "\n--- HISTORIQUE DES AIDES ---\n";
        foreach ($this->aides as $uneAide) {
            $cat = $uneAide->getCategorie();
            $nomCat = is_object($cat) ? $cat->name : $cat;

            $historique .= "- " . $uneAide->getNom() . " [" . $nomCat . "] : " . $uneAide->getMontant() . "€\n";
        }
        return $historique;
    }

    /*
    * Retire la dépense déterminée en entrée au budget
    */
    public function retirerDepense(Depense $depense) {
        foreach ($this->depenses as $key => $uneDepense) {
            if ($uneDepense === $depense) {
                unset($this->depenses[$key]); 
                $this->depenses = array_values($this->depenses); 
                break; 
            }
        }
        $this->montant += $depense->getMontant(); 
    }

    /*
    * Retire l'aide déterminée en entrée au budget
    */
    public function retirerAide(Aide $aide) {
        foreach ($this->aides as $key => $uneAide) {
            if ($uneAide === $aide) {
                unset($this->aides[$key]); 
                $this->aides = array_values($this->aides);
                break;
            }
        }
        $this->montant -= $aide->getMontant(); 
    }
}
?>
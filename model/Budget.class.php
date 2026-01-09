<?php
class Budget {
    private $depenses;
    private $aides;
    private $montant;
    
    // Identifiants BDD
    private int $id = -1; 
    
    // --- MODIFICATION ICI : On stocke l'ID de la famille ---
    private int $familleId = -1; 

    public function __construct(float $montant = 0)
    {
        $this->montant = $montant;
        $this->depenses = [];
        $this->aides = [];
    }

    // =========================================================
    // 1. GETTERS / SETTERS POUR LA BASE DE DONNÉES (DAO)
    // =========================================================

    public function setId(int $id): void { 
        $this->id = $id; 
    }
    
    public function getId(): int { 
        return $this->id; 
    }

    // C'est ici qu'on fait le lien avec ta table 'famille' dans la BDD
    public function setFamilleId(int $id): void { 
        $this->familleId = $id; 
    }

    public function getFamilleId(): int { 
        return $this->familleId; 
    }

    // =========================================================
    // 2. GETTERS POUR LA VUE (AFFICHAGE)
    // =========================================================

    public function getDepenses(): array { 
        return $this->depenses; 
    }
    
    public function getAides(): array { 
        return $this->aides; 
    }

    // =========================================================
    // 3. LOGIQUE MÉTIER (CALCULS)
    // =========================================================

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

    public function ajouterAide(Aide $aide){
        $this->aides[] = $aide;
        // Calcul automatique
        $this->montant += $aide->getMontant();
    }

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

    public function getMontant(): float {
        return $this->montant;
    }
}
?>
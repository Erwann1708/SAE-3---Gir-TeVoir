<?php 

class ResultatAide{

    private date $dateSimulation;
    private array = array(); $aidesTrouvees;



    public function __construct(date $dateSimulation, Array $aidesTrouvees){
        $this->dateSimulation = $dateSimulation;
        $this->aidesTrouvees = $aidesTrouvees;
    }

    public function getDateSimulation(): date {
        return $this->dateSimulation;
    }

    /**
     * Retourne la liste des aides trouvées
     */
    public function getAidesTrouvees(): array {
        return $this->aidesTrouvees;
    }

}
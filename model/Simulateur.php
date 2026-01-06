<?php

require_once 'ResultatAide.php';

class Simulateur {


    /**
     * Calcule l'éligibilité en fonction d'une Map (tableau associatif en PHP)
     * Retourne une instance de ResultatAide
     */
    public function calculerEligibilite(array $reponses): ResultatAide {
        $aidesFinales = [];

        return new ResultatAide($aidesFinales);
    }


}
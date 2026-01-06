<?php

require_once 'ResultatAide.php';

class Simulateur {


    /**
     * Calcule l'éligibilité en fonction d'une Map (tableau associatif en PHP)
     * Retourne une instance de ResultatAide
     */
    public function calculerEligibilite(array $reponses): ResultatAide {
        $aidesFinales = [];

        // --- EXEMPLE DE LOGIQUE DE CALCUL ---
        // Ici, tu parcours les réponses pour décider des aides
        // Exemple : if ($reponses['situation'] === 'etudiant') { ... }

        // À la fin, on encapsule tout dans le DTO
        return new ResultatAide($aidesFinales);
    }


}
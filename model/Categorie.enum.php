<?php

/*
* Cette énumération correspond aux catégories qui peuvent être rentrée pour qualifier une dépense.
*/
enum Categorie: string 
{    
    //Valeur qui correspondent aux check de la bd
    case COURSES          = 'COURSES';
    case LOYER            = 'LOYER';
    case MEDICAMENTS      = 'MEDICAMENTS';
    case MATERIEL_MEDICAL = 'MATERIEL_MEDICAL';
    case DIVERS           = 'DIVERS';
    case AIDE             = 'AIDE';
}
?>
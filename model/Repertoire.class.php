<?php

require_once 'Element.class.php';
require_once 'Utilisateur.class.php';

/**
 * La classe Repertoire représente un dossier.
 * Elle hérite d'Element et implémente le pattern Composite pour lui permettre
 * de contenir d'autres éléments (fichiers ou sous-répertoires).
 */

class Repertoire extends Element {
    // constantes
    private const TAILLE_DOSSIER = 0;
    private const DATE_DEFAUT = "1970-01-01";
    private array $m_contenu = [];

    /**
     * Constructeur de la classe Repertoire.
     * Initialise le répertoire avec son nom et son propriétaire.
     */
    public function __construct(string $nom, Utilisateur $proprietaire) {
        parent::__construct($nom,0.0, $proprietaire);
    }

    /**
     * taille totale du répertoire (somme des tailles des éléments qu'il contient)
     * @return int
     */
    public function getTaille(): int {
        $taille = self::TAILLE_DOSSIER;
        foreach ($this->m_contenu as $element) {
            $taille += $element->getTaille();
        }
        return $taille;
    }

    /**
     * date de modification la plus récente parmi les éléments qu'il contient
     * @return string date au format AAAA-MM-JJ
     */
    public function getDateModification(): string {
        $dateMax = self::DATE_DEFAUT;

        foreach ($this->m_contenu as $element) {
            $dateElement = $element->getDateModification();
            if ($dateElement > $dateMax) {
                $dateMax = $dateElement;
            }
        }
        return $dateMax;
    }

    public function getContenu(): array {
    return $this->m_contenu;
    }

    /**
     * ajouter un élément (fichier ou répertoire) au contenu du répertoire
     * @param Element $element
     * @return void
     */
    public function ajouter(Element $element): void {
        $this->m_contenu[] = $element;
    }

   
    /**
     * rechercher un élément par nom dans le répertoire et ses sous-répertoires
     * @param string $nom
     * @return string chemin complet de l'élément s'il est trouvé, chaîne vide sinon
     */
    public function rechercher(string $nom): string {
        if ($this->getNom() === $nom) {
            return $this->getNom() . "/";
        }

        $chemin = "";
        foreach ($this->m_contenu as $element) {
            $cheminRecu = $element->rechercher($nom);
            if ($cheminRecu !== "") {
                $chemin = $cheminRecu;
                break;
            }
        }
        return ($chemin === "") ? "" : ($this->getNom() . "/" . $chemin);
    }
}
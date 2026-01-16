<?php

require_once 'Element.class.php';
require_once 'Utilisateur.class.php';

class Repertoire extends Element {
    // constantes
    private const TAILLE_DOSSIER = 0;
    private const DATE_DEFAUT = "1970-01-01";
    private array $m_contenu = [];

    public function __construct(string $nom, Utilisateur $proprietaire) {
        parent::__construct($nom,0.0, $proprietaire);
    }

    // taille totale
    public function getTaille(): int {
        $taille = self::TAILLE_DOSSIER;
        foreach ($this->m_contenu as $element) {
            $taille += $element->getTaille();
        }
        return $taille;
    }

    // date de modif la plus récente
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

    // ajouter un élément dans le répertoire
    public function ajouter(Element $element): void {
        $this->m_contenu[] = $element;
    }

    // rechercher un element et retourner le chemin complet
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
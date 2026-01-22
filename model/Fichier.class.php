<?php

 require_once 'Element.class.php';
 require_once 'Utilisateur.class.php';


 /**
 * La classe Fichier représente un élément de type fichier.
 * Elle hérite de la classe Element et gère des propriétés comme
 * la taille, la date de modification et son contenu.
 */

class Fichier extends Element {
    private float $taille;
    private string $dateModification;
    private string $contenu; // extension

    /**
     * Constructeur de la classe Fichier.
     * Initialise le fichier avec son nom, sa date et son propriétaire.
     */
    public function __construct(string $nom, string $dateModification, Utilisateur $proprietaire) {
        parent::__construct($nom, 0.0, $proprietaire); 
        $this->dateModification = $dateModification;
        $this->taille = 0.0;
    }

    public function getTaille(): float {
        return $this->taille;
    }

    public function getDateModification(): string {
        return $this->dateModification;
    }

    // --- RECHERCHE ET OPÉRATIONS ---

    /**
     * rechercher par nom
     * @param string $nom
     * @return string nom du fichier s'il est trouvé, chaîne vide sinon
     */
    public function rechercher(string $nom): string {
        return ($this->getNom() === $nom) ? $this->getNom() : "";
    }

    /**
     * permet de téléverser un fichier
     * @return void
     */
    public function televerser(): void {
        try {
            //Simulation d'un flux d'entrée (source locale)
            $sourcePath = "source_locale.dat";
            if (!file_exists($sourcePath)) {
                throw new \RuntimeException("Erreur : Impossible d'ouvrir le fichier source local.");
            }

            //Flux de sortie (destination)
            // file_get_contents + file_put_contents simulent le rdbuf() du C++
            $data = file_get_contents($sourcePath);
            $destination = $this->getNom();

            if (file_put_contents($destination, $data) !== false) {
                echo "Transfert réussi : " . $this->getNom() . " est maintenant sur le serveur." . PHP_EOL;
            } else {
                throw new \RuntimeException("Erreur : Échec de l'écriture sur le serveur.");
            }
        } catch (\Exception $e) {
            echo $e->getMessage() . PHP_EOL;
        }
    }

    /**
     * permet de télécharger un fichier
     * @return void
     */
    public function telecharger(): void {
        $nomFichier = $this->getNom();

        if (!file_exists($nomFichier)) {
            throw new \RuntimeException("Erreur : Le fichier est introuvable sur le serveur.");
        }
        echo "Contenu binaire de " . $nomFichier . " en cours de lecture..." . PHP_EOL;
        // pour lire le fichier :
        // echo file_get_contents($nomFichier);
    }
}
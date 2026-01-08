<?php

require_once (__DIR__ . '/../model/Repertoire.class.php');
require_once (__DIR__ . '/../model/Utilisateur.class.php');
require_once (__DIR__ . '/../model/Element.class.php');

    $utilisateur = new Utilisateur("Dupont", "Jean", "admin@test.com", "secret");

    //on créer une copie de l'utilisateur
     function setUp(): void {
        $this->$utilisateur = $this->createMock(Utilisateur::class);
    }

    //test sur le calcul de la taille
     function testGetTailleCalcule() {
        $repertoire = new Repertoire("rep1", $this->utilisateur);
        
        // on créer 2 éléments qu'on va ajt dans le répertoire
        $f1 = $this->createMock(Element::class);
        $f1->method('getTaille')->willReturn(10); // on donne une taille de 10 à l'élément f1
        
        $f2 = $this->createMock(Element::class);
        $f2->method('getTaille')->willReturn(20);

        $repertoire->ajouter($f1);
        $repertoire->ajouter($f2);

        // taille attendue = 0 (dossier) + 10 + 20 = 34
        $this->assertEquals(30, $repertoire->getTaille());
    }

    // date la plus récente
     function testGetDateModifRec() {
        $repertoire = new Repertoire("rep2", $this->utilisateur);
        
        $ancien = $this->createMock(Element::class);
        $ancien->method('getDateModification')->willReturn("2020-01-01");
        
        $recent = $this->createMock(Element::class);
        $recent->method('getDateModification')->willReturn("2023-10-25");

        $repertoire->ajouter($ancien);
        $repertoire->ajouter($recent);

        $this->assertEquals("2023-10-25", $repertoire->getDateModification());
    }

    // recherche d'un élément existant

     function testRechercherElement() {
        $repertoire = new Repertoire("rep3", $this->utilisateur); // dossier parent
        $sous_rep = new Repertoire("docs", $this->utilisateur); // dossier dans "rep3" 
        
        // Simuler un fichier nommé "rapport.pdf" dans "docs"
        $fichier = $this->createMock(Element::class);
        $fichier->method('getNom')->willReturn("rapport.pdf");
        $fichier->method('rechercher')->with("rapport.pdf")->willReturn("rapport.pdf");

        $sous_rep->ajouter($fichier);
        $repertoire->ajouter($sous_rep);

        // on s'attend au chemin complet
        $this->assertEquals("rep3/docs/rapport.pdf", $repertoire->rechercher("rapport.pdf"));
    }

    // recherche d'un élément qui existe pas
     function testRechercherElementInexistant() {
        $repertoire = new Repertoire("rep4", $this->utilisateur);
        $this->assertEquals("", $repertoire->rechercher("fantome.txt"));
    }
    echo "\n🎉 Tests Répertoire terminés\n\n";
<?php

require_once (__DIR__ . '/../model/Repertoire.class.php');
require_once (__DIR__ . '/../model/Utilisateur.class.php');
require_once (__DIR__ . '/../model/Element.class.php');

    $utilisateur = new Utilisateur("Dupont", "Jean", "admin@test.com", "secret");
     function setUp(): void {
        $this->$utilisateur = $this->createMock(Utilisateur::class);
    }

    // test initialisation
    function testConstructeurEtGetters() {
        $date = "2023-12-25";
        $nom = "devoir_sae.zip";
        $fichier = new Fichier($nom, $date, $this->utilisateur);

        $this->assertEquals($nom, $fichier->getNom());
        $this->assertEquals($date, $fichier->getDateModification());
        $this->assertEquals(0.0, $fichier->getTaille(), "La taille initiale doit être 0.0");
    }

    // test rechercher()
    function testRechercherFichier() {
        $fichier = new Fichier("photo.jpg", "2024-01-01", $this->utilisateur);

        // cas si le nom est trouvé
        $this->assertEquals("photo.jpg", $fichier->rechercher("photo.jpg"));

        // cas si le nom est pas trouvé
        $this->assertEquals("", $fichier->rechercher("image.png"));
    }

    // test afficher()
    function testAfficher() {
        $fichier = new Fichier("note.txt", "2024-01-01", $this->utilisateur);
        
        // on capture la sortie de la méthode (le echo)
        $this->expectOutputRegex('/Nom : note.txt/');
        $fichier->afficher();
    }
    echo "\n🎉 Tests Fichier terminés\n\n";
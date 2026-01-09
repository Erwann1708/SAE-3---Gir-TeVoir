<?php
// On inclut les fichiers nécessaires (vérifiez vos chemins selon votre structure Laragon)
require_once(__DIR__ . '/../Model/UtilisateurDAO.php');
require_once(__DIR__ . '/../Model/famille.class.php'); // Nécessaire car le constructeur l'exige
require_once(__DIR__ . '/../framework/DAL.php');

// Fonctions d'aide (OK, printCol...) fournies pour le formatage
require_once(__DIR__ . '/helper.php');

try {
    // --- 0. Initialisation ---
    print("Création de l'objet UtilisateurDAO : ");
    $dao = new UtilisateurDAO();
    OK();

    // --- 1. Test d'INSERTION (save) ---
    print("Test d'insertion (save) : ");
    
    $user = new Utilisateur(
        "Dupont",
        "Jean",
        "jean.dupont2@email.com",
        "0", 
        "mon_mot_de_passe_secret",
    );
    // Création d'une instance temporaire de Famille pour le constructeur
    $familleTest = new Famille($user, "Famille Test"); 
    
    // Création de l'objet Utilisateur
    // Note : On passe un ID temporaire "0", le DAO le remplacera par le SERIAL de Postgres
    

    // On tente la sauvegarde
    if (!$dao->save($user)) {
        throw new Exception("La méthode save() a retourné false.");
    }

    // Vérification que l'ID a bien été mis à jour par setId dans le DAO
    $newId = (int)$user->getId();
    if ($newId <= 0) {
        throw new Exception("L'ID de l'objet n'a pas été mis à jour (ID actuel : $newId).");
    }
    
    print('(id=' . $newId . ') : ');
    OK();

    // --- 2. Test de LECTURE UNIQUE (getById) ---
    print("Vérification de la lecture (getById) : ");
    
    $readUser = $dao->getById($newId);
    
    if ($readUser === null) {
        throw new Exception("L'utilisateur ID $newId est introuvable en base.");
    }

    if ($readUser->getEmail() !== "jean.dupont@email.com") {
        throw new Exception("L'email récupéré ne correspond pas.");
    }
    OK();

    // --- 3. Test de RECHERCHE PAR EMAIL (getByEmail) ---
    print("Test de recherche par email (getByEmail) : ");
    
    $searchUser = $dao->getByEmail("jean.dupont@email.com");
    
    if ($searchUser === null || $searchUser->getId() != $newId) {
        throw new Exception("Impossible de trouver l'utilisateur par son email.");
    }
    OK();

    // --- 4. Test de l'AUTHENTIFICATION (password_verify) ---
    print("Test de vérification du mot de passe : ");
    
    // On simule une tentative de connexion
    $mdpSaisi = "mon_mot_de_passe_secret";
    
    // On utilise la méthode métier de votre classe Utilisateur
    if (!$searchUser->verifierMotDePasse($mdpSaisi)) {
        throw new Exception("L'authentification a échoué (le hash ne correspond pas).");
    }
    OK();

    // --- 5. Test de SUPPRESSION (delete) ---
    print("Test de suppression (delete) : ");
    
    if (!$dao->delete($newId)) {
        throw new Exception("La méthode delete() a retourné false.");
    }

    // Vérification finale
    if ($dao->getById($newId) !== null) {
        throw new Exception("L'utilisateur existe toujours après suppression.");
    }
    OK();

} catch (Exception $e) {
    printCol("\nErreur sur UtilisateurDAO : " . $e->getMessage() . "\n");
}
?>
<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/FichierDAO.php');
require_once(__DIR__ . '/../model/aideDAO.php'); 
require_once(__DIR__ . '/helper.php');

try {
    print("=== TEST FICHIER DAO ===\n");

    $dal = DAL::get();

    // --- Initialisation des données de base (OBLIGATOIRE SI DB VIDE) ---
    print("Initialisation (Création Famille/User si inexistants) : ");
    
    // On s'assure que la famille 1 existe
    $stmt = $dal->prepare("INSERT INTO famille (famille_id) VALUES (1) ON CONFLICT (famille_id) DO NOTHING");
    $stmt->execute();

    // On s'assure que l'utilisateur 1 existe
    $stmt = $dal->prepare("INSERT INTO utilisateur (utilisateur_id, nom, prenom, email, mdp, datenaissance) 
                           VALUES (1, 'Test', 'User', 'test@test.com', '1234', '2000-01-01') 
                           ON CONFLICT (utilisateur_id) DO NOTHING");
    $stmt->execute();

    // On s'assure qu'un budget existe pour la famille 1 (sinon aideDAO plante)
    $stmt = $dal->prepare("INSERT INTO budget (famille_id) VALUES (1) ON CONFLICT DO NOTHING");
    $stmt->execute();
    
    OK();

    // --- Suite du test normal ---
    print("Création des objets DAO : ");
    $fichierDao = new FichierDAO();
    $aideDao = new AideDAO();
    OK();

    $familleIdTest = 1;
    $userIdTest = 1; 
    
    // --- Pré-requis : Création d'une aide temporaire ---
    print("Préparation (Création d'une aide pour le test) : ");
    $nomAideTest = "Aide Pour Fichier " . uniqid();
    
    // Note : suivreAide gère déjà la création du budget si absent, mais on l'a sécurisé au dessus
    $aideDao->suivreAide($nomAideTest, $familleIdTest);
    
    // Récupération de l'ID de cette aide
    $aides = $aideDao->getAidesSuivies($familleIdTest);
    
    // On cherche l'aide qu'on vient de créer pour être sûr d'avoir le bon ID
    $aideIdTest = null;
    foreach($aides as $a) {
        if($a['nom'] === $nomAideTest) {
            $aideIdTest = $a['aide_id'];
            break;
        }
    }
    
    if (!$aideIdTest) {
        throw new Exception("Impossible de récupérer l'ID de l'aide créée.");
    }
    OK();


    // --- Test d'AJOUT (ajouterFichier) ---
    print("Test d'ajout d'un fichier (ajouterFichier) : ");
    
    $nomFichier = "test_upload_" . uniqid() . ".txt";
    $contenuOriginal = "Ceci est un contenu de test pour vérifier le DAO.";
    $contenuBase64 = base64_encode($contenuOriginal);

    if (!$fichierDao->ajouterFichier($familleIdTest, $userIdTest, $aideIdTest, $nomFichier, $contenuBase64)) {
        throw new Exception("La méthode ajouterFichier() a retourné false.");
    }
    OK();


    // --- Test de LISTE (getFichiersByAide) ---
    print("Test de récupération de la liste (getFichiersByAide) : ");
    
    $listeFichiers = $fichierDao->getFichiersByAide($familleIdTest, $aideIdTest);
    
    if (empty($listeFichiers)) {
        throw new Exception("La liste des fichiers est vide après ajout.");
    }

    $found = false;
    $fichierIdRecupere = 0;

    foreach ($listeFichiers as $f) {
        if ($f['nom'] === $nomFichier) {
            $found = true;
            $fichierIdRecupere = $f['fichier_id'];
            break;
        }
    }

    if (!$found) {
        throw new Exception("Le fichier ajouté ($nomFichier) est introuvable dans la liste.");
    }
    OK();


    // --- Test de RECUPERATION CONTENU (getFichierById) ---
    print("Test de lecture du contenu (getFichierById) : ");

    $fichierComplet = $fichierDao->getFichierById($fichierIdRecupere);

    if (!$fichierComplet) {
        throw new Exception("Impossible de récupérer le fichier par son ID ($fichierIdRecupere).");
    }

    $contenuDecode = base64_decode($fichierComplet['contenu']);
    
    if ($contenuDecode !== $contenuOriginal) {
        throw new Exception("Le contenu récupéré ne correspond pas à l'original.\nAttendu: '$contenuOriginal'\nReçu: '$contenuDecode'");
    }
    OK();

    print("\n--- Fin des tests FichierDAO ---\n");

} catch (Exception $e) {
    if (function_exists('FAILED')) {
        FAILED();
    }
    
    if (function_exists('printCol')) {
        printCol("\nErreur sur FichierDAO : " . $e->getMessage() . "\n");
    } else {
        echo "\nErreur : " . $e->getMessage() . "\n";
    }
}


// il faut d'abord lancer le test pour tester en local avec 
// 
// 
//  docker compose -f docker-compose.dev.yml exec app php test/FichierDao.test.php
// 
/* 
SELECT 
    a.nom AS aide,
    sa.statut,
    f.nom AS fichier_recu,
    f.date_creation
FROM suivi_aide sa
JOIN aide a ON sa.aide_id = a.aide_id
-- LEFT JOIN pour garder l'aide même s'il n'y a pas de fichier
LEFT JOIN documents_aides da ON a.aide_id = da.aide_id AND da.famille_id = sa.famille_id
LEFT JOIN fichier f ON da.fichier_id = f.fichier_id
WHERE sa.famille_id = 1;




SELECT 
    sa.famille_id,
    a.nom AS nom_aide, 
    sa.statut, 
    sa.fichier_ajoute,
    a.description
FROM suivi_aide sa
JOIN aide a ON sa.aide_id = a.aide_id
WHERE sa.famille_id = 1;
 */
?>


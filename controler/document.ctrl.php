<?php
session_start();
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);

require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/DocumentDAO.php");
require_once(__DIR__."/../model/Repertoire.class.php");
require_once(__DIR__."/../model/Fichier.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

try {
    $dao = new DocumentDAO();
    $dal = DAL::get();
    
    // Vérification de la session utilisateur
    if (!isset($_SESSION['user_id'])) {
        header("Location: /view/login.view.php");
        exit();
    }

    $idUtilisateur = $_SESSION['user_id'];

    // Récupération de l'ID de la famille de l'utilisateur
    $stmt = $dal->prepare("SELECT famille_id FROM membre_famille WHERE utilisateur_id = ? LIMIT 1");
    $stmt->execute([$idUtilisateur]);
    $famille = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$famille) {
        die("Aucune famille associée à cet utilisateur.");
    }

    $idFamille = $famille['famille_id'];
    
    // Création du répertoire de stockage s'il n'existe pas
    $uploadDir = __DIR__ . "/../view/uploads/$idFamille/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $parent_id = isset($_GET['dossier_id']) ? intval($_GET['dossier_id']) : 0;

// bouton "renommer"
if (isset($_GET['renommer_id']) && isset($_GET['nouveau_nom'])) {

    $id = (int) $_GET['renommer_id'];
    $nouveauNom = htmlspecialchars($_GET['nouveau_nom']);
    $type = $_GET['type'];

    if ($type === 'fichier') {

        // récup l'ancien nom
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $fichier = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fichier) {
            $ancienNom = $fichier['nom'];

            $ancienChemin = __DIR__ . "/../view/uploads/$idFamille/" . $ancienNom;
            $nouveauChemin = __DIR__ . "/../view/uploads/$idFamille/" . $nouveauNom;

            //renommer le fichier sur le disque
            if (file_exists($ancienChemin)) {
                rename($ancienChemin, $nouveauChemin);
            }
        }

        //mettre à jour la base
        $dal->prepare("UPDATE fichier SET nom = ? WHERE fichier_id = ?")
            ->execute([$nouveauNom, $id]);

    } else {
        // dossier
        $dal->prepare("UPDATE dossier SET nom = ? WHERE dossier_id = ?")
            ->execute([$nouveauNom, $id]);
    }

    $_SESSION['feedback'] = ["Renommé avec succès", "success"];
    header("Location: document.ctrl.php?dossier_id=$parent_id");
    exit();
}


    // bouton "voir"
    if (isset($_GET['voir_fichier'])) {

        $id = (int) $_GET['voir_fichier'];

        // Récupération du fichier en base
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérification que le fichier existe bien en base
        if (!$res || empty($res['nom'])) {
            die("Fichier introuvable en base.");
        }

        // Construction du chemin réel
        $chemin = __DIR__ . "/../view/uploads/$idFamille/" . $res['nom'];

        // Vérification que le fichier existe sur le serveur
        if (!file_exists($chemin)) {
            die("Fichier introuvable sur le serveur. Chemin testé : " . $chemin);
        }

        // Nettoyage du buffer (très important)
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Détection MIME
        $mimeType = mime_content_type($chemin);

        header("Content-Type: $mimeType");
        header('Content-Disposition: inline; filename="' . basename($res['nom']) . '"');
        header("Content-Length: " . filesize($chemin));

        readfile($chemin);
        exit;
    }



    // bouton "supprimer"
    if (isset($_GET['supprimer_dossier'])) {
        $id = intval($_GET['supprimer_dossier']);
        $dal->prepare("DELETE FROM dossier_fichier WHERE dossier_id = ?")->execute([$id]);
        $dal->prepare("DELETE FROM dossier WHERE dossier_id = ?")->execute([$id]);
        header("Location: document.ctrl.php?dossier_id=$parent_id"); 
        $_SESSION['feedback'] = ["Dossier supprimé avec succès", "success"];
        exit();
    }

    if (isset($_GET['supprimer_fichier'])) {
        $id = intval($_GET['supprimer_fichier']);
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $f = $stmt->fetch();
        if ($f) {
            $chemin = __DIR__ . "/../database/fichiers/" . $f['nom'];
            if (file_exists($chemin)) unlink($chemin);
            $dal->prepare("DELETE FROM dossier_fichier WHERE fichier_id = ?")->execute([$id]);
            $dal->prepare("DELETE FROM fichier WHERE fichier_id = ?")->execute([$id]);
        }
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        $_SESSION['feedback'] = ["Fichier supprimé avec succès", "success"];
        exit();
    }

    // bouton "créer" et "téléverser"
    if (isset($_POST['nouveau_dossier'])) {
        $nom = htmlspecialchars($_POST['nouveau_dossier']);
        $sql = "INSERT INTO dossier (famille_id, utilisateur_id, nom, parent_id) VALUES (?, ?, ?, ?)";
        $dal->prepare($sql)->execute([$idFamille, $idUtilisateur, $nom, ($parent_id == 0 ? NULL : $parent_id)]);
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        $_SESSION['feedback'] = ["Dossier créé avec succès", "success"];
        exit();
    }

    if (isset($_FILES['fichier_upload']) && $_FILES['fichier_upload']['error'] === 0) {
        $nomFich = basename($_FILES['fichier_upload']['name']);
        $cheminCible = $uploadDir . $nomFich;
        
        // Vérification de l'extension du fichier
        $extension = strtolower(pathinfo($cheminCible, PATHINFO_EXTENSION));
        $extensionsAutorisees = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($extension, $extensionsAutorisees)) {
            $_SESSION['feedback'] = ["Type de fichier non autorisé. Formats acceptés : " . implode(', ', $extensionsAutorisees), "error"];
            header("Location: document.ctrl.php?dossier_id=$parent_id");
            exit();
        }
        
        // Vérification de la taille du fichier (max 10 Mo)
        if ($_FILES['fichier_upload']['size'] > 10 * 1024 * 1024) {
            $_SESSION['feedback'] = ["Le fichier est trop volumineux. Taille maximale : 10 Mo", "error"];
            header("Location: document.ctrl.php?dossier_id=$parent_id");
            exit();
        }
        
        // Sauvegarde en base de données
        if ($dao->saveFichierInDossier($nomFich, $parent_id, $idFamille, $idUtilisateur)) {
            // Déplacement du fichier vers le répertoire de stockage
            if (move_uploaded_file($_FILES['fichier_upload']['tmp_name'], $cheminCible)) {
                $_SESSION['feedback'] = ["Fichier téléversé avec succès", "success"];
            } else {
                // En cas d'échec du déplacement, on supprime l'entrée en base
                $dal->prepare("DELETE FROM fichier WHERE nom = ? AND famille_id = ? ORDER BY fichier_id DESC LIMIT 1")
                   ->execute([$nomFich, $idFamille]);
                $_SESSION['feedback'] = ["Erreur lors du téléversement du fichier", "error"];
            }
        } else {
            $_SESSION['feedback'] = ["Erreur lors de l'enregistrement en base de données", "error"];
        }
        
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    // fil d'ariane
    $ariane = [];
    $curr = $parent_id;
    while ($curr != 0) {
        $stmt = $dal->prepare("SELECT dossier_id, nom, parent_id FROM dossier WHERE dossier_id = ?");
        $stmt->execute([$curr]);
        $d = $stmt->fetch();
        if ($d) { array_unshift($ariane, $d); $curr = $d['parent_id'] ?? 0; } else { $curr = 0; }
    }

    // chargement
    $proprio = new Utilisateur("Hamici", "Sarah", "Aidé", "GIR 4");
    $root = new Repertoire("Contenu", $proprio);

    // Récupération des dossiers de la famille
    $sqlD = "SELECT d.*, u.prenom, u.nom 
             FROM dossier d
             JOIN utilisateur u ON d.utilisateur_id = u.utilisateur_id
             WHERE d.famille_id = ? AND " . ($parent_id == 0 ? "d.parent_id IS NULL" : "d.parent_id = ?");
    $stmtD = $dal->prepare($sqlD);
    $parent_id == 0 ? $stmtD->execute([$idFamille]) : $stmtD->execute([$idFamille, $parent_id]);
    foreach ($stmtD->fetchAll() as $d) {
        $r = new Repertoire($d['nom'], $proprio);
        $r->id = $d['dossier_id'];
        $root->ajouter($r);
    }

    // Récupération des fichiers de la famille
    $sqlF = "SELECT f.*, u.prenom, u.nom 
             FROM fichier f
             JOIN utilisateur u ON f.utilisateur_id = u.utilisateur_id
             WHERE f.famille_id = ? AND " . ($parent_id == 0 ? "f.dossier_id IS NULL" : "f.dossier_id = ?");
    $stmtF = $dal->prepare($sqlF);
    $parent_id == 0 ? $stmtF->execute([$idFamille]) : $stmtF->execute([$idFamille, $parent_id]);
    foreach ($stmtF->fetchAll() as $f) {
        $fi = new Fichier($f['nom'], $f['date_creation'] ?? date("Y-m-d"), $proprio);
        $fi->id = $f['fichier_id'];
        $root->ajouter($fi);
    }

    $view = new View();
    $view->elements = $root->getContenu();
    $view->parent_id = $parent_id;
    $view->ariane = $ariane;
    $view->idFamille = $idFamille;
    $view->display("document.view.php");

} catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
?>
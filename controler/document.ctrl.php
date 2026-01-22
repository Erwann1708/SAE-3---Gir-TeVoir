<?php

session_start();


require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/DocumentDAO.php");
require_once(__DIR__."/../model/Repertoire.class.php");
require_once(__DIR__."/../model/Fichier.class.php");
require_once(__DIR__."/../model/Utilisateur.class.php");

try {
    $dao = new DocumentDAO();
    $dal = DAL::get();
    
    // ---VÉRIFICATION DE LA CONNEXION ---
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
    $uploadDir = __DIR__ . "/../view/uploads/$idFamille/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // --- BLOC VISUALISATION DE FICHIER ---
    if (isset($_GET['voir_fichier'])) {
        $id = (int) $_GET['voir_fichier'];
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($f) {
            $chemin = $uploadDir . $f['nom'];
            if (file_exists($chemin)) {
                // Nettoyage de tout buffer pour éviter la corruption du fichier
                if (ob_get_length()) ob_end_clean();

                $mimeType = mime_content_type($chemin);
                header("Content-Type: $mimeType");
                header('Content-Disposition: inline; filename="' . basename($f['nom']) . '"');
                header("Content-Length: " . filesize($chemin));
                readfile($chemin);
                exit;
            } else {
                die("Le fichier n'existe pas sur le serveur.");
            }
        }
        die("Fichier introuvable.");
    }

    $parent_id = isset($_GET['dossier_id']) ? intval($_GET['dossier_id']) : 0;

    // Gestion du Renommage
    if (isset($_GET['renommer_id']) && isset($_GET['nouveau_nom'])) {
        $id = (int) $_GET['renommer_id'];
        $nouveauNom = htmlspecialchars($_GET['nouveau_nom']);
        $type = $_GET['type'];

        if ($type === 'fichier') {
            $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
            $stmt->execute([$id]);
            $fichier = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($fichier) {
                $ancienNom = $fichier['nom'];
                $ancienChemin = $uploadDir . $ancienNom;
                $nouveauChemin = $uploadDir . $nouveauNom;
                if (file_exists($ancienChemin)) {
                    rename($ancienChemin, $nouveauChemin);
                }
            }
            $dal->prepare("UPDATE fichier SET nom = ? WHERE fichier_id = ?")->execute([$nouveauNom, $id]);
        } else {
            $dal->prepare("UPDATE dossier SET nom = ? WHERE dossier_id = ?")->execute([$nouveauNom, $id]);
        }
        $_SESSION['feedback'] = ["Renommé avec succès", "success"];
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    // Création de dossier
    if (isset($_POST['nouveau_dossier'])) {
        $nomSaisi = htmlspecialchars(trim($_POST['nouveau_dossier']));
        if (!empty($nomSaisi)) {
            $parentIdValue = ($parent_id === 0) ? null : $parent_id;
            $sql = "INSERT INTO dossier (famille_id, utilisateur_id, nom, parent_id) VALUES (?, ?, ?, ?)";
            $dal->prepare($sql)->execute([$idFamille, $idUtilisateur, $nomSaisi, $parentIdValue]);
            $_SESSION['feedback'] = ["Dossier créé avec succès", "success"];
        }
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    // Téléversement de fichier
    if (isset($_FILES['fichier_upload']) && $_FILES['fichier_upload']['error'] === 0) {
        $nomOriginal = basename($_FILES['fichier_upload']['name']);
        $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));
        $extensionsAutorisees = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($extension, $extensionsAutorisees)) {
            $_SESSION['feedback'] = ["Type de fichier non autorisé", "error"];
        } elseif ($_FILES['fichier_upload']['size'] > 10 * 1024 * 1024) {
            $_SESSION['feedback'] = ["Fichier trop volumineux (max 10Mo)", "error"];
        } else {
            $nomStocke = uniqid() . '_' . $nomOriginal;
            if ($dao->saveFichierInDossier($nomStocke, $parent_id, $idFamille, $idUtilisateur)) {
                if (move_uploaded_file($_FILES['fichier_upload']['tmp_name'], $uploadDir . $nomStocke)) {
                    $_SESSION['feedback'] = ["Fichier téléversé avec succès", "success"];
                } else {
                    $dal->prepare("DELETE FROM fichier WHERE nom = ? AND famille_id = ? ORDER BY fichier_id DESC LIMIT 1")
                       ->execute([$nomStocke, $idFamille]);
                    $_SESSION['feedback'] = ["Erreur lors du déplacement physique du fichier", "error"];
                }
            } else {
                $_SESSION['feedback'] = ["Erreur lors de l'enregistrement en base", "error"];
            }
        }
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    // Suppression
    if (isset($_GET['supprimer_dossier'])) {
        $id = intval($_GET['supprimer_dossier']);
        $dal->prepare("DELETE FROM dossier_fichier WHERE dossier_id = ?")->execute([$id]);
        $dal->prepare("DELETE FROM dossier WHERE dossier_id = ?")->execute([$id]);
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    if (isset($_GET['supprimer_fichier'])) {
        $id = intval($_GET['supprimer_fichier']);
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $f = $stmt->fetch();
        if ($f) {
            $cheminFichier = $uploadDir . $f['nom'];
            if (file_exists($cheminFichier)) unlink($cheminFichier);
            $dal->prepare("DELETE FROM dossier_fichier WHERE fichier_id = ?")->execute([$id]);
            $dal->prepare("DELETE FROM fichier WHERE fichier_id = ?")->execute([$id]);
        }
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        exit();
    }

    // Préparation de l'affichage
    $ariane = [];
    $curr = $parent_id;
    while ($curr != 0) {
        $stmt = $dal->prepare("SELECT dossier_id, nom, parent_id FROM dossier WHERE dossier_id = ?");
        $stmt->execute([$curr]);
        $d = $stmt->fetch();
        if ($d) { array_unshift($ariane, $d); $curr = $d['parent_id'] ?? 0; } else { $curr = 0; }
    }

    // Récupération des informations utilisateur
    $stmtUser = $dal->prepare("SELECT nom, prenom, email FROM utilisateur WHERE utilisateur_id = ?");
    $stmtUser->execute([$idUtilisateur]);
    $u = $stmtUser->fetch();
    $proprioPage = new Utilisateur($u['nom'], $u['prenom'], $u['email'], '');
    $root = new Repertoire("Contenu", $proprioPage);

    // Récupération des dossiers
    $sqlD = "SELECT d.dossier_id, d.nom AS dossier_nom, u.nom AS user_nom, u.prenom AS user_prenom, u.email 
             FROM dossier d 
             JOIN utilisateur u ON d.utilisateur_id = u.utilisateur_id 
             WHERE d.famille_id = ? AND " . ($parent_id == 0 ? "d.parent_id IS NULL" : "d.parent_id = ?") . " 
             ORDER BY d.nom";
    $stmtD = $dal->prepare($sqlD);
    $parent_id == 0 ? $stmtD->execute([$idFamille]) : $stmtD->execute([$idFamille, $parent_id]);
    foreach ($stmtD->fetchAll() as $row) {
        $p = new Utilisateur($row['user_nom'], $row['user_prenom'], $row['email'], '');
        $r = new Repertoire($row['dossier_nom'], $p);
        $r->id = $row['dossier_id'];
        $root->ajouter($r);
    }

    // Récupération des fichiers
    $sqlF = "SELECT f.fichier_id, f.nom AS fichier_nom, u.nom AS user_nom, u.prenom AS user_prenom, u.email 
             FROM fichier f 
             JOIN utilisateur u ON f.utilisateur_id = u.utilisateur_id 
             WHERE f.famille_id = ? AND " . ($parent_id == 0 ? "f.dossier_id IS NULL" : "f.dossier_id = ?") . " 
             ORDER BY f.nom";
    $stmtF = $dal->prepare($sqlF);
    $parent_id == 0 ? $stmtF->execute([$idFamille]) : $stmtF->execute([$idFamille, $parent_id]);
    foreach ($stmtF->fetchAll() as $row) {
        $p = new Utilisateur($row['user_nom'], $row['user_prenom'], $row['email'], '');
        $fi = new Fichier($row['fichier_nom'], '', $p);
        $fi->id = $row['fichier_id'];
        $root->ajouter($fi);
    }

    //Assignation à la vue
    $view = new View();
    $view->elements = $root->getContenu();
    $view->parent_id = $parent_id;
    $view->ariane = $ariane;
    $view->display("document.view.php");

} catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
?>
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
    $idFamille = 1;
    $idUtilisateur = 1;

    $parent_id = isset($_GET['dossier_id']) ? intval($_GET['dossier_id']) : 0;

    // bouton "renommer"
    /*if (isset($_GET['renommer_id']) && isset($_GET['nouveau_nom'])) {
        $id = intval($_GET['renommer_id']);
        $nouveauNom = htmlspecialchars($_GET['nouveau_nom']);
        $table = ($_GET['type'] === 'dossier') ? 'dossier' : 'fichier';
        $pk = ($table === 'dossier') ? 'dossier_id' : 'fichier_id';
        $dal->prepare("UPDATE $table SET nom = ? WHERE $pk = ?")->execute([$nouveauNom, $id]);
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        $_SESSION['feedback'] = ["Renommé avec succès", "success"];
        exit();
    }*/

// bouton "renommer"
if (isset($_GET['renommer_id']) && isset($_GET['nouveau_nom'])) {

    $id = (int) $_GET['renommer_id'];
    $nouveauNom = htmlspecialchars($_GET['nouveau_nom']);
    $type = $_GET['type'];

    if ($type === 'fichier') {

        // 1️⃣ récupérer l'ancien nom
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $fichier = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fichier) {
            $ancienNom = $fichier['nom'];

            $ancienChemin = __DIR__ . "/../view/uploads/" . $ancienNom;
            $nouveauChemin = __DIR__ . "/../view/uploads/" . $nouveauNom;

            // 2️⃣ renommer le fichier sur le disque
            if (file_exists($ancienChemin)) {
                rename($ancienChemin, $nouveauChemin);
            }
        }

        // 3️⃣ mettre à jour la base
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
        $chemin = __DIR__ . "/../view/uploads/" . $res['nom'];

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
        $nomFich = $_FILES['fichier_upload']['name'];
        $dao->saveFichierInDossier($nomFich, $parent_id, $idFamille, $idUtilisateur);
        move_uploaded_file($_FILES['fichier_upload']['tmp_name'], __DIR__ . "/../view/uploads/" . $nomFich);
        header("Location: document.ctrl.php?dossier_id=$parent_id");
        $_SESSION['feedback'] = ["Fichier téléversé avec succès", "success"];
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

    $sqlD = "SELECT * FROM dossier WHERE famille_id = ? AND " . ($parent_id == 0 ? "parent_id IS NULL" : "parent_id = ?");
    $stmtD = $dal->prepare($sqlD);
    $parent_id == 0 ? $stmtD->execute([$idFamille]) : $stmtD->execute([$idFamille, $parent_id]);
    foreach ($stmtD->fetchAll() as $d) {
        $r = new Repertoire($d['nom'], $proprio);
        $r->id = $d['dossier_id'];
        $root->ajouter($r);
    }

    $sqlF = "SELECT * FROM fichier WHERE famille_id = ? AND " . ($parent_id == 0 ? "dossier_id IS NULL" : "dossier_id = ?");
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
    $view->display("document.view.php");

} catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
?>
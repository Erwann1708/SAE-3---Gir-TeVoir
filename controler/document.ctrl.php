<?php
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

    // --- 1. ACTION : RENOMMER ---
    if (isset($_GET['renommer_id']) && isset($_GET['nouveau_nom'])) {
        $id = intval($_GET['renommer_id']);
        $nouveauNom = htmlspecialchars($_GET['nouveau_nom']);
        $table = ($_GET['type'] === 'dossier') ? 'dossier' : 'fichier';
        $pk = ($table === 'dossier') ? 'dossier_id' : 'fichier_id';
        $dal->prepare("UPDATE $table SET nom = ? WHERE $pk = ?")->execute([$nouveauNom, $id]);
        header("Location: document.ctrl.php?dossier_id=$parent_id"); exit();
    }

    // --- 2. ACTION : VOIR ---
    if (isset($_GET['voir_fichier'])) {
        $id = intval($_GET['voir_fichier']);
        $stmt = $dal->prepare("SELECT nom FROM fichier WHERE fichier_id = ?");
        $stmt->execute([$id]);
        $res = $stmt->fetch();
        if ($res) {
            $chemin = __DIR__ . "/../database/fichiers/" . $res['nom'];
            if (file_exists($chemin)) {
                if (ob_get_length()) ob_end_clean();
                header("Content-Type: " . mime_content_type($chemin));
                header("Content-Disposition: inline; filename=\"" . $res['nom'] . "\"");
                readfile($chemin); exit(); 
            }
        }
    }

    // --- 3. ACTION : SUPPRIMER ---
    if (isset($_GET['supprimer_dossier'])) {
        $id = intval($_GET['supprimer_dossier']);
        $dal->prepare("DELETE FROM dossier_fichier WHERE dossier_id = ?")->execute([$id]);
        $dal->prepare("DELETE FROM dossier WHERE dossier_id = ?")->execute([$id]);
        header("Location: document.ctrl.php?dossier_id=$parent_id"); exit();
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
        header("Location: document.ctrl.php?dossier_id=$parent_id"); exit();
    }

    // --- 4. ACTION : CRÉER / UPLOAD ---
    if (isset($_POST['nouveau_dossier'])) {
        $nom = htmlspecialchars($_POST['nouveau_dossier']);
        $sql = "INSERT INTO dossier (famille_id, utilisateur_id, nom, parent_id) VALUES (?, ?, ?, ?)";
        $dal->prepare($sql)->execute([$idFamille, $idUtilisateur, $nom, ($parent_id == 0 ? NULL : $parent_id)]);
        header("Location: document.ctrl.php?dossier_id=$parent_id"); exit();
    }

    if (isset($_FILES['fichier_upload']) && $_FILES['fichier_upload']['error'] === 0) {
        $nomFich = $_FILES['fichier_upload']['name'];
        $dao->saveFichierInDossier($nomFich, $parent_id, $idFamille, $idUtilisateur);
        move_uploaded_file($_FILES['fichier_upload']['tmp_name'], __DIR__ . "/../database/fichiers/" . $nomFich);
        header("Location: document.ctrl.php?dossier_id=$parent_id"); exit();
    }

    // --- 5. FIL D'ARIANE ---
    $ariane = [];
    $curr = $parent_id;
    while ($curr != 0) {
        $stmt = $dal->prepare("SELECT dossier_id, nom, parent_id FROM dossier WHERE dossier_id = ?");
        $stmt->execute([$curr]);
        $d = $stmt->fetch();
        if ($d) { array_unshift($ariane, $d); $curr = $d['parent_id'] ?? 0; } else { $curr = 0; }
    }

    // --- 6. CHARGEMENT ---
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
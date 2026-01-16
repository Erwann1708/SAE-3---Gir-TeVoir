<?php
// Supprime le message Deprecated en haut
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

    // Actions (Suppression / Renommage)
    if (isset($_GET['supprimer_dossier'])) {
        $dal->prepare("DELETE FROM dossier WHERE dossier_id = ?")->execute([intval($_GET['supprimer_dossier'])]);
        header("Location: document.ctrl.php"); exit();
    }
    if (isset($_GET['supprimer_fichier'])) {
        $dal->prepare("DELETE FROM fichier WHERE fichier_id = ?")->execute([intval($_GET['supprimer_fichier'])]);
        header("Location: document.ctrl.php"); exit();
    }
    if (isset($_GET['renommer_id'])) {
        $table = ($_GET['type'] === 'dossier') ? 'dossier' : 'fichier';
        $pk = ($table === 'dossier') ? 'dossier_id' : 'fichier_id';
        $dal->prepare("UPDATE $table SET nom = ? WHERE $pk = ?")->execute([$_GET['nouveau_nom'], $_GET['renommer_id']]);
        header("Location: document.ctrl.php"); exit();
    }

    // Création / Upload
    if (isset($_POST['nouveau_dossier'])) {
        $dal->prepare("INSERT INTO dossier (famille_id, utilisateur_id, nom) VALUES (1, 1, ?)")->execute([$_POST['nouveau_dossier']]);
        header("Location: document.ctrl.php"); exit();
    }
    if (isset($_FILES['fichier_upload'])) {
        $dao->saveFichierInDossier($_FILES['fichier_upload']['name'], 0, 1, 1);
        header("Location: document.ctrl.php"); exit();
    }

    // Données [cite: 2025-12-16]
    $proprio = new Utilisateur("Dupont", "Jean", "Aidé", "GIR 4");
    $root = new Repertoire("Mes Documents", $proprio);

    foreach ($dao->getDossiersParFamille(1) as $d) {
        $r = new Repertoire($d['nom'], $proprio);
        $r->id = $d['dossier_id'];
        $root->ajouter($r);
    }
    foreach ($dao->getFichiersParFamille(1) as $f) {
        $fi = new Fichier($f['nom'], $f['date_creation'] ?? date("Y-m-d"), $proprio);
        $fi->id = $f['fichier_id'];
        $root->ajouter($fi);
    }

    $view = new View();
    $view->elements = $root->getContenu();
    $view->display("document.view.php");

} catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
?>
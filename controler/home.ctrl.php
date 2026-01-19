<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');
require_once(__DIR__ . '/../model/FDAO.php'); // Nécessaire pour chercher les membres

// 1. SÉCURITÉ : On vérifie 'user_id' (et non 'utilisateur_id')
if (!isset($_SESSION['user_id'])) {
    // Si pas connecté, on renvoie au login
    header("Location: login.ctrl.php");
    exit();
}

$view = new View();
$aideDao = new AideDAO();
$familleDao = new FamilleDAO();

// 2. Récupération des données de session (Définies dans joinaccount ou login)
$userId = $_SESSION['user_id'];
$familleId = $_SESSION['famille_id'] ?? null;
$prenom = $_SESSION['user_prenom'] ?? 'Utilisateur';

// Si jamais on arrive ici sans famille (cas rare), on redirige vers le choix
if (!$familleId) {
    header("Location: choixFamille.ctrl.php");
    exit();
}

// 3. Récupérer les alertes
$mesAlertes = $aideDao->getAlertesByFamille($familleId);

// 4. LOGIQUE POUR TROUVER L'AIDÉ (Pour l'affichage de la carte profil)
$membres = $familleDao->getMembres($familleId);
$leAide = null;

foreach ($membres as $membre) {
    if ($membre['role'] === 'AIDE') {
        $leAide = $membre; // Contient nom, prenom, email...
        break; 
    }
}

// 5. Envoi des données à la vue
$view->assign('mesAlertes', $mesAlertes);
$view->assign('prenom', $prenom);
$view->assign('famille_nom', $_SESSION['famille_nom'] ?? '');
$view->assign('role_famille', $_SESSION['role_famille'] ?? 'AUTRE'); // Important pour le filtre d'affichage
$view->assign('leAide', $leAide); // Infos de l'aidé (ou null si pas encore inscrit)

$view->display('home.view.php');
?>
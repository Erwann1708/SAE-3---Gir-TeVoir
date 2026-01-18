<?php
// controler/account.ctrl.php

session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/UtilisateurDAO.php');
require_once(__DIR__ . '/../model/FDAO.php');
require_once(__DIR__ . '/../model/InvitationDAO.php');
require_once(__DIR__ . '/../model/BudgetDAO.php'); // Nécessaire pour initier le budget
require_once(__DIR__ . '/../model/Budget.class.php');
require_once(__DIR__ . '/../framework/Mailer.php');

// Vérif connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.ctrl.php");
    exit();
}

$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$invitationDao = new InvitationDAO();
$budgetDao = new BudgetDAO();

$userId = $_SESSION['user_id'];
$message = "";

// --- TRAITEMENT DES ACTIONS (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // 1. INVITATION (Code existant)
    if ($_POST['action'] === 'invite') {
        $emailInvite = $_POST['email_invite'] ?? '';
        $roleInvite = $_POST['role_invite'] ?? 'AIDANT';
        
        // On invite dans la famille ACTIVE
        $familleIdActive = $_SESSION['famille_id'] ?? null;

        if ($familleIdActive) {
            $codeInvit = "INV-" . strtoupper(substr(uniqid(), -5));
            if ($invitationDao->create($emailInvite, $familleIdActive, $roleInvite, $codeInvit)) {
                if (Mailer::envoyerInvitation($emailInvite, $codeInvit, $roleInvite)) {
                    $message = "Invitation envoyée à $emailInvite !";
                } else {
                    $message = "Invitation créée mais erreur d'envoi mail.";
                }
            } else {
                $message = "Erreur : Une invitation existe déjà pour cet email.";
            }
        } else {
            $message = "Erreur : Aucune famille active sélectionnée.";
        }
    }

    // 2. SUPPRESSION COMPTE (Code existant)
    elseif ($_POST['action'] === 'supprimer_compte') {
        if ($userDao->delete($userId)) {
            session_destroy();
            header("Location: ../index.php"); 
            exit();
        } else {
            $message = "Erreur technique lors de la suppression.";
        }
    }

    // 3. MODIFICATION PROFIL (Code existant)
    elseif ($_POST['action'] === 'modifier_infos') {
        $nouveauNom = $_POST['new_nom'] ?? '';
        $nouveauPrenom = $_POST['new_prenom'] ?? '';

        if (!empty($nouveauNom) && !empty($nouveauPrenom)) {
            if ($userDao->updateInfo($userId, $nouveauNom, $nouveauPrenom)) {
                $message = "Informations mises à jour.";
                // On met à jour la session pour l'affichage immédiat
                $_SESSION['user_nom'] = $nouveauNom; 
            } else {
                $message = "Erreur update infos.";
            }
        } else {
            $message = "Champs vides.";
        }
    }

    // 4. CRÉATION NOUVELLE FAMILLE (Nouveau !)
    elseif ($_POST['action'] === 'creer_famille') {
        $nomNouvelleFamille = trim($_POST['nom_famille'] ?? '');

        if (!empty($nomNouvelleFamille)) {
            try {
                // Créer l'objet Famille (Note: le DAO gère l'ID et le code invitation)
                $currentUserObj = $userDao->getById($userId); 
                $nouvelleFamille = new Famille($currentUserObj, $nomNouvelleFamille);
                
                // Sauvegarde
                if ($familleDao->save($nouvelleFamille)) {
                    // Ajouter l'utilisateur comme ADMIN
                    $familleDao->addMember($currentUserObj, 'ADMIN', $nouvelleFamille);

                    // Créer un budget vide pour cette famille
                    $nouveauBudget = new Budget(0);
                    $nouveauBudget->setFamilleId($nouvelleFamille->getId());
                    $budgetDao->save($nouveauBudget);

                    $message = "La famille '$nomNouvelleFamille' a été créée !";
                    
                    // Optionnel : Basculer directement dessus
                    $_SESSION['famille_id'] = $nouvelleFamille->getId();
                    $_SESSION['role_famille'] = 'ADMIN';
                } else {
                    $message = "Erreur lors de la création de la famille.";
                }
            } catch (Exception $e) {
                $message = "Erreur : " . $e->getMessage();
            }
        } else {
            $message = "Le nom de la famille ne peut pas être vide.";
        }
    }

    // 5. CHANGER DE FAMILLE (Nouveau !)
    elseif ($_POST['action'] === 'changer_famille') {
        $targetFamilleId = (int)($_POST['famille_id'] ?? 0);
        
        // Vérification de sécurité : l'user appartient-il à cette famille ?
        $mesFamilles = $familleDao->getToutesLesFamilles($userId);
        $found = false;
        foreach($mesFamilles as $f) {
            if ($f['famille_id'] == $targetFamilleId) {
                $_SESSION['famille_id'] = $f['famille_id'];
                $_SESSION['famille_nom'] = $f['nom']; // Utile pour l'affichage
                $_SESSION['role_famille'] = $f['role'];
                $found = true;
                break;
            }
        }

        if ($found) {
            // Recharger la page pour voir les nouveaux membres
            header("Location: account.ctrl.php");
            exit();
        } else {
            $message = "Vous n'avez pas accès à cette famille.";
        }
    }
}

// --- PRÉPARATION DE L'AFFICHAGE ---
$user = $userDao->getById($userId);

// 1. Récupérer toutes les familles pour la liste
$toutesLesFamilles = $familleDao->getToutesLesFamilles($userId);

// 2. Déterminer la famille active
// Si aucune n'est en session, on prend la première par défaut
if (!isset($_SESSION['famille_id']) && count($toutesLesFamilles) > 0) {
    $_SESSION['famille_id'] = $toutesLesFamilles[0]['famille_id'];
    $_SESSION['role_famille'] = $toutesLesFamilles[0]['role'];
}
$currentFamilleId = $_SESSION['famille_id'] ?? null;

// 3. Récupérer les membres de la famille ACTIVE seulement
$listeMembres = [];
if ($currentFamilleId) {
    $listeMembres = $familleDao->getMembres($currentFamilleId);
}

$view = new View();
$view->assign('user', $user);
$view->assign('familles', $toutesLesFamilles); // Nouvelle variable pour la vue
$view->assign('currentFamilleId', $currentFamilleId); // Nouvelle variable pour la vue
$view->assign('membres', $listeMembres);
$view->assign('message', $message);
$view->display('account.view.php');
?>
<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/UtilisateurDAO.php');
require_once(__DIR__ . '/../model/FDAO.php');
require_once(__DIR__ . '/../model/InvitationDAO.php');
require_once(__DIR__ . '/../model/BudgetDAO.php');
require_once(__DIR__ . '/../model/Budget.class.php');
require_once(__DIR__ . '/../framework/Mailer.php');

// 1. Vérification connexion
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

// Helper pour vérifier le rôle admin dans la session actuelle
$isAdmin = (isset($_SESSION['role_famille']) && $_SESSION['role_famille'] === 'ADMIN');

// --- TRAITEMENT DES ACTIONS (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // ----------------------------------------------------------------
    // ACTION 1 : INVITATION (Sécurisée : Réservée aux ADMINS)
    // ----------------------------------------------------------------
    if ($_POST['action'] === 'invite') {
        if (!$isAdmin) {
             $message = "Refusé : Vous devez être administrateur pour inviter des membres.";
        } else {
            $emailInvite = $_POST['email_invite'] ?? '';
            $roleInvite = $_POST['role_invite'] ?? 'AIDANT';
            $familleIdActive = $_SESSION['famille_id'] ?? null;

            if ($familleIdActive) {
                // Etape 1 : On nettoie d'abord toute invitation précédente pour cet email dans cette famille
                // Cela évite l'erreur "Invitation déjà en cours"
                $invitationDao->deleteByEmailAndFamille($emailInvite, $familleIdActive);

                // Génération code unique
                $codeInvit = "INV-" . strtoupper(substr(uniqid(), -5));

                // Etape 2 : On crée la nouvelle invitation
                if ($invitationDao->create($emailInvite, $familleIdActive, $roleInvite, $codeInvit)) {
                    if (Mailer::envoyerInvitation($emailInvite, $codeInvit, $roleInvite)) {
                        $message = "Invitation envoyée avec succès à $emailInvite !";
                    } else {
                        $message = "Invitation créée, mais l'envoi de l'email a échoué.";
                    }
                } else {
                    // Si ça échoue encore ici, c'est probablement un problème technique SQL grave
                    $message = "Erreur technique : Impossible de créer l'invitation.";
                }
            } else {
                $message = "Erreur : Aucune famille active sélectionnée.";
            }
        }
    }

    // ----------------------------------------------------------------
    // ACTION 2 : SUPPRESSION COMPTE (Tous utilisateurs)
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'supprimer_compte') {
        // Attention : Idéalement, il faut aussi vérifier s'il est le seul admin d'une famille...
        if ($userDao->delete($userId)) {
            session_destroy();
            header("Location: ../index.php"); 
            exit();
        } else {
            $message = "Erreur technique lors de la suppression du compte.";
        }
    }

    // ----------------------------------------------------------------
    // ACTION 3 : MODIFICATION PROFIL (Tous utilisateurs)
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'modifier_infos') {
        $nouveauNom = $_POST['new_nom'] ?? '';
        $nouveauPrenom = $_POST['new_prenom'] ?? '';

        if (!empty($nouveauNom) && !empty($nouveauPrenom)) {
            if ($userDao->updateInfo($userId, $nouveauNom, $nouveauPrenom)) {
                $message = "Vos informations ont été mises à jour.";
                $_SESSION['user_nom'] = $nouveauNom; // Mise à jour session
            } else {
                $message = "Erreur lors de la mise à jour des informations.";
            }
        } else {
            $message = "Veuillez remplir tous les champs.";
        }
    }

    // ----------------------------------------------------------------
    // ACTION 4 : CRÉATION NOUVELLE FAMILLE (Sécurisée : Réservée aux ADMINS)
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'creer_famille') {
        // Seul un utilisateur ayant déjà un rôle ADMIN (dans sa famille actuelle) peut en créer une nouvelle
        if (!$isAdmin) {
             $message = "Refusé : Action réservée aux administrateurs.";
        } else {
            $nomNouvelleFamille = trim($_POST['nom_famille'] ?? '');

            if (!empty($nomNouvelleFamille)) {
                try {
                    $currentUserObj = $userDao->getById($userId); 
                    $nouvelleFamille = new Famille($currentUserObj, $nomNouvelleFamille);
                    
                    // 1. Sauvegarde Famille
                    if ($familleDao->save($nouvelleFamille)) {
                        // 2. Ajout de l'utilisateur comme ADMIN
                        $familleDao->addMember($currentUserObj, 'ADMIN', $nouvelleFamille);

                        // 3. Création Budget Initial (0€)
                        $nouveauBudget = new Budget(0);
                        $nouveauBudget->setFamilleId($nouvelleFamille->getId());
                        $budgetDao->save($nouveauBudget);

                        $message = "La famille '$nomNouvelleFamille' a été créée avec succès !";
                        
                        // Optionnel : Basculer directement sur la nouvelle famille
                        // $_SESSION['famille_id'] = $nouvelleFamille->getId();
                        // $_SESSION['role_famille'] = 'ADMIN';
                        // $_SESSION['famille_nom'] = $nouvelleFamille->getNom();
                    } else {
                        $message = "Erreur lors de l'enregistrement de la famille.";
                    }
                } catch (Exception $e) {
                    $message = "Erreur technique : " . $e->getMessage();
                }
            } else {
                $message = "Le nom de la famille ne peut pas être vide.";
            }
        }
    }

    // ----------------------------------------------------------------
    // ACTION 5 : CHANGER DE FAMILLE (Sécurisée : Vérification appartenance)
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'changer_famille') {
        $targetFamilleId = (int)($_POST['famille_id'] ?? 0);
        
        // SÉCURITÉ : On vérifie que l'utilisateur appartient bien à la famille demandée
        $mesFamilles = $familleDao->getToutesLesFamilles($userId);
        $found = false;
        
        foreach($mesFamilles as $f) {
            if ($f['famille_id'] == $targetFamilleId) {
                // Mise à jour de la SESSION avec le nouveau contexte
                $_SESSION['famille_id'] = $f['famille_id'];
                $_SESSION['famille_nom'] = $f['nom'];
                $_SESSION['role_famille'] = $f['role']; // Le rôle change en fonction de la famille !
                $found = true;
                break;
            }
        }

        if ($found) {
            // Rechargement propre pour afficher les données de la nouvelle famille
            header("Location: account.ctrl.php");
            exit();
        } else {
            // Tentative d'accès interdit
            $message = "Erreur de sécurité : Vous ne faites pas partie de cette famille.";
        }
    }
}

// --- PRÉPARATION DE L'AFFICHAGE (GET) ---

$user = $userDao->getById($userId);

// 1. Récupérer toutes les familles de l'utilisateur (pour la liste "Mes Familles")
$toutesLesFamilles = $familleDao->getToutesLesFamilles($userId);

// 2. Initialisation de la famille active si pas encore en session
if (!isset($_SESSION['famille_id']) && count($toutesLesFamilles) > 0) {
    // Par défaut, la première trouvée
    $_SESSION['famille_id'] = $toutesLesFamilles[0]['famille_id'];
    $_SESSION['famille_nom'] = $toutesLesFamilles[0]['nom'];
    $_SESSION['role_famille'] = $toutesLesFamilles[0]['role'];
}

$currentFamilleId = $_SESSION['famille_id'] ?? null;

// 3. Récupérer les membres de la famille ACTIVE
$listeMembres = [];
if ($currentFamilleId) {
    $listeMembres = $familleDao->getMembres($currentFamilleId);
}

// 4. Envoi à la vue
$view = new View();
$view->assign('user', $user);
$view->assign('familles', $toutesLesFamilles);     // Liste des familles
$view->assign('currentFamilleId', $currentFamilleId); // ID actif
$view->assign('membres', $listeMembres);           // Membres de la famille active
$view->assign('message', $message);
$view->display('account.view.php');
?>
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

// Helper pour vérifier le rôle admin dans la SESSION ACTUELLE
$isAdminSession = (isset($_SESSION['role_famille']) && $_SESSION['role_famille'] === 'ADMIN');

// --- TRAITEMENT DES ACTIONS (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // ----------------------------------------------------------------
    // ACTION : SUPPRESSION DE COMPTE
    // ----------------------------------------------------------------
    if ($_POST['action'] === 'supprimer_compte') {
        try {
            // Supprimer d'abord les données liées à l'utilisateur
            $success = $userDao->delete($userId);
            
            if ($success) {
                // Déconnexion et redirection
                session_destroy();
                header('Location: /view/login.view.php?compte_supprime=1');
                exit();
            } else {
                $_SESSION['feedback'] = ["Une erreur est survenue lors de la suppression du compte.", "error"];
            }
        } catch (Exception $e) {
            error_log("Erreur suppression compte: " . $e->getMessage());
            $_SESSION['feedback'] = ["Une erreur est survenue lors de la suppression du compte.", "error"];
        }
    }

    // ----------------------------------------------------------------
    // ACTION 1 : INVITATION (SECURISÉE)
    // ----------------------------------------------------------------
    if ($_POST['action'] === 'invite') {
        if (!$isAdminSession) {
            $_SESSION['feedback'] = ["Erreur : Vous devez être administrateur pour inviter des membres.", "error"];
        } else {
            $emailInvite = trim($_POST['email_invite'] ?? ''); // On nettoie les espaces
            $roleInvite = $_POST['role_invite'] ?? 'AIDANT';
            $familleIdActive = $_SESSION['famille_id'] ?? null;

            if ($familleIdActive && !empty($emailInvite)) {
                
                // 1. Récupérer l'email de celui qui invite (l'utilisateur connecté)
                $currentUserObj = $userDao->getById($userId);
                $myEmail = $currentUserObj ? $currentUserObj->getEmail() : '';

                // 2. Récupérer les membres actuels de la famille
                $membresActuels = $familleDao->getMembres($familleIdActive);
                
                $estDejaMembre = false;
                $ilYADejaUnAide = false; // Variable pour vérifier l'unicité de l'aidé

                foreach ($membresActuels as $membre) {
                    // Vérification doublon email
                    if (strtolower($membre['email']) === strtolower($emailInvite)) {
                        $estDejaMembre = true;
                    }
                    // Vérification présence d'un aidé existant
                    if ($membre['role'] === 'AIDE') {
                        $ilYADejaUnAide = true;
                    }
                }

                // --- VÉRIFICATIONS ---
                if (strtolower($emailInvite) === strtolower($myEmail)) {
                    // Cas : On essaie de s'inviter soi-même
                    $_SESSION['feedback'] = ["Erreur : Vous ne pouvez pas vous inviter vous-même.", "error"];
                } elseif ($estDejaMembre) {
                    // Cas : L'email est déjà dans CETTE famille
                    $_SESSION['feedback'] = ["Erreur : Cet utilisateur est déjà membre de cette famille.", "error"];
                } else {
                    // --- TRAITEMENT NORMAL ---
                    // On supprime une éventuelle ancienne invitation en attente pour éviter les doublons d'invitation
                    $invitationDao->deleteByEmailAndFamille($emailInvite, $familleIdActive);
                    
                    $codeInvit = "INV-" . strtoupper(substr(uniqid(), -5));

                    if ($invitationDao->create($emailInvite, $familleIdActive, $roleInvite, $codeInvit)) {
                        if (Mailer::envoyerInvitation($emailInvite, $codeInvit, $roleInvite)) {
                            $_SESSION['feedback'] = ["Invitation envoyée avec succès à $emailInvite !", "success"];
                            
                        } else {
                            $_SESSION['feedback'] = ["Erreur : Invitation créée, mais l'envoi de l'email a échoué.", "error"];
                        }
                    } else {
                        $_SESSION['feedback'] = ["Erreur technique : Impossible de créer l'invitation.", "error"];
                    }
                }
            } else {
                $_SESSION['feedback'] = ["Erreur : Email invalide ou aucune famille active.", "error"];
            }
        }
    }

    // ----------------------------------------------------------------
    // ACTION 2 : SUPPRESSION COMPTE
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'supprimer_compte') {
        // Suppression de compte déplacée vers le haut
    }

    // ----------------------------------------------------------------
    // ACTION 3 : MODIFICATION PROFIL
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'modifier_infos') {
        $nouveauNom = $_POST['new_nom'] ?? '';
        $nouveauPrenom = $_POST['new_prenom'] ?? '';

        if (!empty($nouveauNom) && !empty($nouveauPrenom)) {
            if ($userDao->updateInfo($userId, $nouveauNom, $nouveauPrenom)) {
                $_SESSION['feedback'] = ["Vos informations ont été mises à jour.", "success"];
                $_SESSION['user_nom'] = $nouveauNom; 
            } else {
                $_SESSION['feedback'] = ["Erreur lors de la mise à jour des informations.", "error"];
            }
        } else {
            $_SESSION['feedback'] = ["Veuillez remplir tous les champs.", "error"];
        }
    }

    // ----------------------------------------------------------------
    // ACTION 4 : CRÉATION NOUVELLE FAMILLE (AVEC VERIFICATION NOM)
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'creer_famille') {
        if (!$isAdminSession) {
            $_SESSION['feedback'] = ["Erreur : Action réservée aux administrateurs.", "error"];
        } else {
            $nomNouvelleFamille = trim($_POST['nom_famille'] ?? '');

            if (!empty($nomNouvelleFamille)) {
                
                // --- VERIFICATION DOUBLON DE NOM ---
                $mesFamilles = $familleDao->getToutesLesFamilles($userId);
                $existeDeja = false;
                foreach($mesFamilles as $f) {
                    if (strcasecmp($f['nom'], $nomNouvelleFamille) === 0) { // Insensible à la casse
                        $existeDeja = true;
                        break;
                    }
                }

                if ($existeDeja) {
                    $_SESSION['feedback'] = ["Erreur : Vous appartenez déjà à une famille nommée '$nomNouvelleFamille'.", "error"];
                } else {
                    // Création autorisée
                    try {
                        $currentUserObj = $userDao->getById($userId); 
                        $nouvelleFamille = new Famille($currentUserObj, $nomNouvelleFamille);
                        
                        if ($familleDao->save($nouvelleFamille)) {
                            $familleDao->addMember($currentUserObj, 'ADMIN', $nouvelleFamille);
                            
                            $newId = $nouvelleFamille->getId();
                            
                            // Création budget
                            $nouveauBudget = new Budget(0);
                            $nouveauBudget->setFamilleId($newId);
                            $budgetDao->save($nouveauBudget);

                            // Bascule automatique
                            $_SESSION['famille_id'] = $newId;
                            $_SESSION['role_famille'] = 'ADMIN';
                            $_SESSION['famille_nom'] = $nomNouvelleFamille;
                            
                            session_write_close();
                            header("Location: account.ctrl.php?msg=created");
                            exit();
                        } else {
                            $_SESSION['feedback'] = ["Erreur lors de l'enregistrement.", "error"];
                        }
                    } catch (Exception $e) {
                        $_SESSION['feedback'] = ["Erreur technique : " . $e->getMessage(), "error"];
                    }
                }
            } else {
                $_SESSION['feedback'] = ["Erreur : Le nom de la famille ne peut pas être vide.", "error"];
            }
        }
    }

    // ----------------------------------------------------------------
    // ACTION 5 : CHANGER DE FAMILLE
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'changer_famille') {
        $targetFamilleId = (int)($_POST['famille_id'] ?? 0);
        $mesFamilles = $familleDao->getToutesLesFamilles($userId);
        $found = false;
        
        foreach($mesFamilles as $f) {
            if ($f['famille_id'] == $targetFamilleId) {
                $_SESSION['famille_id'] = $f['famille_id'];
                $_SESSION['famille_nom'] = $f['nom'];
                $_SESSION['role_famille'] = $f['role']; 
                $found = true;
                break;
            }
        }

        if ($found) {
            session_write_close();
            header("Location: account.ctrl.php");
            exit();
        } else {
            $_SESSION['feedback'] = ["Erreur : Vous ne faites pas partie de cette famille.", "error"];
        }
    }

    // ----------------------------------------------------------------
    // ACTION 6 : RENOMMER UNE FAMILLE
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'renommer_famille') {
        $targetId = (int)$_POST['famille_id'];
        $newName = trim($_POST['nouveau_nom']);

        // Vérification de sécurité : Est-on Admin DE CETTE FAMILLE ?
        $mesFamilles = $familleDao->getToutesLesFamilles($userId);
        $isAuthorized = false;
        foreach($mesFamilles as $f) {
            if ($f['famille_id'] == $targetId && $f['role'] === 'ADMIN') {
                $isAuthorized = true;
                break;
            }
        }

        if ($isAuthorized && !empty($newName)) {
            // Mise à jour en base
            $dummyUser = new Utilisateur("", "", "", ""); // user bidon car non utilisé par update
            $familleToUpdate = new Famille($dummyUser, $newName);
            $familleToUpdate->setId($targetId);

            if ($familleDao->update($familleToUpdate)) {
                $_SESSION['feedback'] = ["Famille renommée avec succès.", "success"];
                // Si c'était la famille active, on met à jour la session
                if (isset($_SESSION['famille_id']) && $_SESSION['famille_id'] == $targetId) {
                    $_SESSION['famille_nom'] = $newName;
                }
            } else {
                $_SESSION['feedback'] = ["Erreur lors du renommage.", "error"];
            }
        } else {
            $_SESSION['feedback'] = ["Erreur : Modification refusée (Droits insuffisants ou nom vide).", "error"];
        }
    }

    // ----------------------------------------------------------------
    // ACTION 7 : SUPPRIMER UNE FAMILLE
    // ----------------------------------------------------------------
    elseif ($_POST['action'] === 'supprimer_famille') {
        $targetId = (int)$_POST['famille_id'];

        // Vérification Admin spécifique à la famille visée
        $mesFamilles = $familleDao->getToutesLesFamilles($userId);
        $isAuthorized = false;
        foreach($mesFamilles as $f) {
            if ($f['famille_id'] == $targetId && $f['role'] === 'ADMIN') {
                $isAuthorized = true;
                break;
            }
        }

        if ($isAuthorized) {
            // Suppression en base
            if ($familleDao->delete($targetId)) {
                $_SESSION['feedback'] = ["Famille supprimée définitivement avec succès !", "success"];
                
                // Si on a supprimé la famille active, il faut basculer sur une autre ou vider la session
                if (isset($_SESSION['famille_id']) && $_SESSION['famille_id'] == $targetId) {
                    // On cherche une autre famille
                    $mesFamillesRestantes = $familleDao->getToutesLesFamilles($userId);
                    
                    if (count($mesFamillesRestantes) > 0) {
                        // On prend la première dispo
                        $next = $mesFamillesRestantes[0];
                        $_SESSION['famille_id'] = $next['famille_id'];
                        $_SESSION['famille_nom'] = $next['nom'];
                        $_SESSION['role_famille'] = $next['role'];
                    } else {
                        // Plus aucune famille
                        unset($_SESSION['famille_id']);
                        unset($_SESSION['famille_nom']);
                        unset($_SESSION['role_famille']);
                    }
                    session_write_close();
                    header("Location: account.ctrl.php?msg=deleted");
                    exit();
                }
            } else {
                $_SESSION['feedback'] = ["Erreur : Impossible de supprimer la famille (peut-être contient-elle encore des données liées ?).", "error"];
            }
        } else {
            $_SESSION['feedback'] = ["Erreur : Vous n'êtes pas administrateur de cette famille.", "error"];
        }
    }
}

// --- PRÉPARATION AFFICHAGE ---

$user = $userDao->getById($userId);
$toutesLesFamilles = $familleDao->getToutesLesFamilles($userId);

// Initialisation par défaut si nécessaire
$sessionFamilleId = $_SESSION['famille_id'] ?? 0;
$familleExiste = false;
foreach($toutesLesFamilles as $f) {
    if ($f['famille_id'] == $sessionFamilleId) {
        $familleExiste = true;
        break;
    }
}

if ((!isset($_SESSION['famille_id']) || !$familleExiste) && count($toutesLesFamilles) > 0) {
    $lastId = 0; $lastFam = null;
    foreach($toutesLesFamilles as $f) {
        if ($f['famille_id'] > $lastId) { $lastId = $f['famille_id']; $lastFam = $f; }
    }
    $_SESSION['famille_id'] = $lastFam['famille_id'];
    $_SESSION['famille_nom'] = $lastFam['nom'];
    $_SESSION['role_famille'] = $lastFam['role'];
}

$currentFamilleId = $_SESSION['famille_id'] ?? null;
$listeMembres = [];
if ($currentFamilleId) {
    $listeMembres = $familleDao->getMembres($currentFamilleId);
}

$view = new View();
$view->assign('user', $user);
$view->assign('familles', $toutesLesFamilles);
$view->assign('currentFamilleId', $currentFamilleId);
$view->assign('membres', $listeMembres);
$view->display('account.view.php');
?>
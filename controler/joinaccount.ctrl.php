<?php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/FamilleDAO.php");
require_once(__DIR__."/../model/InvitationDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/Role.enum.php"); 

$view = new View();
$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$invitationDao = new InvitationDAO();
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code_invitation'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $mailSaisi = $_POST['mail'] ?? ''; // L'email saisi par l'utilisateur
    $mdp = $_POST['mdp'] ?? '';

    // 1. Vérif du code
    $invit = $invitationDao->getByCode($code);

    if ($invit) {
        // 2. SÉCURITÉ : On vérifie que l'email saisi est bien celui invité
        if (strtolower(trim($invit['email'])) === strtolower(trim($mailSaisi))) {
            
            if ($userDao->getByEmail($mailSaisi) === null) {
                // 3. Création
                $newUser = new Utilisateur($nom, $prenom, $mailSaisi, $mdp);
                $newUser->hacherEtFixerMotDePasse($mdp);
                
                if ($userDao->save($newUser, "INVIT")) {
                    $userDao->verifierEtActiver($mailSaisi, "INVIT");
                    
                    // 4. Ajout Famille
                    $famille = $familleDao->findFamilleById($invit['famille_id']);
                    
                    // Mapping Rôle
                    $roleStr = $invit['role_prevu'];
                    $roleEnum = match($roleStr) {
                        'AIDANT' => Role::AIDANT,
                        'PROFESSIONNEL', 'PRO' => Role::PRO,
                        'AIDE' => Role::AIDE,
                        default => Role::MEMBRE
                    };

                    $familleDao->addMember($newUser, $roleEnum, $famille);
                    $invitationDao->delete($invit['invitation_id']);
                    
                    $_SESSION['user_id'] = $newUser->getId();
                    $_SESSION['user_nom'] = $newUser->getNom();
                    header("Location: home.ctrl.php");
                    exit();

                } else {
                    $feedback = "Erreur lors de la création du compte.";
                }
            } else {
                $feedback = "Un compte existe déjà avec cet email.";
            }
        } else {
            $feedback = "L'adresse email ne correspond pas à celle de l'invitation.";
        }
    } else {
        $feedback = "Code invalide.";
    }
}

$view->assign('feedback', $feedback);
$view->display("joinaccount.view.php");
?>
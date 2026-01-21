<?php
session_start();
require_once(__DIR__."/../framework/view.class.php");
require_once(__DIR__."/../model/UtilisateurDAO.php");
require_once(__DIR__."/../model/FDAO.php");
require_once(__DIR__."/../model/InvitationDAO.php");
require_once(__DIR__."/../model/Utilisateur.class.php");
require_once(__DIR__."/../model/Role.enum.php"); 

$view = new View();
$userDao = new UtilisateurDAO();
$familleDao = new FamilleDAO();
$invitationDao = new InvitationDAO();
$feedback = "";

// 1. Initialisation pour éviter les erreurs "undefined index"
$saisie = [
    'code_invitation' => '',
    'nom' => '',
    'prenom' => '',
    'mail' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code_invitation'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $mailSaisi = $_POST['mail'] ?? ''; 
    $mdp = $_POST['mdp'] ?? '';

    // 2. Sauvegarde de la saisie (sauf le mot de passe)
    $saisie = [
        'code_invitation' => $code,
        'nom' => $nom,
        'prenom' => $prenom,
        'mail' => $mailSaisi
    ];

    // 3. Vérif du code
    $invit = $invitationDao->getByCode($code);

    if ($invit) {
        // SÉCURITÉ : On vérifie que l'email saisi est bien celui invité
        if (strtolower(trim($invit['email'])) === strtolower(trim($mailSaisi))) {
            
            if ($userDao->getByEmail($mailSaisi) === null) {
                // Création
                $newUser = new Utilisateur($nom, $prenom, $mailSaisi, $mdp);
                $newUser->hacherEtFixerMotDePasse($mdp);
                
                if ($userDao->save($newUser, "INVIT")) {
                    $userDao->verifierEtActiver($mailSaisi, "INVIT");
                    
                    // Ajout Famille
                    $famille = $familleDao->findFamilleById($invit['famille_id']);
                    
                    // Mapping Rôle (si nécessaire, sinon gardez votre logique existante)
                    // Note: Assurez-vous que votre Enum Role est bien inclus ou utilisez des strings
                    $roleStr = $invit['role_prevu'];
                    $roleEnum = match($roleStr) {
                        'AIDANT' => Role::AIDANT,
                        'AIDE'   => Role::AIDE,
                        'ADMIN'  => Role::ADMIN,
                        default  => Role::AUTRE 
                    };

                    $familleDao->addMember($newUser, $roleEnum, $famille);
                    $invitationDao->delete($invit['invitation_id']);
                    
                    $_SESSION['user_id'] = $newUser->getId();
                    $_SESSION['user_nom'] = $newUser->getNom();
                    
                    // Stocker le rôle en session
                    $_SESSION['role'] = $roleStr;
                    
                    // Redirection en fonction du rôle
                    if ($roleStr === 'AUTRE') {
                        header("Location: ajout_depense_solo.ctrl.php");
                    } else {
                        header("Location: home.ctrl.php");
                    }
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
$view->assign('saisie', $saisie); // Envoi des données saisies à la vue
$view->display("joinaccount.view.php");
?>
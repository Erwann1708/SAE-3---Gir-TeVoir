<?php
session_start();
// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//trim() supprime les espaces inutiles
$prenom      = trim($_POST['prenom'] ?? '');
$nom         = trim($_POST['nom'] ?? '');
$email       = trim($_POST['email'] ?? '');
$motif       = trim($_POST['motif'] ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($prenom) || empty($nom) || empty($email) || empty($motif) || empty($description)) {
    $erreur = "Veuillez remplir tous les champs obligatoires.";
    include("../view/contact.view.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreur = "Adresse email invalide.";
    include("../view/contact.view.php");
    exit;
}
/*
$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2; // DEBUG COMPLET
    $mail->Debugoutput = 'html';


    // --- Configuration du Serveur SMTP ---
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'gir.et.tevoir@gmail.com';
    $mail->Password   = 'bxhrivqjvxqutgah'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // --- Destinataires ---
    $mail->setFrom('gir.et.tevoir@gmail.com', 'Mon Projet Docker');
    $mail->addAddress('gir.et.tevoir@gmail.com', 'Utilisateur Test');
    
    // --- Envoyeur ---
    $mail->addReplyTo($email, "$prenom $nom");


    // --- Contenu ---
    $mail->isHTML(true);
    $mail->Subject = '📩 SUPPORT - '.$motif;
    $message = "
        <h1> Nouveau message depuis le formulaire de contact </h1>

        <p><strong>
        Nom : $prenom $nom
        Email : $email
        Motif : $motif
        </strong></p>

        <p>Message :
        $description
        </p>
        ";
    $mail->Body    = $message;
    $mail->AltBody = $message;
    
    var_dump($mail->Username);
var_dump($mail->Password);

    $mail->send();
    $_SESSION['feedback'] = ["Mail envoyé avec succès", "succes"];
    header("Location: home.ctrl.php");
    exit;
} catch (Exception $e) {
    $_SESSION['feedback'] = ["Erreur lors de l'envoi du message. Veuillez réessayer plus tard.", "error"];
}*/

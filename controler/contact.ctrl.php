<?php
session_start();
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclusion du framework
include_once(__DIR__."/../framework/view.class.php");

$view = new View();

if (isset($_POST['submit'])) {

    /*echo "<pre>DEBUG POST :\n";
    var_dump($_POST);
    echo "</pre>";
    */
    $prenom      = trim($_POST['prenom'] ?? '');
    $nom         = trim($_POST['nom'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $motif       = trim($_POST['motif'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation des champs
    if (empty($prenom) || empty($nom) || empty($email) || empty($motif) || empty($description)) {
        //$erreur = "Veuillez remplir tous les champs obligatoires.";
        $view->display("contact.view.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        //$erreur = "Adresse email invalide.";
        //var_dump($erreur);
        $view->display("contact.view.php");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        /*
        $mail->SMTPDebug = 2; // DEBUG complet
        $mail->Debugoutput = 'html';*/

        // --- Configuration SMTP ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'gir.et.tevoir@gmail.com';
        $mail->Password   = 'enzdplrzpmhamaol';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // --- Expéditeur et destinataire ---
        $mail->setFrom('gir.et.tevoir@gmail.com', 'GIR & Te Voir');
        $mail->addAddress('gir.et.tevoir@gmail.com', 'Utilisateur Test');
        $mail->addReplyTo($email, "$prenom $nom");

        // --- Contenu ---
        $mail->isHTML(true);
        $mail->Subject = '!SUPPORT - ' . $motif;
        $mail->Body    = "
            <h1>Nouveau message depuis le formulaire de contact</h1>
            <p><strong>Nom :</strong> $prenom $nom<br>
            <strong>Email :</strong> $email<br>
            <strong>Motif :</strong> $motif</p>
            <p><strong>Message :</strong><br>$description</p>
        ";
        $mail->AltBody = "Nom: $prenom $nom\nEmail: $email\nMotif: $motif\nMessage: $description";

        // Envoi du mail
        if ($mail->send()) {
            $_SESSION['feedback'] = ["Mail envoyé avec succès", "success"];
            header("Location: home.ctrl.php");
            exit;
        } else {
            $_SESSION['feedback'] = ["Erreur lors de l'envoi du mail ","error"];
        }

    } catch (Exception $e) {
        $_SESSION['feedback']= ["Erreur lors de l'envoi du mail",'error'];
            header("Location: contact.ctrl.php");
    exit;  
    }
    header("Location: contact.ctrl.php");
    exit;

} else {
    //echo "<p>Formulaire non soumis.</p>";
    $view->display("contact.view.php");
}
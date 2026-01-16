<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include_once(__DIR__."/../framework/view.class.php");

$view = new View();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $prenom      = trim($_POST['prenom'] ?? '');
    $nom         = trim($_POST['nom'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $motif       = trim($_POST['motif'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($prenom) || empty($nom) || empty($email) || empty($motif) || empty($description)) {
        $_SESSION['feedback'] = ["Veuillez remplir tous les champs obligatoires", "error"];
        header("Location: contact.ctrl.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['feedback'] = ["Adresse email invalide", "error"];
        header("Location: contact.ctrl.php");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'gir.et.tevoir@gmail.com';
        $mail->Password   = 'enzdplrzpmhamaol';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('gir.et.tevoir@gmail.com', 'GIR & Te Voir');
        $mail->addAddress('gir.et.tevoir@gmail.com');
        $mail->addReplyTo($email, "$prenom $nom");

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

        $mail->send();
        $_SESSION['feedback'] = ["Mail envoyé avec succès", "success"];

    } catch (Exception $e) {
        $_SESSION['feedback'] = ["Erreur lors de l'envoi du mail : ".$mail->ErrorInfo, "error"];
    }

    // 🔹 Redirection POST → GET (PRG pattern)
    header("Location: contact.ctrl.php");
    exit;
}

// Affichage de la vue (GET)
$view->display("contact.view.php");

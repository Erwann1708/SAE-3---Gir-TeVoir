<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // --- Configuration Serveur (Inchangée) ---
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'gir.et.tevoir@gmail.com';
    $mail->Password   = 'vckdssewnftgimar'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // --- Expéditeur et Destinataire ---
    // Utiliser un nom d'expéditeur clair aide à la réputation
    $mail->setFrom('gir.et.tevoir@gmail.com', 'Support Gir et Tevoir');
    $mail->addAddress('erwanndeshayesmenut@gmail.com', 'Erwann');

    // --- Contenu du Mail ---
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8'; // Définit l'encodage pour éviter les caractères bizarres

    // 1. Sujet : Évitez le mot "Test" seul. Soyez plus descriptif.
    $mail->Subject = 'Confirmation de configuration de votre serveur Docker';

    // 2. Corps HTML : Un message structuré avec un peu plus de contenu
    $mail->Body    = "
        <html>
        <head><title>Notification de Système</title></head>
        <body>
            <h2>Bonjour Erwann,</h2>
            <p>Ceci est une notification automatique confirmant que la configuration de <b>PHPMailer</b> sur votre environnement Docker est opérationnelle.</p>
            <p>Le système a réussi à s'authentifier auprès des serveurs SMTP de Google avec succès.</p>
            <br>
            <p>Cordialement,<br>L'équipe technique Gir & Tevoir</p>
        </body>
        </html>";

    // 3. AltBody : TRÈS IMPORTANT. C'est la version texte brut pour les serveurs.
    // Un mail HTML sans version texte est souvent considéré comme du spam.
    $mail->AltBody = "Bonjour Erwann,\n\nCeci est une notification confirmant que PHPMailer fonctionne sur votre Docker.\n\nCordialement,\nL'équipe technique.";

    $mail->send();
    echo 'Message envoyé avec succès !';
} catch (Exception $e) {
    echo "Erreur Mailer: {$mail->ErrorInfo}";
}
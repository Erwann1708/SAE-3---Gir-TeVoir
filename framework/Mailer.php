<?php
// framework/Mailer.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// On charge l'autoloader
require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {
    
    public static function envoyerCodeVerification(string $emailDestinataire, string $prenom, string $code): bool {
        $mail = new PHPMailer(true);

        try {
            // --- Configuration Serveur ---
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'gir.et.tevoir@gmail.com';
            $mail->Password   = 'vckdssewnftgimar'; // Votre mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            // Options SSL (nécessaires pour certains environnements locaux/Docker)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // --- Expéditeur et Destinataire ---
            $mail->setFrom('gir.et.tevoir@gmail.com', 'GIR & Te Voir');
            $mail->addAddress($emailDestinataire, $prenom);

            // --- Contenu ---
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Activez votre compte GIR & Te Voir';
            
            $mail->Body    = "
                <html>
                <body>
                    <h2>Bienvenue $prenom !</h2>
                    <p>Votre code de validation est :</p>
                    <h1 style='color:#6c5ce7;'>$code</h1>
                    <p>Ce code est nécessaire pour activer votre compte.</p>
                </body>
                </html>
            ";
            $mail->AltBody = "Bienvenue $prenom. Votre code de validation est : $code";

            $mail->send();
            return true;

        } catch (Exception $e) {
            //debugging
            error_log("Erreur Mailer: {$mail->ErrorInfo}");
            return false;
        }
    }
}
?>
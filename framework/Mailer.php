<?php
// framework/Mailer.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {

    // On intègre la protection anti-ban (20 mails / heure)
    private static function checkQuota(): bool {
        $fichier_log = __DIR__ . '/email_quota.log'; // Fichier stocké dans le même dossier
        $limite = 20; 
        $duree = 3600;
        $maintenant = time();
        $historique = [];

        if (file_exists($fichier_log)) {
            $lignes = file($fichier_log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lignes as $timestamp) {
                if ($timestamp > ($maintenant - $duree)) $historique[] = $timestamp;
            }
        }

        if (count($historique) >= $limite) return false;

        $historique[] = $maintenant;
        file_put_contents($fichier_log, implode("\n", $historique), LOCK_EX);
        return true;
    }
    
    public static function envoyerCodeVerification(string $emailDestinataire, string $prenom, string $code): bool {
        
        // 1. Vérification du quota avant même d'essayer
        if (!self::checkQuota()) {
            error_log("MAILER : Quota dépassé. Email non envoyé à $emailDestinataire");
            return false; // On retourne false sans faire planter le site
        }

        $mail = new PHPMailer(true);

        try {
            // --- Configuration Serveur ---
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'girtevoir@gmail.com'; // Ton vrai login
            $mail->Password   = 'tzynogaliyiobayu'; // Mets le nouveau ici !
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            // Options SSL (Garde ça en local/WAMP, enlève-le si tu passes en production sur un vrai serveur)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // --- Expéditeur ---
            // IMPORTANT : Mets la même chose que Username pour éviter le spam
            $mail->setFrom('girtevoir@gmail.com', 'GIR & Te Voir'); 
            
            $mail->addAddress($emailDestinataire, $prenom);

            // --- Contenu ---
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Activez votre compte GIR & Te Voir';
            
            // Astuce : J'ai ajouté un style pour le bouton/code
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; color: #333;'>
                    <h2>Bienvenue $prenom !</h2>
                    <p>Voici votre code de validation :</p>
                    <div style='background: #f4f4f4; padding: 20px; text-align: center; border-radius: 5px;'>
                        <h1 style='color:#6c5ce7; margin: 0; letter-spacing: 5px;'>$code</h1>
                    </div>
                    <p><small>Ce code expire dans 15 minutes.</small></p>
                </div>
            ";
            $mail->AltBody = "Bienvenue $prenom. Code : $code";

            $mail->send();
            
            // Petite pause de sécurité pour Google
            sleep(1); 
            
            return true;

        } catch (Exception $e) {
            // Ne jamais utiliser die() ou var_dump() en prod.
            // On enregistre l'erreur dans un fichier journal du serveur
            error_log("MAILER ERREUR : " . $mail->ErrorInfo);
            return false;
        }
    }
}
?>
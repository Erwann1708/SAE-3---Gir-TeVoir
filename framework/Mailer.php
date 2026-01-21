<?php
//Mailer.php : Classe pour l'envoi d'emails via PHPMailer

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
    
    /**
     * Envoie un email de vérification avec un code lorsque l'utilisateur se crée un compte.
     * @param string $emailDestinataire L'email du destinataire.
     * @param string $prenom Le prénom du destinataire.
     * @param string $code Le code de vérification.
     * @return bool Succès ou échec de l'envoi.
     */
    public static function envoyerCodeVerification(string $emailDestinataire, string $prenom, string $code): bool {
        
        //Vérification du quota d'envoi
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
            $mail->Username   = 'gir.et.tevoir@gmail.com';
            $mail->Password   = 'enzdplrzpmhamaol';     //Mot de passe d'application google
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            // Options SSL 
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // --- Expéditeur ---
            $mail->setFrom('gir.et.tevoir@gmail.com', 'GIR & Te Voir'); //Comtpe google GIR & Te Voir
            
            $mail->addAddress($emailDestinataire, $prenom);

            // --- Contenu ---
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Activez votre compte GIR & Te Voir';
            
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
            

            sleep(1); //securité anti-ban google : pause d'1 seconde entre chaque envoi
            
            return true;

        } catch (Exception $e) {
            //Erreur d'envoi
            error_log("MAILER ERREUR : " . $mail->ErrorInfo);
            return false;
        }
    }


    /**
     * Envoie une invitation par email avec un code d'invitation pour ajouter un membre à une famille existante
     * @param string $emailDestinataire L'email du destinataire.
     * @param string $code Le code d'invitation.
     * @param string $role Le rôle prévu pour l'invité.
     * @return bool Succès ou échec de l'envoi.
     */
    public static function envoyerInvitation(string $emailDestinataire, string $code, string $role): bool {
        $mail = new PHPMailer(true);

        try {
            // --- Configuration SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'gir.et.tevoir@gmail.com'; 
            $mail->Password   = 'enzdplrzpmhamaol';        //Mot de passe d'application google
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';
            
            // Options SSL 
             $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // --- Contenu de l'email ---
            $mail->setFrom('gir.et.tevoir@gmail.com', 'GIR & Te Voir');
            $mail->addAddress($emailDestinataire);

            $mail->isHTML(true);
            $mail->Subject = 'Invitation à rejoindre une famille - GIR & Te Voir';
            

            $mail->Body = "
                <html>
                <body style='font-family: sans-serif;'>
                    <h2>Bonjour,</h2>
                    <p>Vous avez été invité(e) à rejoindre une famille sur l'application <strong>GIR & Te Voir</strong>.</p>
                    <p>Votre rôle sera : <strong>$role</strong>.</p>
                    <p>Pour accepter l'invitation :</p>
                    <ol>
                        <li>Allez sur la page 'Rejoindre une famille' du site.</li>
                        <li>Entrez vos informations.</li>
                        <li>Utilisez ce code d'invitation unique :</li>
                    </ol>
                    <div style='background:#f0f0f0; padding:15px; text-align:center; font-size:24px; font-weight:bold; letter-spacing: 2px; border-radius:5px; margin: 20px 0;'>
                        $code
                    </div>
                    <p>A bientôt sur l'application !</p>
                </body>
                </html>
            ";
            
            $mail->AltBody = "Vous avez été invité sur GIR & Te Voir. Votre code d'invitation est : $code";

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Erreur Mail Invitation : " . $mail->ErrorInfo);
            return false;
        }
    }
}
?>
<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/Aide.class.php');
require_once(__DIR__ . '/Categorie.enum.php'); 

class AideDAO {

    public function getAidesSuivies(int $familleId): array {
        $sql = "SELECT a.aide_id, a.nom, a.description, a.lien, sa.statut 
                FROM suivi_aide sa
                JOIN aide a ON sa.aide_id = a.aide_id
                WHERE sa.famille_id = :familleId
                ORDER BY a.aide_id DESC";
        
        $dal = DAL::get();
        $stmt = $dal->prepare($sql);
        $stmt->execute([':familleId' => $familleId]);
        return $stmt->fetchAll();
    }

    public function suivreAide(string $nomAide, int $familleId): bool {
        $dal = DAL::get();
        
        // Dictionnaire des infos
        $infos = [
            'Aide au Répit' => [
                'desc' => "Le droit au répit permet aux aidants de bénéficier de temps de repos ou de soutien, en confiant temporairement leur proche à des professionnels ou en participant à des séjours adaptés. Défini par la loi ASV de 2015, il vise à prévenir l'épuisement de l'aidant.",
                'lien' => "https://www.monparcourshandicap.gouv.fr/actualite/aidants-quel-droit-au-repit-et-quelles-aides"
            ],
            'APA' => [
                'desc' => "Vous pouvez, sous conditions d'âge, de résidence et de perte d'autonomie, obtenir l'Apa. L'Apa sert à payer (en totalité ou en partie) soit les dépenses nécessaires pour rester à votre domicile (Apa à domicile), soit le tarif dépendance de l'établissement médico-social (exemple : Ehpad) où vous vivez (Apa en établissement). Nous vous présentons les informations à connaître.",
                'lien' => "https://www.service-public.gouv.fr/particuliers/vosdroits/F10009"
            ],
            'AJPA' => [
                'desc' => "L’allocation journalière du proche aidant (AJPA) indemnise le congé de proche aidant à hauteur de 66 jours. Elle s’adresse à toute personne qui souhaite réduire ou cesser son activité professionnelle pour s’occuper d’un proche en situation de handicap ou de perte d’autonomie. N'hésitez pas à vous renseigner auprès du point d'information local le plus proche.",
                'lien' => "https://www.pour-les-personnes-agees.gouv.fr/solutions-pour-les-aidants/soutien-financier/l-allocation-journaliere-du-proche-aidant-qu-est-ce-que-c-est"
            ],
            'ASH' => [
                'desc' => "Pour permettre à tous d’accéder à un établissement d’hébergement (EHPAD, résidence autonomie ou USLD), l’ASH (aide sociale à l’hébergement) peut être demandée auprès du conseil départemental par les personnes âgées ayant des ressources financières limitées.",
                'lien' => "https://www.service-public.fr/particuliers/vosdroits/F2444"
            ],
            'APL' => [
                'desc' => "Vous souhaitez obtenir une aide financière pour réduire le montant de votre loyer (ou redevance si vous êtes résident en établissement) ? Vous pouvez bénéficier de l'aide personnalisée au logement (APL) si vous respectez certaines conditions. L’APL est versée par la caisse d’allocations familiales (Caf) ou la mutualité sociale agricole (MSA) selon votre régime de sécurité sociale.",
                'lien' => "https://www.service-public.fr/particuliers/vosdroits/F12006"
            ],
            'Ma Prime Adapt\'' => [
                'desc' => "Une nouvelle aide unique est effective depuis le 1er janvier 2024 pour financer les travaux d’adaptation des logements : MaPrimeAdapt’. Sous conditions d’attribution, cette aide vise à simplifier les démarches et permettre aux personnes en situation de handicap ou en perte d’autonomie de rester vivre chez elle.",
                'lien' => "https://solidarites.gouv.fr/maprimeadapt-nouvelle-aide-pour-adapter-son-logement-la-perte-dautonomie"
            ],
            'Statut Proche Aidant' => [
                'desc' => "Reconnaissance officielle de votre rôle pour faciliter vos démarches administratives et ouvrir des droits (congés, retraite, etc.).",
                'lien' => "https://www.pour-les-personnes-agees.gouv.fr/solutions-pour-les-aidants/trouver-du-soutien/aidant-familial-proche-aidant-quelles-definitions-et-quelles-aides"
            ]
        ];

        // On récupère les infos ou on met du vide par défaut
        $description = $infos[$nomAide]['desc'] ?? "Aucune description disponible pour le moment.";
        $lien = $infos[$nomAide]['lien'] ?? "";

        try {
            $sqlBudget = "SELECT budget_id FROM budget WHERE famille_id = :familleId LIMIT 1";
            $stmt = $dal->prepare($sqlBudget);
            $stmt->execute([':familleId' => $familleId]);
            $res = $stmt->fetch();

            if ($res) {
                $budgetId = $res['budget_id'];
            } else {
                $dal->prepare("INSERT INTO budget (famille_id) VALUES (:id)")->execute([':id' => $familleId]);
                $budgetId = $dal->lastInsertId();
            }

            $sqlCheck = "SELECT aide_id FROM aide WHERE nom = :nom AND budget_id = :bid";
            $stmtCheck = $dal->prepare($sqlCheck);
            $stmtCheck->execute([':nom' => $nomAide, ':bid' => $budgetId]);
            $existing = $stmtCheck->fetch();

            if ($existing) {
                $aideId = $existing['aide_id'];
                
               
                $sqlUpdate = "UPDATE aide SET description = :desc, lien = :lien WHERE aide_id = :aid";
                $dal->prepare($sqlUpdate)->execute([':desc' => $description, ':lien' => $lien, ':aid' => $aideId]);

                $checkSuivi = $dal->prepare("SELECT 1 FROM suivi_aide WHERE aide_id = :aid AND famille_id = :fid");
                $checkSuivi->execute([':aid' => $aideId, ':fid' => $familleId]);
                if($checkSuivi->fetch()) return false;
            } else {
                
                $sqlInsert = "INSERT INTO aide (nom, budget_id, montant, description, lien) 
                              VALUES (:nom, :bid, 0, :desc, :lien)";
                $stmtInsert = $dal->prepare($sqlInsert);
                $stmtInsert->execute([
                    ':nom' => $nomAide, 
                    ':bid' => $budgetId,
                    ':desc' => $description,
                    ':lien' => $lien
                ]);
                $aideId = $dal->lastInsertId();
            }

            $sqlSuivi = "INSERT INTO suivi_aide (aide_id, famille_id, statut, fichier_ajoute) 
                         VALUES (:aid, :fid, 'EN_COURS', FALSE)";
            return $dal->prepare($sqlSuivi)->execute([':aid' => $aideId, ':fid' => $familleId]);

        } catch (PDOException $e) {
            return false;
        }
    }

    public function getByBudget(int $budgetId): array {
        $dal = DAL::get();
        $sql = "SELECT * FROM aide WHERE budget_id = :bid";
        
        try {
            $stmt = $dal->prepare($sql);
            $stmt->execute([':bid' => $budgetId]);
            $aides = [];
            
            while ($row = $stmt->fetch()) {
                //On force la catégorie AIDE
                $aide = new Aide(
                    $row['nom'], 
                    (float)$row['montant'], 
                    Categorie::AIDE 
                );
                
                // On définit l'ID
                $aide->setId((int)$row['aide_id']);
                
                $aides[] = $aide;
            }
            return $aides;
            
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
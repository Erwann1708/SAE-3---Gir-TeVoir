<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: question.view.php");
    exit;
}

// ============================================================
// RÉCUPÉRATION DES VARIABLES
// ============================================================
$q1_accompagne = $_POST['aidant1'] ?? 'non';
$q2_non_pro    = $_POST['sub-q1_1'] ?? 'non';
$q3_quotidien  = $_POST['sub-q1_2'] ?? 'non';

$fonction      = $_POST['fonction'] ?? 'non'; // Salarié/Fonctionnaire ?
$age           = isset($_POST['user_age']) ? intval($_POST['user_age']) : 0;
$pays          = $_POST['pays'] ?? '';
$nationalite   = $_POST['nationalite'] ?? '';
$titreSejour   = $_POST['rep-q3'] ?? 'non';
$logement      = $_POST['user_logement'] ?? '';
$gir           = isset($_POST['user_Gir']) ? intval($_POST['user_Gir']) : 0;
$frais         = $_POST['frais'] ?? 'non';

// Vérification Situation Régulière (Socle commun)
$isSituationReguliere = ($nationalite === 'France') || ($nationalite === 'autreNat' && $titreSejour === 'oui');

// ============================================================
// "PROCHE AIDANT"
// ============================================================
$isAidant = ($q1_accompagne === 'oui' && $q2_non_pro === 'oui' && $q3_quotidien === 'oui');

// ============================================================
// (APA / ASH)
// ============================================================

// --- APA ---
$eligibleLogementAPA  = in_array($logement, ['domPerso', 'proche', 'autonomie']);
$eligibleGirAPA       = ($gir >= 1 && $gir <= 4);

$isApaEligible = ($age >= 60 && $pays === 'France' && $isSituationReguliere && $eligibleLogementAPA && $eligibleGirAPA);

// --- ASH ---
$eligibleLogementASH     = in_array($logement, ['ephad', 'autonomie']);
$ressourcesInsuffisantes = ($frais === 'oui');
// Age ASH souvent 65 ans
$isAshEligible = ($age >= 65 && $pays === 'France' && $isSituationReguliere && $eligibleLogementASH && $ressourcesInsuffisantes);

// ============================================================
// AJPA, Prime Adapt, APL, Vacances
// ============================================================

// --- AJPA ---
// Conditions : Etre Aidant + Salarié/Fonctionnaire + GIR 1-4
$isAjpaEligible = ($isAidant && $fonction === 'oui' && $gir >= 1 && $gir <= 4);

// --- Ma Prime Adapt' ---
// Conditions : Age >= 70 (On se base sur l'âge renseigné dans le form)
$isPrimeAdaptEligible = ($age >= 70);

// --- APL (Aide Personnalisée au Logement) ---
// Conditions : France + Domicile ou Proche (On exclut EPHAD ici)
$eligibleLogementAPL = in_array($logement, ['domPerso', 'proche']);
$isAplEligible = ($pays === 'France' && $isSituationReguliere && $eligibleLogementAPL);

// --- Aides aux Vacances / Répit ---
// Conditions : Etre Aidant
$isVacancesEligible = $isAidant;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulateur - Résultats</title>
    <link rel="stylesheet" href="/SAE_3.01/view/design/questionstyle.css">
    <link rel="stylesheet" href="/SAE_3.01/view/design/resultstyle.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <div style="display:flex; align-items:center; gap:15px;">
            <div class="user-badge">
                <img src="https://via.placeholder.com/35/333333/ffffff?text=S" alt="Logo">
            </div>
        </div>
        <h1 class="header-logo">Simulateur</h1>
        <button class="menu-burger">
            <span></span><span></span><span></span>
        </button>
    </header>

    <div class="content-area">
        <div class="simulator-box">
            
            <div class="breadcrumb">
                <a href="#">Accueil</a> > <a href="question.view.php">Simulateur</a> > Résultats
            </div>

            <div class="form-container">
                
                <h2 class="form-title">Diagnostic de votre situation</h2>
                
                <div class="results-grid">
                    
                    <div class="aid-card <?php echo $isAidant ? 'eligible' : 'not-eligible'; ?>" style="border-left-width: 8px;">
                        <div class="aid-header">
                            <div class="aid-icon"><i class="fas fa-hands-helping"></i></div>
                            <h3 class="aid-title">Statut de Proche Aidant</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAidant): ?>
                                <p class="aid-description"><strong>Statut Validé.</strong> Vous remplissez les conditions pour être reconnu comme proche aidant.</p>
                                <div class="aid-tags"><span class="tag tag-success">Validé</span></div>
                            <?php else: ?>
                                <p class="aid-description">Vous ne semblez pas remplir la définition stricte de "Proche Aidant".</p>
                                <div class="aid-tags"><span class="tag">Non validé</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAjpaEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isAjpaEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">AJPA (Allocation Journalière)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAjpaEligible): ?>
                                <p class="aid-description">Vous êtes salarié/fonctionnaire, aidant d'une personne dépendante (GIR 1-4). Vous pouvez être indemnisé pour vos congés d'aidant.</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <a href="#" class="btn-details">En savoir plus</a>
                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies.</p>
                                <ul class="reasons-list">
                                    <?php if (!$isAidant) echo "<li>Vous n'avez pas le statut d'aidant.</li>"; ?>
                                    <?php if ($fonction !== 'oui') echo "<li>Il faut être salarié ou fonctionnaire (ou chômeur indemnisé).</li>"; ?>
                                    <?php if ($gir > 4 || $gir == 0) echo "<li>La personne aidée doit être GIR 1 à 4.</li>"; ?>
                                </ul>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAplEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isAplEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">APL (Aide au Logement)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAplEligible): ?>
                                <p class="aid-description">Vous résidez en France dans un logement éligible (Domicile ou chez un proche).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                            <?php else: ?>
                                <p class="aid-description">Logement ou résidence incompatible.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isPrimeAdaptEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isPrimeAdaptEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">Ma Prime Adapt'</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isPrimeAdaptEligible): ?>
                                <p class="aid-description">La personne a 70 ans ou plus. Cette aide finance l'adaptation du logement (douche, monte-escalier...).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <a href="#" class="btn-details">Voir les travaux</a>
                            <?php else: ?>
                                <p class="aid-description">Il faut avoir au moins 70 ans (ou GIR 1-4 dès 60 ans, selon cas).</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isVacancesEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isVacancesEligible ? '<i class="fas fa-umbrella-beach"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">Aides aux Vacances / Répit</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isVacancesEligible): ?>
                                <p class="aid-description">En tant qu'Aidant, vous avez droit à des solutions de répit et des aides pour partir en vacances (BSV, séjours adaptés).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                            <?php else: ?>
                                <p class="aid-description">Réservé aux personnes ayant le statut d'Aidant.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isApaEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isApaEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">APA (Allocation Personnalisée d'Autonomie)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isApaEligible): ?>
                                <p class="aid-description">Aide au maintien à domicile.</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies (Age, GIR ou Logement).</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAshEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon">
                                <?php echo $isAshEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?>
                            </div>
                            <h3 class="aid-title">ASH (Aide Sociale Hébergement)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAshEligible): ?>
                                <p class="aid-description">Aide financière pour l'hébergement en établissement.</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                            <?php else: ?>
                                <p class="aid-description">Concerne uniquement les EHPAD/Autonomie avec faibles revenus.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div> <div class="actions form-actions">
                    <a href="question.view.php" class="btn btn-restart">Modifier mes réponses</a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
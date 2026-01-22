<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulateur - Résultats</title>
    
    <link rel="stylesheet" href="../view/design/questionstyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../view/design/resultstyle.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <div class="content-area">
        <div class="simulator-box">
            
            <div class="breadcrumb">
                <a href="../controler/home.ctrl.php">Accueil</a> > 
                <a href="../controler/question.ctrl.php">Simulateur</a> > Résultats
            </div>

            <div class="form-container">
                <h2 class="form-title">Diagnostic de votre situation</h2>
                <div class="results-grid">
                    
                    <div class="aid-card <?php echo $isAidant ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><i class="fas fa-hands-helping"></i></div>
                            <h3 class="aid-title">Statut de Proche Aidant</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAidant): ?>
                                <p class="aid-description"><strong>Statut Validé.</strong> Vous remplissez les 3 critères : lien Proche, aide régulière et non professionnelle.</p>
                                <p class="aid-description">Pour les aidants</p>
                                <div class="aid-tags"><span class="tag tag-success">Validé</span></div>
                                
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_statut" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_statut" value="oui" onchange="sauvegarderAide('Statut Proche Aidant', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>

                            <?php else: ?>
                                <p class="aid-description"><strong>Non validé.</strong> Il semble vous manquer un critère (fréquence de l'aide ou lien avec le proche).</p>
                                <div class="aid-tags"><span class="tag">Non validé</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAjpaEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isAjpaEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">AJPA (Allocation Journalière)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAjpaEligible): ?>
                                <p class="aid-description">Indemnisation journalière pour compenser une perte de salaire lors de congés de proche aidant (GIR 1-4).</p>
                                <p class="aid-description">Pour les aidants</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_ajpa" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_ajpa" value="oui" onchange="sauvegarderAide('AJPA', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies : Vous devez être salarié/fonctionnaire et aider un proche en GIR 1 à 4.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAplEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isAplEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">APL (Aide au Logement)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAplEligible): ?>
                                <p class="aid-description">Aide financière pour réduire le montant de votre loyer ou celui de votre proche.</p>
                                <p class="aid-description">Pour les aidants et les aidés</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_apl" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_apl" value="oui" onchange="sauvegarderAide('APL', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Logement incompatible (doit être conventionné) ou condition de résidence non remplie.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isPrimeAdaptEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isPrimeAdaptEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">Ma Prime Adapt'</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isPrimeAdaptEligible): ?>
                                <p class="aid-description">Financement de travaux (douche, monte-escalier) pour les +70 ans ou GIR 1-6.</p>
                                <p class="aid-description">Pour les aidés</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_prime" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_prime" value="oui" onchange="sauvegarderAide('Ma Prime Adapt\'', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Critère d'âge non rempli (vous avez moins de 70 ans).</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isVacancesEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isVacancesEligible ? '<i class="fas fa-umbrella-beach"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">Aides aux Vacances / Répit</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isVacancesEligible): ?>
                                <p class="aid-description">Solutions pour souffler : accueil de jour, hébergement temporaire ou aide financière vacances.</p>
                                <p class="aid-description">Pour les aidants</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_repit" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_repit" value="oui" onchange="sauvegarderAide('Aide au Répit', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Vous devez avoir le statut officiel d'Aidant pour accéder à ces dispositifs.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isApaEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isApaEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">APA (Allocation Personnalisée d'Autonomie)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isApaEligible): ?>
                                <p class="aid-description">L'aide principale pour le maintien à domicile des +60 ans en perte d'autonomie (GIR 1-4).</p>
                                <p class="aid-description">Pour les aidés</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_apa" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_apa" value="oui" onchange="sauvegarderAide('APA', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Critères non remplis : Âge (-60 ans) ou niveau de dépendance (GIR 5-6).</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aid-card <?php echo $isAshEligible ? 'eligible' : 'not-eligible'; ?>">
                        <div class="aid-header">
                            <div class="aid-icon"><?php echo $isAshEligible ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>'; ?></div>
                            <h3 class="aid-title">ASH (Aide Sociale Hébergement)</h3>
                        </div>
                        <div class="aid-body">
                            <?php if ($isAshEligible): ?>
                                <p class="aid-description">Prise en charge des frais d'EHPAD si les ressources du résident sont insuffisantes.</p>
                                <p class="aid-description">Pour les aidés</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                <div class="choix-suivi">
                                    <span class="choix-label">Suivre cette aide ?</span>
                                    <label class="radio-option"><input type="radio" name="rad_ash" value="non" checked> Non</label>
                                    <label class="radio-option"><input type="radio" name="rad_ash" value="oui" onchange="sauvegarderAide('ASH', this)"> Oui</label>
                                    <span class="feedback"></span>
                                </div>
                            <?php else: ?>
                                <p class="aid-description">Refus probable : Ressources trop élevées ou établissement non habilité.</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
                
                <div class="actions form-actions">
                    <a href="../controler/aides.ctrl.php" class="btn btn-restart">Suivre mes aides</a>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Fonction qui enregistre l'aide lorsque le bouton oui est cliqué
        function sauvegarderAide(nomAide, radioElement) {
            const container = radioElement.closest('.choix-suivi');
            const feedback = container.querySelector('.feedback');
            
            //Le petit chargement
            feedback.style.color = '#e67e22'; 
            feedback.innerText = "Enregistrement...";

            //permet la récupération des aides séléctionnées pour les affiches dans le suivi
            const formData = new FormData();
            formData.append('action', 'add_aide');
            formData.append('nom_aide', nomAide);
            formData.append('is_ajax', '1');

            fetch('../controler/aides.ctrl.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(text => {
                
            // Gestion des erreurs 
                if(text.includes('success')) {
                    feedback.style.color = '#27ae60';
                    feedback.innerHTML = '<i class="fas fa-check"></i> Enregistré';
                } 
                else if(text.includes('duplicate')) {
                    feedback.style.color = '#e67e22'; // Orange
                    feedback.innerHTML = '<i class="fas fa-info-circle"></i> Déjà suivie';
                } 
                else {
                    feedback.style.color = 'red';
                    feedback.innerText = "Erreur";
                }
            })
            .catch(err => {
                feedback.style.color = 'red';
                feedback.innerText = "Erreur connexion";
            });
        }
    </script>
    <?php// include_once(__DIR__ . '/debug_perf.php'); ?>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
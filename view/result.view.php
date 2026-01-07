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

    <?php 
    $pageTitle = "Resultat"; 
    include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <div class="content-area">
        <div class="simulator-box">
            
            <div class="breadcrumb">
                <a href="/SAE_3.01/controler/home.ctrl.php">Accueil</a> > 
                <a href="/SAE_3.01/controler/question.ctrl.php">Simulateur</a> > Résultats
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
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="Statut Proche Aidant">
                                    <button type="submit" class="btn-details">Suivre cette démarche</button>
                                </form>

                            <?php else: ?>
                                <p class="aid-description">D'après vos réponses, vous ne semblez pas remplir la définition stricte de "Proche Aidant".</p>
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
                                <p class="aid-description">Indemnisation pour congés de proche aidant (Vous êtes salarié/fonctionnaire et aidez un proche GIR 1-4).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="AJPA">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies (Statut professionnel ou GIR).</p>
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
                                <p class="aid-description">Aide au logement pour votre domicile ou celui d'un proche.</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="APL">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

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
                                <p class="aid-description">Financement pour l'adaptation du logement (Personne de 70 ans et plus).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="Ma Prime Adapt'">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

                            <?php else: ?>
                                <p class="aid-description">Condition d'âge non remplie (-70 ans).</p>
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
                                <p class="aid-description">En tant qu'Aidant, vous avez droit à des solutions de répit et des aides pour partir en vacances.</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="Aide au Répit">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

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
                                <p class="aid-description">Aide au maintien à domicile (GIR 1-4, +60 ans).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span> <span class="tag">GIR <?php echo isset($gir) ? $gir : '?'; ?></span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="APA">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies (Âge, GIR ou Logement).</p>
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
                                <p class="aid-description">Aide financière pour l'hébergement en établissement (si revenus insuffisants).</p>
                                <div class="aid-tags"><span class="tag tag-success">Eligible</span></div>
                                
                                <form action="aides.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="add_aide">
                                    <input type="hidden" name="nom_aide" value="ASH">
                                    <button type="submit" class="btn-details">Suivre cette aide</button>
                                </form>

                            <?php else: ?>
                                <p class="aid-description">Conditions non remplies (Ressources ou Logement).</p>
                                <div class="aid-tags"><span class="tag tag-error">Non éligible</span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div> <div class="actions form-actions">
                    <a href="/SAE_3.01/controler/question.ctrl.php" class="btn btn-restart">Modifier mes réponses</a>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
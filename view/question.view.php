<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulateur - Questionnaire</title>
    <link rel="stylesheet" href="../view/design/questionstyle.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

    <?php 
    $pageTitle = "Questionnaire"; 
    include_once(__DIR__ . '/menu.view.php'); 
    
    // Raccourci pour utiliser les données
    $d = $savedData ?? []; 
    ?>

    <main class="content-area">
        <div class="simulator-box">
            
            <nav class="breadcrumb">
                <a href="../controler/home.ctrl.php">Accueil</a> 
                <span class="separator">></span> 
                <span class="current">Simulateur</span>
            </nav>

            <div class="form-container">
                <h2 class="form-title">Vos informations d'aidants</h2>
                
                <form id="simulatorForm" action="../controler/result.ctrl.php" method="POST" class="question-form">
                    
                    <div class="form-group">
                        <label>Vous accompagnez un proche en situation de handicap, malade ou en perte d'autonomie ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="aidant1" value="oui" class="trigger-q1" <?= (isset($d['aidant1']) && $d['aidant1'] == 'oui') ? 'checked' : '' ?>>
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="aidant1" value="non" class="trigger-q1" <?= (isset($d['aidant1']) && $d['aidant1'] == 'non') ? 'checked' : '' ?>>
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q1">
                        <label>Vous proposez une aide professionnelle ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_1" value="non" class="trigger-q2" <?= (isset($d['sub-q1_1']) && $d['sub-q1_1'] == 'non') ? 'checked' : '' ?>>
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_1" value="oui" class="trigger-q2" <?= (isset($d['sub-q1_1']) && $d['sub-q1_1'] == 'oui') ? 'checked' : '' ?>>
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q2">
                        <label>❯ Vous l'aidez dans les actes quotidien: repas, toilette...? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_2" value="oui" <?= (isset($d['sub-q1_2']) && $d['sub-q1_2'] == 'oui') ? 'checked' : '' ?>>
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_2" value="non" <?= (isset($d['sub-q1_2']) && $d['sub-q1_2'] == 'non') ? 'checked' : '' ?>>
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Vous êtes salariés ou fonctionnaires ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="fonction" value="oui" <?= (isset($d['fonction']) && $d['fonction'] == 'oui') ? 'checked' : '' ?>>
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="fonction" value="non" <?= (isset($d['fonction']) && $d['fonction'] == 'non') ? 'checked' : '' ?>>
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Quel est l'âge de la personne aidée ? <span class="required-star">*</span></label>
                        <input type="number" id="age" name="user_age" placeholder="Ex: 65" value="<?= isset($d['user_age']) ? htmlspecialchars($d['user_age']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label>Pays de résidence de la personne aidée <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="pays" value="France" <?= (isset($d['pays']) && $d['pays'] == 'France') ? 'checked' : '' ?>>
                                <span>France</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="pays" value="Etranger" <?= (isset($d['pays']) && $d['pays'] == 'Etranger') ? 'checked' : '' ?>>
                                <span>Etranger</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nationalité de la personne aidée <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="nationalite" value="France" class="trigger-q3" <?= (isset($d['nationalite']) && $d['nationalite'] == 'France') ? 'checked' : '' ?>>
                                <span>Française</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="nationalite" value="autreNat" class="trigger-q3" <?= (isset($d['nationalite']) && $d['nationalite'] == 'autreNat') ? 'checked' : '' ?>>
                                <span>Autre</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q3">
                        <label>❯ Avez-vous un titre de séjour valable pour la personne aidée ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="rep-q3" value="oui" <?= (isset($d['rep-q3']) && $d['rep-q3'] == 'oui') ? 'checked' : '' ?>>
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="rep-q3" value="non" <?= (isset($d['rep-q3']) && $d['rep-q3'] == 'non') ? 'checked' : '' ?>>
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="situation">Type de logement de la personne aidée <span class="required-star">*</span></label>
                        <select id="situation" name="user_logement">
                            <option value="" disabled <?= (!isset($d['user_logement'])) ? 'selected' : '' ?>>Choisir...</option>
                            <option value="domPerso" <?= (isset($d['user_logement']) && $d['user_logement'] == 'domPerso') ? 'selected' : '' ?>>Domicile personnel</option>
                            <option value="proche" <?= (isset($d['user_logement']) && $d['user_logement'] == 'proche') ? 'selected' : '' ?>>chez un proche</option>
                            <option value="ephad" <?= (isset($d['user_logement']) && $d['user_logement'] == 'ephad') ? 'selected' : '' ?>>établissement médicalisé (Ephad...)</option>
                            <option value="autonomie" <?= (isset($d['user_logement']) && $d['user_logement'] == 'autonomie') ? 'selected' : '' ?>>résidence d'autonomie</option>
                            <option value="autre" <?= (isset($d['user_logement']) && $d['user_logement'] == 'autre') ? 'selected' : '' ?>>autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Revenus inférieur aux frais d'hébergement pour le logement de la personne aidée ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="frais" value="oui" <?= (isset($d['frais']) && $d['frais'] == 'oui') ? 'checked' : '' ?>>
                                <span>oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="frais" value="non" <?= (isset($d['frais']) && $d['frais'] == 'non') ? 'checked' : '' ?>>
                                <span>non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="situation">
                            Quel est le niveau de 
                            <span class="gir-tooltip" data-title="Le GIR (groupe iso-ressources) correspond au niveau de perte d’autonomie d’une personne âgée. Il existe six GIR : le GIR 1 est le niveau de perte d’autonomie le plus fort et le GIR 6 le plus faible. ">GIR</span> 
                            de la personne aidée <span class="required-star">*</span>
                        </label>
                        <select id="situation" name="user_Gir">
                            <option value="" disabled <?= (!isset($d['user_Gir'])) ? 'selected' : '' ?>>Choisir...</option>
                            <option value="1" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '1') ? 'selected' : '' ?>>GIR 1 (Alité / Très dépendant)</option>
                            <option value="2" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '2') ? 'selected' : '' ?>>GIR 2</option>
                            <option value="3" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '3') ? 'selected' : '' ?>>GIR 3</option>
                            <option value="4" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '4') ? 'selected' : '' ?>>GIR 4 (Aide pour lever/repas)</option>
                            <option value="5" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '5') ? 'selected' : '' ?>>GIR 5 (Aide ponctuelle)</option>
                            <option value="6" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '6') ? 'selected' : '' ?>>GIR 6 (Autonome)</option>
                            <option value="0" <?= (isset($d['user_Gir']) && $d['user_Gir'] == '0') ? 'selected' : '' ?>>Je ne sais pas / Aucun</option>
                        </select>
                    </div>

                    <p class="form-note">
                        <span class="required-star">*</span> Les questions marquées d'une étoile sont obligatoires.
                    </p>

                    <div class="actions form-actions">
                        <button type="submit" class="btn btn-start">
                            Voir mes résultats
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>
    

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function toggleQuestion(triggerClass, targetId, triggerValue = 'oui') {
                const radios = document.querySelectorAll('.' + triggerClass);
                const target = document.getElementById(targetId);
                if(!target) return;

                radios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.value === triggerValue) {
                            target.style.display = 'block';
                            setTimeout(() => target.style.opacity = '1', 10);
                        } else {
                            target.style.opacity = '0';
                            setTimeout(() => target.style.display = 'none', 300);
                            target.classList.remove('error');
                            const inputs = target.querySelectorAll('input, select');
                            inputs.forEach(input => {
                                if(input.type === 'radio' || input.type === 'checkbox') input.checked = false;
                                else input.value = '';
                            });
                        }
                    });
                });
            }

            toggleQuestion('trigger-q1', 'sub-q1');
            toggleQuestion('trigger-q2', 'sub-q2');
            toggleQuestion('trigger-q3', 'sub-q3', 'autreNat');

            // ---Restauration de la visibilité au chargement ---
            // On vérifie si les boutons déclencheurs sont cochés, si oui on déclenche l'événement "change"
            const triggers = document.querySelectorAll('.trigger-q1:checked, .trigger-q2:checked, .trigger-q3:checked');
            triggers.forEach(t => {
                t.dispatchEvent(new Event('change'));
            });
            // -------------------------------------------------------------

            const form = document.getElementById('simulatorForm');

            // vérification des événements multiples types (bouton cochés etc...)
            form.addEventListener('submit', function(event) {
                let isValid = true;
                const formGroups = document.querySelectorAll('.form-group');

                formGroups.forEach(group => {
                    if (window.getComputedStyle(group).display === 'none') return; 

                    const radios = group.querySelectorAll('input[type="radio"]');
                    const textInputs = group.querySelectorAll('input[type="text"], input[type="number"]');
                    const selects = group.querySelectorAll('select');
                    let groupValid = false;

                    if (radios.length > 0) {
                        let isChecked = false;
                        radios.forEach(r => { if (r.checked) isChecked = true; });
                        if (isChecked) groupValid = true;
                    } else if (textInputs.length > 0) {
                        textInputs.forEach(input => { if (input.value.trim() !== '') groupValid = true; });
                    } else if (selects.length > 0) {
                        selects.forEach(select => { if (select.value !== '' && select.value !== null) groupValid = true; });
                    }

                    if (!groupValid) {
                        group.classList.add('error');
                        isValid = false;
                    } else {
                        group.classList.remove('error');
                    }
                });

                // bloque l'envoie du formulaire tant qu'il y a des erreurs
                if (!isValid) {
                    event.preventDefault();
                    const firstError = document.querySelector('.form-group.error');
                    if(firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' }); // ici on fait scroll seul la page à l'erreur
                }
            });
            
            //Ici on change la couleur de la case en rouge(si erreur) en normal des que l'user tape
            const allInputs = document.querySelectorAll('input, select');
            allInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const parent = this.closest('.form-group');
                    if(parent) parent.classList.remove('error');
                });
                input.addEventListener('input', function() {
                    const parent = this.closest('.form-group');
                    if(parent) parent.classList.remove('error');
                });
            });
        });
    </script>
    <?php// include_once(__DIR__ . '/debug_perf.php'); ?>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
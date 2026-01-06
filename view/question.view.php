<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulateur - Questionnaire</title>
    <link rel="stylesheet" href="/SAE_3.01/view/design/questionstyle.css">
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
                <a href="#">Accueil</a> > Simulateur
            </div>

            <div class="form-container">
                <h2 class="form-title">Vos informations</h2>
                
                <form id="simulatorForm" action="result.view.php" method="POST" class="question-form">
                    
                    <div class="form-group">
                        <label>Vous accompagnez un proche en situation de handicap, malade ou en perte d'autonomie ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="aidant1" value="oui" class="trigger-q1">
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="aidant1" value="non" class="trigger-q1">
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q1">
                        <label>Votre aide est non professionnelle ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_1" value="oui" class="trigger-q2">
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_1" value="non" class="trigger-q2">
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q2">
                        <label for="surface">❯ Vous l'aidez dans les actes quotidien: repas, toilette...? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_2" value="oui">
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sub-q1_2" value="non" >
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Vous êtes salariés ou fonctionnaires ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="fonction" value="oui">
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="fonction" value="non">
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Quel est l'âge de la personne aidé ? <span class="required-star">*</span></label>
                        <input type="number" id="age" name="user_age" placeholder="Ex: 65">
                    </div>

                    <div class="form-group">
                        <label>Pays de résidence <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="pays" value="France">
                                <span>France</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="pays" value="Etranger">
                                <span>Etranger</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nationalité <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="nationalite" value="France" class="trigger-q3">
                                <span>Française</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="nationalite" value="autreNat" class="trigger-q3">
                                <span>Autre</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group hidden-question" id="sub-q3">
                        <label for="surface">❯ Avez-vous un titre de séjour valable? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="rep-q3" value="oui">
                                <span>Oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="rep-q3" value="non">
                                <span>Non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="situation">Type de logement <span class="required-star">*</span></label>
                        <select id="situation" name="user_logement">
                            <option value="" disabled selected>Choisir...</option>
                            <option value="domPerso">Domicile personnel</option>
                            <option value="proche">chez un proche</option>
                            <option value="ephad">établissement médicalisé (Ephad...)</option>
                            <option value="autonomie">résidence d'autonomie</option>
                            <option value="autre">autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Revenus inférieur aux frais d'hébergement ? <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="frais" value="oui">
                                <span>oui</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="frais" value="non">
                                <span>non</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="situation">Quel est le niveau de GIR <span class="required-star">*</span></label>
                        <select id="situation" name="user_Gir">
                            <option value="" disabled selected>Choisir...</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="0">aucun</option>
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- 1. Gestion de l'affichage dynamique ---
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
                            
                            // Reset propre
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


            // --- 2. Gestion de la VALIDATION ---
            const form = document.getElementById('simulatorForm');

            form.addEventListener('submit', function(event) {
                let isValid = true;
                const formGroups = document.querySelectorAll('.form-group');

                formGroups.forEach(group => {
                    // Si caché, on ignore
                    if (window.getComputedStyle(group).display === 'none') {
                        return; 
                    }

                    const radios = group.querySelectorAll('input[type="radio"]');
                    const textInputs = group.querySelectorAll('input[type="text"], input[type="number"]');
                    const selects = group.querySelectorAll('select');
                    
                    let groupValid = false;

                    if (radios.length > 0) {
                        let isChecked = false;
                        radios.forEach(r => { if (r.checked) isChecked = true; });
                        if (isChecked) groupValid = true;
                    }
                    else if (textInputs.length > 0) {
                        textInputs.forEach(input => {
                            if (input.value.trim() !== '') groupValid = true;
                        });
                    }
                    else if (selects.length > 0) {
                        selects.forEach(select => {
                            if (select.value !== '' && select.value !== null) groupValid = true;
                        });
                    }

                    if (!groupValid) {
                        group.classList.add('error');
                        isValid = false;
                    } else {
                        group.classList.remove('error');
                    }
                });

                if (!isValid) {
                    event.preventDefault();
                    const firstError = document.querySelector('.form-group.error');
                    if(firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
            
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

</body>
</html>
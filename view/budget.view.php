<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget - GIR & te voir</title>
    <link rel="stylesheet" href="/SAE_3.01/view/design/budgetstyle.css">
</head>
<body>

    <?php 
      $pageTitle = "Budget"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/SAE_3.01/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Budget</span>
        </nav>

        <section class="period-selector">
            <div class="filter-tabs">
                <button class="tab-btn active" onclick="setMode('month')">Mois</button>
                <button class="tab-btn" onclick="setMode('year')">Année</button>
                <button class="tab-btn" onclick="setMode('day')">Jour</button>
            </div>

            <div class="nav-bar">
                <button class="arrow" id="prevDate">◀</button>
                
                <div class="date-display-box" id="dateTrigger">
                    <span id="displayDate">3 mars 2026</span>
                    
                    <input type="date" id="hiddenCalendar" class="calendar-hidden">
                </div>

                <button class="arrow" id="nextDate">▶</button>
            </div>
        </section>

        <section class="balance-display">
            <div class="circle-container">
                <div class="balance-circle">
                    <span class="amount">XXX€</span>
                    <span class="label">restant</span>
                </div>
            </div>
        </section>

        <div class="budget-actions">
            <button class="btn-budget" id="btnIncome">
                <span class="icon-circle">+</span> Revenu
            </button>
            <button class="btn-budget" id="btnExpense">
                <span class="icon-circle">-</span> Dépense
            </button>
        </div>

        <section class="category-section">
            <div class="category-card">
                <div class="item">
                    <span class="icon-box yellow">🏠</span> 
                    <span class="item-name">Loyer</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box blue">🛒</span> 
                    <span class="item-name">Courses</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box green">➕</span> 
                    <span class="item-name">Médicaments</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box orange">🩹</span> 
                    <span class="item-name">Matériel médical</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box grey">〰️</span> 
                    <span class="item-name">Divers</span> 
                    <span class="price">XX€</span>
                </div>
            </div>
        </section>

        <section class="history-container">
            <div class="history-header">
                <span>Historique</span>
                <span class="chevron">∨</span>
            </div>
            <div class="history-body">
                <p class="empty-text">Aucun historique à afficher</p>
            </div>
        </section>
    </main>

    <div id="budgetModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Ajouter une opération</h3>
            <div class="form-group">
                <label>Nom :</label>
                <input type="text" id="opName" placeholder="Ex: Loyer Janvier">
            </div>
            <div class="form-group">
                <label>Montant :</label>
                <input type="number" id="opAmount" placeholder="0.00">
            </div>
            <div class="form-group">
                <label>Catégorie :</label>
                <select id="opCat">
                    <option>Loyer</option>
                    <option>Courses</option>
                    <option>Médicaments</option>
                    <option>Matériel médical</option>
                    <option>Divers</option>
                </select>
            </div>
            <div class="modal-btns">
                <button class="btn-valider" onclick="closeModal()">Valider</button>
                <button class="btn-annuler" onclick="closeModal()">Annuler</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('budgetModal');
        const modalTitle = document.getElementById('modalTitle');

        // Ouvrir la modale pour un REVENU
        document.getElementById('btnIncome').onclick = function() {
            modalTitle.innerText = "Ajouter un (revenu)";
            modal.style.display = "flex";
        };

        // Ouvrir la modale pour une DÉPENSE
        document.getElementById('btnExpense').onclick = function() {
            modalTitle.innerText = "Ajouter une (dépense)";
            modal.style.display = "flex";
        };

        // Fonction pour fermer la modale
        function closeModal() {
            modal.style.display = "none";
        }

        // Fermer si l'utilisateur clique en dehors de la boîte blanche
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        };

            // --- Logique de Navigation de Date ---
        let currentDate = new Date(); // Stocke la date sélectionnée
        let currentMode = 'month';    // Mode par défaut : 'day', 'month', ou 'year'

        // --- ÉLÉMENTS DU DOM ---
        const displayEl = document.getElementById('displayDate');
        const triggerBox = document.getElementById('dateTrigger');
        const calendarInput = document.getElementById('hiddenCalendar');

        /**
         * Change le mode de filtrage (Jour, Mois, Année)
         */
        function setMode(mode) {
            currentMode = mode;
            
            // Mise à jour visuelle des onglets (boutons)
            document.querySelectorAll('.tab-btn').forEach(btn => {
                const label = btn.innerText.toLowerCase();
                // On vérifie la correspondance entre le label et le mode
                const isActive = (mode === 'day' && label === 'jour') || 
                                (mode === 'month' && label === 'mois') || 
                                (mode === 'year' && label === 'année');
                btn.classList.toggle('active', isActive);
            });

            // Active le style "clickable" et l'input calendrier uniquement en mode "Jour"
            if (mode === 'day') {
                triggerBox.classList.add('clickable');
            } else {
                triggerBox.classList.remove('clickable');
            }
            
            updateUI();
        }

        /**
         * Met à jour l'affichage texte et la valeur de l'input calendrier
         */
        function updateUI() {
            let options = { year: 'numeric' };
            
            if (currentMode === 'day') {
                options.day = 'numeric';
                options.month = 'long';
            } else if (currentMode === 'month') {
                options.month = 'long';
            }
            
            // Formate la date pour l'affichage (ex: 3 mars 2026)
            let dateString = currentDate.toLocaleDateString('fr-FR', options);
            displayEl.innerText = dateString.charAt(0).toUpperCase() + dateString.slice(1);
            
            // Synchronise l'input HTML5 (format obligatoire : YYYY-MM-DD)
            const y = currentDate.getFullYear();
            const m = String(currentDate.getMonth() + 1).padStart(2, '0');
            const d = String(currentDate.getDate()).padStart(2, '0');
            calendarInput.value = `${y}-${m}-${d}`;
        }

        /**
         * Gestion des flèches Précédent / Suivant
         */
        document.getElementById('prevDate').onclick = () => {
            if (currentMode === 'day') currentDate.setDate(currentDate.getDate() - 1);
            else if (currentMode === 'month') currentDate.setMonth(currentDate.getMonth() - 1);
            else if (currentMode === 'year') currentDate.setFullYear(currentDate.getFullYear() - 1);
            updateUI();
        };

        document.getElementById('nextDate').onclick = () => {
            if (currentMode === 'day') currentDate.setDate(currentDate.getDate() + 1);
            else if (currentMode === 'month') currentDate.setMonth(currentDate.getMonth() + 1);
            else if (currentMode === 'year') currentDate.setFullYear(currentDate.getFullYear() + 1);
            updateUI();
        };

        /**
         * Événement déclenché quand on choisit une date via le calendrier natif
         */
        calendarInput.onchange = (e) => {
            if (e.target.value) {
                currentDate = new Date(e.target.value);
                updateUI();
            }
        };

        // Initialisation forcée au chargement (Mode Mois par défaut)
        setMode('month');
    </script>

</body>
</html>
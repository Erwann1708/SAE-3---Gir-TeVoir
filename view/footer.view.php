<footer class="site-footer">
    <div class="footer-content">
        <p>&copy; <?php echo date('Y'); ?> GIR & te voir. Tous droits réservés.</p>
        <ul class="footer-links">
            <li><a target="blank" href="../controler/contact.ctrl.php">Contacter le support</a></li>
            <li><a href="../controler/legal.ctrl.php?page=mentions" target="_blank">Mentions Légales</a></li>
            <li><a href="../controler/legal.ctrl.php?page=cgu" target="_blank">CGU</a></li>
            <li><a href="../controler/legal.ctrl.php?page=confidentialite" target="_blank">Politique de Confidentialité</a></li>
            <li><a href="#" onclick="openCookieModal(event)">Gestion des cookies</a></li>
        </ul>
    </div>
</footer>

<div id="cookie-modal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3>🍪 Gestion des préférences</h3>
            <button class="close-cross" onclick="closeCookieModal()">&times;</button>
        </div>
        
        <p class="modal-intro">Nous utilisons des cookies pour optimiser votre expérience. Vous pouvez configurer vos préférences ci-dessous.</p>
        
        <div class="cookie-list">
            
            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-essential')">
                    <div class="cookie-left">
                        <input type="checkbox" checked disabled onclick="event.stopPropagation()">
                        <span class="cookie-label">Cookies Essentiels (Requis)</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon" id="arrow-essential"></i>
                </div>
                <div id="desc-essential" class="cookie-description" style="display:none;">
                    <p>Ces cookies sont strictement nécessaires au fonctionnement du site (authentification, sécurité, mémorisation de votre session) et ne peuvent pas être désactivés.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-analytics')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-analytics" onclick="event.stopPropagation()">
                        <span class="cookie-label">Préference</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon" id="arrow-analytics"></i>
                </div>
                <div id="desc-analytics" class="cookie-description" style="display:none;">
                    <p>Les cookies de préférences permettent à un site web de retenir des informations qui modifient la manière dont le site se comporte ou s’affiche, comme votre langue préférée ou la région dans laquelle vous vous situez.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-placeholder-a')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-place-a" onclick="event.stopPropagation()">
                        <span class="cookie-label">Statistiques</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon" id="arrow-placeholder-a"></i>
                </div>
                <div id="desc-placeholder-a" class="cookie-description" style="display:none;">
                    <p>Les cookies statistiques aident les propriétaires du site web, par la collecte et la communication d'informations de manière anonyme, à comprendre comment les visiteurs interagissent avec les sites web.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-placeholder-b')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-place-b" onclick="event.stopPropagation()">
                        <span class="cookie-label">Marketing</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon" id="arrow-placeholder-b"></i>
                </div>
                <div id="desc-placeholder-b" class="cookie-description" style="display:none;">
                    <p>Les cookies marketing sont utilisés pour effectuer le suivi des visiteurs au travers des sites web. Le but est d'afficher des publicités qui sont pertinentes et intéressantes pour l'utilisateur individuel et donc plus précieuses pour les éditeurs et annonceurs tiers.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-placeholder-c')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-place-c" onclick="event.stopPropagation()">
                        <span class="cookie-label">Analytique</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon" id="arrow-placeholder-c"></i>
                </div>
                <div id="desc-placeholder-c" class="cookie-description" style="display:none;">
                    <p>Les cookies analytiques sont utilisés pour comprendre comment les visiteurs interagissent avec le site Web. Ces cookies aident à fournir des informations sur le nombre de visiteurs, le taux de rebond, la source de trafic, etc.</p>
                </div>
            </div>

        </div>

        <div class="modal-actions">
            <button class="btn-goat bg-purple" onclick="saveCookies()">Enregistrer mes choix</button>
        </div>
    </div>
</div>

<style>
    /* --- STYLE FOOTER --- */
    .site-footer {
        background-color: #2c3e50;
        color: white;
        padding: 30px 0;
        margin-top: auto; 
        text-align: center;
        width: 100%;
        position: relative; 
        z-index: 100;
    }
    
    /* C'est ICI la correction : on force le texte en blanc */
    .site-footer p {
        color: white !important;
        margin: 0;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 15px;
    }
    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }
    .footer-links a:hover { color: white; text-decoration: underline; }

    /* --- STYLE MODAL & ACCORDÉON --- */
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.6); z-index: 9999;
        display: flex; justify-content: center; align-items: center;
        backdrop-filter: blur(2px);
    }
    .modal-box {
        background: white; 
        padding: 25px; 
        border-radius: 12px;
        width: 90%; 
        max-width: 600px; 
        max-height: 90vh; 
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        color: #2c3e50;
        text-align: left;
    }
    .modal-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;
    }
    .modal-header h3 { margin: 0; color: #6c5ce7; }
    .close-cross { background:none; border:none; font-size:1.5rem; cursor:pointer; color:#7f8c8d; }
    
    .modal-intro { font-size: 0.95rem; color: #555; margin-bottom: 20px; }

    /* Liste Accordéon */
    .cookie-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; }
    
    .cookie-item {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
    }
    .cookie-header {
        background: #f8f9fa;
        padding: 12px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .cookie-header:hover { background: #ecf0f1; }
    
    .cookie-left { display: flex; align-items: center; gap: 10px; }
    .cookie-label { font-weight: 600; font-size: 0.95rem; }
    
    .arrow-icon {
        color: #95a5a6;
        transition: transform 0.3s ease;
        font-size: 0.8rem;
    }
    .rotate-icon { transform: rotate(180deg); }

    .cookie-description {
        padding: 15px;
        background: white;
        font-size: 0.85rem;
        color: #666;
        line-height: 1.5;
        border-top: 1px solid #eee;
    }

    .modal-actions { display: flex; gap: 15px; justify-content: flex-end; align-items: center; }

    /* --- STYLES BOUTONS GOAT --- */
    .btn-goat {
        border: none; padding: 12px 20px; border-radius: 12px;
        font-weight: 800; font-size: 1rem; cursor: pointer; display: flex;
        align-items: center; justify-content: center; gap: 10px;
        transition: all 0.2s; color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: auto;
    }
    .btn-goat:hover { transform: translateY(-2px); filter: brightness(1.1); }
    
    .bg-purple { background: linear-gradient(135deg, #a29bfe, #6c5ce7); }
</style>

<script>
    function openCookieModal(e) {
        if(e) e.preventDefault();
        document.getElementById('cookie-modal').style.display = 'flex';
        
        restoreCheckbox('cookie-analytics');
        restoreCheckbox('cookie-place-a');
        restoreCheckbox('cookie-place-b');
        restoreCheckbox('cookie-place-c');
    }

    function closeCookieModal() {
        document.getElementById('cookie-modal').style.display = 'none';
    }

    function toggleDetails(id) {
        const content = document.getElementById(id);
        const arrowId = id.replace('desc-', 'arrow-'); 
        const arrow = document.getElementById(arrowId);

        if (content.style.display === "none") {
            content.style.display = "block";
            if(arrow) arrow.classList.add('rotate-icon');
        } else {
            content.style.display = "none";
            if(arrow) arrow.classList.remove('rotate-icon');
        }
    }

    function saveCookies() {
        saveCheckbox('cookie-analytics');
        saveCheckbox('cookie-place-a');
        saveCheckbox('cookie-place-b');
        saveCheckbox('cookie-place-c');
        
        localStorage.setItem('cookie_consent_date', new Date().toISOString());
        closeCookieModal();
    }

    function saveCheckbox(id) {
        const isChecked = document.getElementById(id).checked;
        localStorage.setItem(id, isChecked);
    }

    function restoreCheckbox(id) {
        const saved = localStorage.getItem(id);
        if (saved !== null) {
            document.getElementById(id).checked = (saved === 'true');
        }
    }
</script>
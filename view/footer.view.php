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
        <p class="modal-intro">Nous utilisons des cookies pour optimiser votre expérience.</p>
        
        <div class="cookie-list">
             <div class="cookie-item">
                <div class="cookie-header">
                    <div class="cookie-left">
                        <input type="checkbox" checked disabled>
                        <span class="cookie-label">Cookies Essentiels</span>
                    </div>
                </div>
                <div class="cookie-description" style="display:block; padding-top:0; color:#888; border:none;">
                    <p style="margin:5px 0 0 0; font-size:0.8rem;">Strictement nécessaires au fonctionnement.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-functional')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-functional" onclick="event.stopPropagation()">
                        <span class="cookie-label">Préférences</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>
                <div id="desc-functional" class="cookie-description" style="display:none;">
                    <p>Permet au site de retenir vos choix (langue, région).</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-statistics')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-statistics" onclick="event.stopPropagation()">
                        <span class="cookie-label">Statistiques</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>
                <div id="desc-statistics" class="cookie-description" style="display:none;">
                    <p>Nous aident à comprendre comment les visiteurs interagissent avec le site.</p>
                </div>
            </div>

            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-marketing')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-marketing" onclick="event.stopPropagation()">
                        <span class="cookie-label">Marketing</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>
                <div id="desc-marketing" class="cookie-description" style="display:none;">
                    <p>Utilisés pour afficher des publicités pertinentes.</p>
                </div>
            </div>
            
            <div class="cookie-item">
                <div class="cookie-header" onclick="toggleDetails('desc-analytics')">
                    <div class="cookie-left">
                        <input type="checkbox" id="cookie-analytics" onclick="event.stopPropagation()">
                        <span class="cookie-label">Analytique</span>
                    </div>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>
                <div id="desc-analytics" class="cookie-description" style="display:none;">
                    <p>Fournissent des informations sur les métriques du nombre de visiteurs.</p>
                </div>
            </div>
        </div>

        <div class="modal-actions">
            <button class="btn-goat bg-purple" onclick="saveCookies()">Enregistrer mes choix</button>
        </div>
    </div>
</div>

<style>
    /* --- FOOTER & MODAL CSS --- */
    .site-footer { background-color: #2c3e50; color: white; padding: 30px 0; margin-top: auto; text-align: center; width: 100%; position: relative; z-index: 100; }
    .site-footer p { color: white !important; margin: 0; }
    .footer-links { list-style: none; padding: 0; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-top: 15px; }
    .footer-links a { color: #bdc3c7; text-decoration: none; font-size: 0.9rem; transition: color 0.3s; }
    .footer-links a:hover { color: white; text-decoration: underline; }
    
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; display: flex; justify-content: center; align-items: center; backdrop-filter: blur(2px); }
    .modal-box { background: white; padding: 25px; border-radius: 12px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.3); color: #2c3e50; text-align: left; }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
    .modal-header h3 { margin: 0; color: #6c5ce7; }
    .close-cross { background:none; border:none; font-size:1.5rem; cursor:pointer; color:#7f8c8d; }
    .modal-intro { font-size: 0.95rem; color: #555; margin-bottom: 20px; }
    
    .cookie-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; }
    .cookie-item { border: 1px solid #eee; border-radius: 8px; overflow: hidden; }
    .cookie-header { background: #f8f9fa; padding: 12px 15px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
    .cookie-header:hover { background: #ecf0f1; }
    .cookie-left { display: flex; align-items: center; gap: 10px; }
    .cookie-label { font-weight: 600; font-size: 0.95rem; }
    .arrow-icon { color: #95a5a6; transition: transform 0.3s ease; font-size: 0.8rem; }
    
    .cookie-description { padding: 15px; background: white; font-size: 0.85rem; color: #666; line-height: 1.5; border-top: 1px solid #eee; }
    
    .modal-actions { display: flex; gap: 15px; justify-content: flex-end; align-items: center; }
    .btn-goat { border: none; padding: 12px 20px; border-radius: 12px; font-weight: 800; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: all 0.2s; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: auto; }
    .btn-goat:hover { transform: translateY(-2px); filter: brightness(1.1); }
    .bg-purple { background: linear-gradient(135deg, #a29bfe, #6c5ce7); }

    /* --- CHATBOT STYLE --- */
    :root {
        --chat-primary: #6c5ce7; 
        --chat-bg: #ffffff;
        --chat-text: #333333;
    }

    #chatbot-widget {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 10000;
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        flex-direction: column;
        align-items: flex-end; 
    }

    #chat-launcher-btn {
        height: 60px; min-width: 60px; border-radius: 30px; background-color: var(--chat-primary); border: none; box-shadow: 0 4px 15px rgba(108, 92, 231, 0.4); cursor: pointer; display: flex; align-items: center; justify-content: center; color: white; padding: 0; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); overflow: hidden;
    }
    #chat-launcher-btn:hover { padding: 0 20px; gap: 10px; }
    .chat-btn-text { max-width: 0; opacity: 0; white-space: nowrap; font-weight: 600; font-size: 16px; transition: all 0.3s ease; }
    #chat-launcher-btn:hover .chat-btn-text { max-width: 150px; opacity: 1; }
    #chat-launcher-btn svg { width: 28px; height: 28px; flex-shrink: 0; }

    #chat-window {
        width: 360px; height: 500px; background-color: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); display: flex; flex-direction: column; overflow: hidden; margin-bottom: 15px; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); transform-origin: bottom right;
    }
    .chat-hidden { opacity: 0 !important; transform: scale(0) !important; pointer-events: none; height: 0 !important; margin-bottom: 0 !important; }

    .chat-header { background-color: var(--chat-primary); color: white; padding: 18px; display: flex; justify-content: space-between; align-items: center; font-weight: bold; }
    #chat-close-btn { background: none; border: none; color: white; cursor: pointer; padding: 0; }

    .chat-messages { flex: 1; padding: 20px; background-color: #f9f9f9; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
    
    .message { max-width: 80%; padding: 12px 16px; border-radius: 18px; font-size: 14px; line-height: 1.5; }
    .bot-message { background-color: white; color: #333; border-bottom-left-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); align-self: flex-start; }
    .user-message { background-color: var(--chat-primary); color: white; border-bottom-right-radius: 4px; align-self: flex-end; }

    .chat-input-area { padding: 15px; background: white; border-top: 1px solid #eee; display: flex; gap: 10px; align-items: center; }
    #chat-input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 25px; outline: none; font-size: 14px; }
    #chat-input:focus { border-color: var(--chat-primary); }
    #chat-send-btn { background: var(--chat-primary); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }

    /*ANIMATION 3 POINTS --- */
    .typing-indicator { display: flex; align-items: center; justify-content: center; height: 20px; padding: 0 5px; }
    .typing-dot { width: 6px; height: 6px; margin: 0 2px; background-color: #b0b0b0; border-radius: 50%; opacity: 0.6; animation: typingAnimation 1.4s infinite ease-in-out both; }
    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }
    @keyframes typingAnimation {
        0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); }
    }

    /* --- SUGGESTIONS (CHIPS) --- */
    .chat-suggestions {
        padding: 10px;
        background-color: #f9f9f9;
        display: flex;
        gap: 8px;
        overflow-x: auto; /* Scroll horizontal si besoin */
        white-space: nowrap;
        border-top: 1px solid #eee;
        scrollbar-width: thin;
    }
    .chat-suggestions::-webkit-scrollbar { height: 4px; }
    .chat-suggestions::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }

    .suggestion-chip {
        flex-shrink: 0;
        background-color: white;
        border: 1px solid var(--chat-primary);
        color: var(--chat-primary);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .suggestion-chip:hover {
        background-color: var(--chat-primary);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>

<script>
    // Liste des clés de cookies standardisées
    const cookieKeys = ['cookie-functional', 'cookie-statistics', 'cookie-marketing', 'cookie-analytics'];

    function openCookieModal(e) {
        if(e) e.preventDefault();
        document.getElementById('cookie-modal').style.display = 'flex';
        // On charge l'état actuel
        cookieKeys.forEach(restoreCheckbox);
    }

    function closeCookieModal() { document.getElementById('cookie-modal').style.display = 'none'; }
    
    function saveCookies() {
        cookieKeys.forEach(saveCheckbox);
        localStorage.setItem('cookie_consent_date', new Date().toISOString());
        closeCookieModal();
    }

    function saveCheckbox(id) {
        const el = document.getElementById(id);
        if(el) localStorage.setItem(id, el.checked);
    }

    function restoreCheckbox(id) {
        const saved = localStorage.getItem(id);
        const el = document.getElementById(id);
        if (saved !== null && el) {
            el.checked = (saved === 'true');
        }
    }

    // Gestion de l'affichage des descriptions
    function toggleDetails(id) {
        const desc = document.getElementById(id);
        if(desc.style.display === 'none' || desc.style.display === '') {
            desc.style.display = 'block';
        } else {
            desc.style.display = 'none';
        }
    }
</script>

<?php if (!isset($_SESSION['user_id'])) : ?>
    <script>
        localStorage.removeItem('chatbot_history');
        console.log("Utilisateur déconnecté : Historique du chat effacé.");
    </script>
<?php endif; ?>

<?php if (isset($_SESSION['user_id'])) : ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const widget = document.getElementById('chatbot-widget');
        if(!widget) return; 

        // DOM Elements
        const launcherBtn = document.getElementById('chat-launcher-btn');
        const chatWindow = document.getElementById('chat-window');
        const closeBtn = document.getElementById('chat-close-btn');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('chat-send-btn');
        const messagesContainer = document.getElementById('chat-messages');
        const iconOpen = document.querySelector('.icon-open');
        const iconClose = document.querySelector('.icon-close');

        // Storage
        const STORAGE_KEY = 'chatbot_history';
        let conversationHistory = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];

        // Render Initial History
        function renderHistory() {
            if (conversationHistory.length > 0) {
                messagesContainer.innerHTML = ''; 
                conversationHistory.forEach(msg => {
                    const sender = (msg.role === 'user') ? 'user' : 'bot';
                    addMessage(msg.content, sender, false, false);
                });
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }
        renderHistory();

        // Toggle
        function toggleChat() {
            const isHidden = chatWindow.classList.contains('chat-hidden');
            if (isHidden) {
                chatWindow.classList.remove('chat-hidden');
                iconOpen.style.display = 'none';
                iconClose.style.display = 'block';
                setTimeout(() => chatInput.focus(), 300);
            } else {
                chatWindow.classList.add('chat-hidden');
                iconOpen.style.display = 'block';
                iconClose.style.display = 'none';
            }
        }
        launcherBtn.addEventListener('click', toggleChat);
        closeBtn.addEventListener('click', toggleChat);

        // --- GESTION DES CLICS SUR LES SUGGESTIONS ---
        const suggestionBtns = document.querySelectorAll('.suggestion-chip');
        suggestionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // On met le texte du bouton dans l'input
                chatInput.value = this.textContent;
                // On déclenche l'envoi
                handleSend();
            });
        });

        // SEND
        async function handleSend() {
            const text = chatInput.value.trim();
            if (text === "") return;

            // 1. User Message
            addMessage(text, 'user');
            conversationHistory.push({ role: "user", content: text });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(conversationHistory));

            chatInput.value = '';
            chatInput.disabled = true;

            // 2. Loader
            const loadingId = addMessage("", 'bot', true); 

            try {
                const response = await fetch('../api/chatbot.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ history: conversationHistory })
                });

                if (!response.ok) throw new Error('Erreur réseau');
                const data = await response.json();
                
                // 3. Bot Response
                updateMessage(loadingId, data.reply);
                conversationHistory.push({ role: "assistant", content: data.reply });
                localStorage.setItem(STORAGE_KEY, JSON.stringify(conversationHistory));

            } catch (error) {
                console.error(error);
                updateMessage(loadingId, "Désolé, je n'arrive pas à réfléchir pour le moment.");
            } finally {
                chatInput.disabled = false;
                chatInput.focus();
            }
        }

        // Add Message
        function addMessage(text, sender, isLoading = false, doScroll = true) {
            const div = document.createElement('div');
            div.classList.add('message', sender === 'user' ? 'user-message' : 'bot-message');
            
            const id = 'msg-' + Date.now() + Math.random();
            div.id = id;

            if(isLoading) {
                div.innerHTML = `<div class="typing-indicator"><div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div></div>`;
            } else {
                div.innerHTML = text.replace(/\n/g, '<br>');
            }

            messagesContainer.appendChild(div);
            if(doScroll) messagesContainer.scrollTop = messagesContainer.scrollHeight;
            return id;
        }

        // Update Message
        function updateMessage(id, newText) {
            const messageDiv = document.getElementById(id);
            if (messageDiv) {
                messageDiv.innerHTML = newText.replace(/\n/g, '<br>');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }

        sendBtn.addEventListener('click', handleSend);
        chatInput.addEventListener('keypress', (e) => { if(e.key === 'Enter') handleSend(); });
    });
</script>

<div id="chatbot-widget">
    <div id="chat-window" class="chat-hidden">
        <div class="chat-header">
            <div style="display:flex; align-items:center; gap:10px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                    <circle cx="12" cy="5" r="2"></circle>
                    <path d="M12 7v4"></path>
                    <line x1="8" y1="16" x2="8" y2="16"></line>
                    <line x1="16" y1="16" x2="16" y2="16"></line>
                </svg>
                Assistant
            </div>
            <button id="chat-close-btn">&times;</button>
        </div>
        
        <div id="chat-messages" class="chat-messages">
            <div class="message bot-message">
                Bonjour <?php echo htmlspecialchars($_SESSION['user_prenom'] ?? $_SESSION['user_nom'] ?? ''); ?> ! 👋<br>Je suis l'assistant virtuel. Posez-moi une question sur les aides !
            </div>
        </div>

        <div class="chat-suggestions">
            <button class="suggestion-chip">C'est quoi le GIR ?</button>
            <button class="suggestion-chip">Quelles sont les aides ?</button>
            <button class="suggestion-chip">Comment utiliser le simulateur ?</button>
        </div>

        <div class="chat-input-area">
            <input type="text" id="chat-input" placeholder="Votre message..." autocomplete="off">
            <button id="chat-send-btn">➤</button>
        </div>
    </div>

    <button id="chat-launcher-btn">
        <span class="icon-open">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                <circle cx="12" cy="5" r="2"></circle>
                <path d="M12 7v4"></path>
                <line x1="8" y1="16" x2="8" y2="16"></line>
                <line x1="16" y1="16" x2="16" y2="16"></line>
            </svg>
        </span>
        <span class="icon-close" style="display:none;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </span>
        <span class="chat-btn-text">Assistant Virtuel</span>
    </button>
</div>
<?php endif; ?>
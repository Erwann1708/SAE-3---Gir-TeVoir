<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - GIR & te voir</title>

    <link rel="stylesheet" href="../view/design/faqstyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>

<body>

<?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menu.view.php'); 
?>

<main class="content-area">

<?php if (isset($_SESSION['feedback'])): ?>
    <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
        <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
    </div>
    <?php unset($_SESSION['feedback']); ?>
<?php endif; ?>

<nav class="breadcrumb">
    <a href="../controler/home.ctrl.php">Accueil</a> 
    <span class="separator">></span> 
    <span class="current">FAQ</span>
</nav>

<section class="intro-card">
    <div class="intro-content">
        <img src="https://cdn-icons-png.flaticon.com/512/4086/4086679.png" alt="Personne avec question" class="intro-img">
        <div class="intro-text">
            <h3>Posez des questions !</h3>
            <p style="opacity:0.9; font-size:0.9rem;">
                On est là pour vous aider.
            </p>
        </div>
    </div>
</section>

<article class="faq-article">
    <h2>Foire aux questions</h2>

    <div class="faq-item">
        <button class="faq-question">Comment inviter un proche à rejoindre ma famille GIR & te voir ?</button>
        <div class="faq-answer">
            <p>Pour ajouter un membre dans votre famille vous devez l'inviter dans l'onglet "Mon compte" puis "Ajouter un membre". Entrez son adresse mail et il recevra un code de famille à rentrer lors de l'inscription. Une fois l'inscription validée, il apparaîtra automatiquement dans votre famille.</p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">J’ai oublié mon mot de passe</button>
        <div class="faq-answer">
            <p>Utilisez le lien « Mot de passe oublié » sur la page de connexion.</p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">Qu'est-ce que le Groupe Iso-Ressources (GIR) ?</button>
        <div class="faq-answer">
            <p>C’est une classification de l’autonomie des personnes âgées ou dépendantes créée pour évaluer le niveau de dépendance et déterminer les aides financières et humaines nécessaires. <br>
            - <strong>GIR 1 </strong>: Personnes âgées confinées au lit, dont les fonctions mentales sont gravement altérées et qui nécessitent une présence indispensable et continue d’intervenants.<br>
            - <strong>GIR 2 </strong>: Personnes confinées au lit ou au fauteuil, dont les fonctions mentales restent partiellement intactes et qui ont besoin d’aide pour la plupart des activités quotidiennes.<br>
            - <strong>GIR 3 </strong>: Personnes âgées ayant conservé tout ou partie de leur autonomie mentale, partiellement leur autonomie locomotrice, mais qui nécessitent quotidiennement et plusieurs fois par jour des aides pour leur autonomie corporelle.<br>
            - <strong>GIR 4 </strong>: Personnes sans problème de mobilité mais nécessitant de l’aide pour les activités corporelles et pour les repas.<br>
            - <strong>GIR 5 </strong>: Personnes assurant seules leurs déplacements à l’intérieur de leur logement, s’alimentant et s’habillant seules. Elles peuvent avoir besoin d’une aide ponctuelle pour la toilette et les activités domestiques. <br>
            - <strong>GIR 6 </strong>: Personnes autonomes pour tous les actes discriminants de la vie courante.
        </p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">Est-ce que je peut inviter plusieurs personnes aidées dans ma famille GIR & te voir ?</button>
        <div class="faq-answer">
            <p>Non, une famille GIR & te voir est conçue pour répondre aux démarches budgétaires et administratives d'une seule personne aidée. Si vous souhaitez suivre les démarches d'une autre personne, vous pouvez créer une nouvelle famille en tant qu'aidant administrateur dans l'onglet "Mon compte".</p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">Mes données sont-elles vraiment protégées sur le site GIR & te voir ?</button>
        <div class="faq-answer">
            <p>Oui, vos données sont protégées dans notre application. Nous ne faisons pas de publicité personnalisée et nous ne revendons pas vos informations.</p>
        </div>
    </div>
</article>

<section class="card-chat-card">
    <div class="card-header purple-header">
        <h3 class="card-title" style="display: flex; align-items: center; gap: 10px;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                <circle cx="12" cy="5" r="2"></circle>
                <path d="M12 7v4"></path>
                <line x1="8" y1="16" x2="8" y2="16"></line>
                <line x1="16" y1="16" x2="16" y2="16"></line>
            </svg>
            Assistant Virtuel
        </h3>
    </div>

    <div class="chat-area">
        <div class="chat-messages" id="faq-chat-messages" style="height: 350px; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 10px;">
            <div class="message bot-message" style="background-color: #f1f2f6; color: #333; padding: 10px 15px; border-radius: 15px; border-bottom-left-radius: 2px; align-self: flex-start; max-width: 80%;">
                Posez-moi une question sur vos aides, je connais tout le site !
            </div>
        </div>

        <div class="chat-input-wrapper">
            <input type="text" id="faq-chat-input" placeholder="Écrivez votre message…">
            <button class="btn-send" id="faq-chat-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</section>

<article class="support-article">
    <h2>Besoin d’aide ?</h2>
    <p>Si vous ne trouvez pas la réponse à votre question, n’hésitez pas à contacter notre support.</p>
    <a target="_blank" href="../controler/contact.ctrl.php" class="btn-support">Contacter le support</a>
</article>

</main>

<script>
// Gestion de l'accordéon FAQ
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        question.nextElementSibling.classList.toggle('open');
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Éléments du grand chatbot
    const faqMessagesContainer = document.getElementById('faq-chat-messages');
    const faqInput = document.getElementById('faq-chat-input');
    const faqSendBtn = document.getElementById('faq-chat-send');

    if (!faqInput) return; // Sécurité si les éléments ne sont pas trouvés

    const STORAGE_KEY = 'chatbot_history';
    let conversationHistory = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];

    // 1. Afficher l'historique au chargement
    function renderFaqHistory() {
        if (conversationHistory.length > 0) {
            faqMessagesContainer.innerHTML = ''; 
            conversationHistory.forEach(msg => {
                const sender = (msg.role === 'user') ? 'user' : 'bot';
                addFaqMessage(msg.content, sender, false, false);
            });
            faqMessagesContainer.scrollTop = faqMessagesContainer.scrollHeight;
        }
    }
    renderFaqHistory();

    // 2. Gestion de l'envoi
    async function handleFaqSend() {
        const text = faqInput.value.trim();
        if (text === "") return;

        // Afficher User
        addFaqMessage(text, 'user');
        
        // Sauvegarder
        conversationHistory.push({ role: "user", content: text });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(conversationHistory));

        faqInput.value = '';
        faqInput.disabled = true;

        // Loader
        const loadingId = addFaqMessage("", 'bot', true);

        try {
            // Appel API (Même cerveau que le footer)
            const response = await fetch('../api/chatbot.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ history: conversationHistory })
            });

            if (!response.ok) throw new Error('Erreur réseau');
            const data = await response.json();
            
            // Afficher Bot
            updateFaqMessage(loadingId, data.reply);

            // Sauvegarder
            conversationHistory.push({ role: "assistant", content: data.reply });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(conversationHistory));

        } catch (error) {
            console.error(error);
            updateFaqMessage(loadingId, "Désolé, une erreur est survenue.");
        } finally {
            faqInput.disabled = false;
            faqInput.focus();
        }
    }

    // 3. Fonction d'ajout visuel (Styles inline pour matcher le design FAQ)
    function addFaqMessage(text, sender, isLoading = false, doScroll = true) {
        const div = document.createElement('div');
        div.style.maxWidth = "80%";
        div.style.padding = "10px 15px";
        div.style.borderRadius = "15px";
        div.style.fontSize = "14px";
        div.style.lineHeight = "1.5";
        
        if (sender === 'user') {
            div.style.backgroundColor = "#6c5ce7"; // Violet App
            div.style.color = "white";
            div.style.alignSelf = "flex-end"; // Droite (Flexbox)
            div.style.borderBottomRightRadius = "2px";
        } else {
            div.style.backgroundColor = "#f1f2f6"; // Gris clair
            div.style.color = "#333";
            div.style.alignSelf = "flex-start"; // Gauche (Flexbox)
            div.style.borderBottomLeftRadius = "2px";
        }

        const id = 'faq-msg-' + Date.now() + Math.random();
        div.id = id;

        if(isLoading) {
            // Reprise de l'animation CSS définie dans footer.view.php (car footer inclus)
            div.innerHTML = `<div class="typing-indicator"><div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div></div>`;
        } else {
            div.innerHTML = text.replace(/\n/g, '<br>');
        }

        faqMessagesContainer.appendChild(div);
        if(doScroll) faqMessagesContainer.scrollTop = faqMessagesContainer.scrollHeight;
        return id;
    }

    function updateFaqMessage(id, newText) {
        const messageDiv = document.getElementById(id);
        if (messageDiv) {
            messageDiv.innerHTML = newText.replace(/\n/g, '<br>');
            faqMessagesContainer.scrollTop = faqMessagesContainer.scrollHeight;
        }
    }

    faqSendBtn.addEventListener('click', handleFaqSend);
    faqInput.addEventListener('keypress', (e) => { if(e.key === 'Enter') handleFaqSend(); });
});
</script>

<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
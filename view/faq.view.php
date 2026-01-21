<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - GIR & te voir</title>

    <link rel="stylesheet" href="../view/design/faqstyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../view/design/mainstyle.css?v=<?php echo time(); ?>"> 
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
            <img src="https://cdn-icons-png.flaticon.com/512/4086/4086679.png" alt="Question" class="intro-img">
            <div class="intro-text">
                <h3>Posez des questions !</h3>
                <p style="opacity:0.9; font-size:0.9rem;">
                    Consultez les réponses fréquentes ou demandez à notre assistant.
                </p>
            </div>
        </div>
    </section>

    <article class="faq-article">
        <h2>Foire aux questions</h2>

        <div class="faq-item">
            <button class="faq-question">Qu'est-ce qu'une famille GIR & te voir ?</button>
            <div class="faq-answer">
                <p>Une famille Gir&TeVoir, c'est un moyen pour vous de centraliser vos informations avec des membres de votre famille/ami·e·s. Grâce à cette famille, plus besoin de courir après les documents chez l'un et les documents chez l'autre : tout est au même endroit.</p>
            </div>
        </div>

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
                                           Personnes dont les fonctions mentales sont altérées, mais qui peuvent encore se déplacer seules.<br>
                - <strong>GIR 3 </strong>: Personnes âgées ayant conservé tout ou partie de leur autonomie mentale, partiellement leur autonomie locomotrice, mais qui nécessitent quotidiennement et plusieurs fois par jour des aides pour leur autonomie corporelle.<br>
                - <strong>GIR 4 </strong>: Personnes sans problème de mobilité mais nécessitant de l’aide pour les activités corporelles et pour les repas.<br>
                                           Personnes qui ne peuvent pas se lever seules mais qui, une fois debout, peuvent se déplacer dans leur logement. Elles ont parfois besoin d’aide pour la toilette et l’habillage, mais elles s’alimentent en général seules.<br>
                - <strong>GIR 5 </strong>: Personnes assurant seules leurs déplacements à l’intérieur de leur logement, s’alimentant et s’habillant seules. Elles peuvent avoir besoin d’une aide ponctuelle pour la toilette et les activités domestiques (préparation des repas, ménage…). <br>
                - <strong>GIR 6 </strong>: Personnes autonomes pour tous les actes discriminants de la vie courante. Elles peuvent avoir besoin d’une aide ponctuelle pour les activités domestiques.   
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

    <section class="card-chat-card" style="margin-top: 40px; border: 1px solid #e0e0e0; border-radius: 15px; overflow: hidden; background: white;">
        <div class="card-header purple-header" style="background: linear-gradient(135deg, #6c5ce7, #a29bfe); padding: 15px 20px; color: white;">
            <h3 class="card-title" style="display: flex; align-items: center; gap: 10px; margin: 0; font-size: 1.1rem;">
                <i class="fa-solid fa-robot"></i>
                Assistant Virtuel
            </h3>
        </div>

        <div class="chat-area" style="background: #f9f9f9;">
            
            <div id="faq-chat-messages" style="height: 350px; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px; scrollbar-width: thin;">
            </div>

            <div class="chat-suggestions" style="padding: 10px 15px; background: white; border-top: 1px solid #eee; display: flex; gap: 10px; overflow-x: auto;">
                <button class="suggestion-chip" onclick="sendFaqSuggestion('C\'est quoi le GIR ?')">C'est quoi le GIR ?</button>
                <button class="suggestion-chip" onclick="sendFaqSuggestion('Quelles sont les aides ?')">Quelles sont les aides ?</button>
                <button class="suggestion-chip" onclick="sendFaqSuggestion('Comment utiliser le simulateur ?')">Simulateur</button>
            </div>

            <div class="chat-input-wrapper" style="padding: 15px; background: white; border-top: 1px solid #eee; display: flex; gap: 10px;">
                <input type="text" id="faq-chat-input" placeholder="Écrivez votre message..." style="flex: 1; padding: 12px 15px; border-radius: 25px; border: 1px solid #ddd; outline: none;">
                <button id="faq-chat-send" style="background: #6c5ce7; color: white; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </section>

    <article class="support-article">
        <h2>Besoin d’aide supplémentaire ?</h2>
        <a href="../controler/contact.ctrl.php" class="btn-support">Contacter le support</a>
    </article>

</main>

<style>
    .suggestion-chip {
        background: white; border: 1px solid #6c5ce7; color: #6c5ce7;
        padding: 5px 12px; border-radius: 15px; font-size: 0.85rem; cursor: pointer; white-space: nowrap; transition: 0.2s;
    }
    .suggestion-chip:hover { background: #6c5ce7; color: white; }
    
    .msg-bubble { max-width: 80%; padding: 10px 15px; border-radius: 15px; font-size: 0.95rem; line-height: 1.4; }
    .msg-bot { background: white; border-bottom-left-radius: 2px; color: #333; align-self: flex-start; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .msg-user { background: #6c5ce7; border-bottom-right-radius: 2px; color: white; align-self: flex-end; }
</style>

<script>
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        question.nextElementSibling.classList.toggle('open');
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const container = document.getElementById('faq-chat-messages');
    const input = document.getElementById('faq-chat-input');
    const sendBtn = document.getElementById('faq-chat-send');
    const STORAGE_KEY = 'chatbot_history';

    function loadHistory() {
        const history = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        container.innerHTML = ''; 
        
        if (history.length === 0) {
            addBubble("Bonjour ! Je suis l'assistant virtuel. Posez-moi une question !", 'bot');
        } else {
            history.forEach(msg => {
                const role = (msg.role === 'user') ? 'user' : 'bot';
                addBubble(msg.content, role);
            });
        }
        scrollToBottom();
    }

    //Ajouter une bulle visuelle
    function addBubble(text, role) {
        const div = document.createElement('div');
        div.classList.add('msg-bubble', role === 'user' ? 'msg-user' : 'msg-bot');
        div.innerHTML = text.replace(/\n/g, '<br>');
        container.appendChild(div);
        scrollToBottom();
    }

    function scrollToBottom() {
        container.scrollTop = container.scrollHeight;
    }

    //Envoyer un message (Logique partagée)
    async function handleSend() {
        const text = input.value.trim();
        if (!text) return;

        // Affichage User
        addBubble(text, 'user');
        input.value = '';

        // Sauvegarde LocalStorage (Pour que le footer le voit aussi)
        let history = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        history.push({ role: "user", content: text });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(history));

        // Loader temporaire
        const loaderDiv = document.createElement('div');
        loaderDiv.classList.add('msg-bubble', 'msg-bot');
        loaderDiv.innerHTML = '<i class="fa-solid fa-ellipsis fa-fade"></i>';
        container.appendChild(loaderDiv);
        scrollToBottom();

        try {
            // Appel API
            const response = await fetch('../api/chatbot.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ history: history })
            });
            const data = await response.json();

            // Supprimer loader
            loaderDiv.remove();

            // Affichage Bot
            addBubble(data.reply, 'bot');

            // Sauvegarde Bot
            history.push({ role: "assistant", content: data.reply });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(history));


            window.dispatchEvent(new Event('storage'));

        } catch (e) {
            loaderDiv.innerHTML = "Erreur de connexion...";
        }
    }

    // Écouteurs
    sendBtn.addEventListener('click', handleSend);
    input.addEventListener('keypress', (e) => { if(e.key === 'Enter') handleSend(); });

    // Fonction globale pour les chips
    window.sendFaqSuggestion = function(text) {
        input.value = text;
        handleSend();
    };

    // Charger au démarrage
    loadHistory();
});
</script>

<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
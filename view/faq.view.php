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

<!-- INTRO -->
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

<!-- FAQ -->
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

<!-- CHATBOT -->
<section class="card-chat-card">
    <div class="card-header purple-header">
        <h3 class="card-title">
            <span style="font-size:1.2em;">🤖</span> Assistant Virtuel
        </h3>
    </div>

    <div class="chat-area">
        <div class="chat-messages">
            <p>Posez-moi une question sur vos aides…</p>
        </div>

        <div class="chat-input-wrapper">
            <input type="text" placeholder="Écrivez votre message…">
            <button class="btn-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</section>

<!-- SUPPORT -->
<article class="support-article">
    <h2>Besoin d’aide ?</h2>
    <p>
        Si vous ne trouvez pas la réponse à votre question,
        n’hésitez pas à contacter notre support.
    </p>

    <a  target="_blank" href="../controler/contact.ctrl.php" class="btn-support">
        Contacter le support
    </a>
</article>

</main>

<script>
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        question.nextElementSibling.classList.toggle('open');
    });
});
</script>
<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/mainstyle.css">
</head>

<body>
    <article id = "cookie">

    <div id ="popup">
        <h2>Choix des cookies</h2>
        <p>
        Le site internet <strong>GIR &amp; te voir</strong> souhaite utiliser vos données
        pour le bon fonctionnement de l'application.
        Pour plus d'information, consultez les
        <a href="/view/CGU.view.php" target="_blank">conditions générales d'utilisation</a>.
        </p>
        <form class="cgu">

            <div class="cgu-checkbox">

                <label class="cgu-line">
                    <input type="checkbox" name="read" required>
                    J’ai lu et j’accepte les CGU
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="necessary" required>
                    <strong>Acctepter les cookies nécessaires : </strong>Les cookies nécessaires sont cruciaux pour les fonctions de base du site Web.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="functional">
                    <strong>Acctepter les cookies fonctionnels : </strong>Les cookies fonctionnels permettent d'exécuter certaines fonctionnalités.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="performance">
                    <strong>Acctepter les cookies de performances : </strong>Les cookies de performance sont utilisés pour analyser les performances.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="ads">
                    <strong>Acctepter les cookies de publicité :</strong> Les cookies de publicité sont utilisés pour fournir des publicités personnalisées.
                </label>
            </div>

            <div class="cgu-buttons">
                <button type="submit" class="btn-primary">
                Valider
                </button>

                <button type="button" class="btn-refuse">
                Refuser
                </button>
            </div>
        </form>
    </div>
</article>




    <header class="main-header">
        <div class="header-content">
            <div class="avatar">
                <img src="../view/img/logo_app.png" alt="Logo GIR & te voir">
            </div>
            <div class="header-text">
                <h1 class="title">GIR &amp; te voir</h1>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="intro-section">
            <h2 class="main-intro">Ici, pour accéder à votre compte GIR & te voir</h2>
            <p class="sub-intro">Suivez vos démarches administratives, vos dépenses et simulez votre position face aux aides disponibles</p>
        </div>

        <div class="button-container">
            <div class="auth-column">
                <p class="auth-label">Vous ne possédez pas encore un compte</p>
                <form action="/controler/choixInscription.ctrl.php">
                    <button class="btn primary">S'inscrire</button>
                </form>
            </div>

            <div class="auth-column">
                <p class="auth-label">Vous avez déjà un compte</p>
                <form action="/controler/login.ctrl.php">
                    <button class="btn secondary">Se connecter</button>
                </form>
            </div>
        </div>
    </div>


    <script src="../js/popUp.view.js"></script>

</body>
</html>
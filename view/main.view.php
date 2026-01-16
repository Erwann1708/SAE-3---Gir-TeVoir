<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/mainstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>

<body>
    <?php /****Pour les feedback****/
    if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']);?>
    <?php endif; ?>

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

<script src="/js/feedback.js"></script>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
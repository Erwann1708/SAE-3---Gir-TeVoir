<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIR & te voir - Accueil</title>
    <link rel="stylesheet" href="../view/design/mainstyle.css">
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
        <a href="#" class="header-logo">
            <img src="../view/img/logo_app.png" alt="Logo Paresseux">
            <span>GIR & te voir</span>
        </a>
    </header>

    <div class="container">
        
        <div class="intro-section">
            <h1>L'application qui soutien les aidants familiaux</h1>
            <p>Centralisez vos démarches administratives, budgétaires et simulez votre situation autour de l’accompagnement d’un proche agé en perte d’autonomie.</p>
        </div>

        <div class="button-container">
            
            <div class="action-group">
                <span class="action-label">Vous ne possédez pas encore un compte</span>
                <a href="../controler/choixInscription.ctrl.php" class="btn-main">
                    S'inscrire
                </a>
            </div>

            <div class="action-group">
                <span class="action-label">Vous avez déjà un compte</span>
                <a href="../controler/login.ctrl.php" class="btn-main">
                    Se connecter
                </a>
            </div>

        </div>

    </div>

<script src="/js/feedback.js"></script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
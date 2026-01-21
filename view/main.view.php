<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIR & te voir - Accueil</title>
    <link rel="stylesheet" href="../view/design/mainstyle.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']);?>
    <?php endif; ?>

    <header class="main-header">
        <a href="#" class="header-logo">
            <img src="../view/img/logo_app.png" alt="Logo GIR">
            <span>GIR & te voir</span>
        </a>
    </header>

    <div class="container main-content">
        
        <section class="intro-section">
            <div class="badge-new">Application pour aidants familiaux</div>
            <h1>Simplifiez l'accompagnement de vos proches</h1>
            <p>Une solution unique pour centraliser les démarches administratives, gérer le budget et coordonner la famille autour de la personne aidée.</p>
        </section>

        <section class="features-grid">
            
            <div class="feature-card">
                <div class="icon-box bg-purple-light">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <h3>Simulateur d'aides</h3>
                <p>Évaluez rapidement le GIR et l'éligibilité aux aides financières en quelques clics.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-orange-light">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <h3>Gestion du Budget</h3>
                <p>Suivez les dépenses partagées et visualisez la répartition du budget mensuel en temps réel.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-blue-light">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3>Documents & Famille</h3>
                <p>Stockez les pièces justificatives et partagez-les facilement avec les membres de la famille.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-green-light">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <h3>Suivi & Alertes</h3>
                <p>Recevez des rappels automatiques pour ne manquer aucun renouvellement de dossier.</p>
            </div>

        </section>

        <div class="button-container">
            <div class="action-group">
                <span class="action-label">Nouveau ici ?</span>
                <a href="../controler/choixInscription.ctrl.php" class="btn-main">
                    Créer un compte
                </a>
            </div>

            <div class="action-group">
                <span class="action-label">Déjà inscrit ?</span>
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
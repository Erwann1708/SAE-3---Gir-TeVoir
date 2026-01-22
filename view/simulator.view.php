<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulateur - GIR & te voir</title>
  <link rel="stylesheet" href="../view/design/simulatorstyle.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menu.view.php'); 
  ?>

  <main class="content-area">
    
    <nav class="breadcrumb">
        <a href="../controler/home.ctrl.php">Accueil</a> 
        <span class="separator">></span> 
        <span class="current">Simulateur</span>
    </nav>

    <div class="simulator-card-center">
      
      <div class="hero-icon">
        <i class="fas fa-search-dollar"></i>
      </div>

      <div class="welcome-section">
        <h2 class="main-question">Découvrez vos droits en 2 minutes</h2>
        
        <p class="sub-text">
            Répondez à quelques questions simples pour identifier les aides financières adaptées à votre situation (APA, PCH, APL, etc.).
        </p>

        <div class="actions">
          <a href="../controler/question.ctrl.php" class="btn btn-start">
            C'est parti <i class="fas fa-arrow-right"></i>
          </a>
          
          <a href="../controler/home.ctrl.php" class="btn btn-cancel">
            Retour à l'accueil
          </a>
        </div>
      </div>
    </div>

  </main>
  <?php// include_once(__DIR__ . '/debug_perf.php'); ?>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulateur - GIR & te voir</title>
  <link rel="stylesheet" href="../view/design/simulatorstyle.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

  <?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menu.view.php'); 
  ?>

  <main class="content-area">
    <div class="simulator-box">
      <nav class="breadcrumb">
        <a href="../controler/home.ctrl.php">Accueil</a> 
        <span class="separator">></span> 
        <span class="current">Simulateur</span>
      </nav>

      <div class="welcome-section">
        <h2 class="main-question">Prêt à déterminer les aides auxquelles vous avez droit ?</h2>

        <div class="actions">
          <a href="../controler/question.ctrl.php" class="btn btn-start">Oui, je commence</a>
          
          <a href="../controler/home.ctrl.php" class="btn btn-cancel">
            <span class="icon-close">✖</span> Non, revenir à l’accueil
          </a>
        </div>
      </div>
    </div>
  </main>

  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
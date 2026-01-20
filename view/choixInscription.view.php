<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenue - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/loginstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menuSimple.view.php'); 
   ?>
<body>

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Dans quel cas êtes vous ?</h2>

    <form class="form" action="/controler/choixInscription.ctrl.php" method="POST">
      <p><em>Je veux créer mon compte et ma famille GIR & te voir</em></p>
      <button class="btn-primary" type="submit" name="choice" value="new">
        Je suis nouveau ici
      </button>
      </form>
      <p>___________________________________________________________</p>

      <form class="form" action="/controler/choixInscription.ctrl.php" method="POST">
      <p><em>Je veux créer mon compte pour rejoindre ma famille GIR & te voir</em></p>
      <button class="btn-primary" type="submit" name="choice" value="join">
        Je veux rejoindre une famille
      </button>

    </form>
  </div>
  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>

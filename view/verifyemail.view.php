<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vérification Email - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/verifymailstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menuSimple.view.php'); 
    ?>
<body>

  <div class="container">
    <a href="/controler/createaccount.ctrl.php" class="back-button">⬅️</a>

    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Vérifions votre Email</h2>

    <div class="email-icon">
      <img src="https://cdn-icons-png.flaticon.com/512/561/561127.png" alt="Email">
    </div>

    <p class="instruction-text">
      Un code de vérification vous a été envoyé sur votre adresse mail
    </p>

    <form class="form">
      <div class="code-container">
        <input type="text" class="code-input" maxlength="1" placeholder="">
        <input type="text" class="code-input" maxlength="1" placeholder="">
        <input type="text" class="code-input" maxlength="1" placeholder="">
        <input type="text" class="code-input" maxlength="1" placeholder="">
      </div>

      <p class="resend-text">
        Vous n’avez rien reçu ? <a href="#"><strong>Renvoyer</strong></a>
      </p>

      <button class="btn primary" type="submit">Vérifier le mail</button>
    </form>
  </div>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
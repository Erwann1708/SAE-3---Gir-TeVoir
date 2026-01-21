<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - GIR & te voir</title>
  <link rel="stylesheet" href="../view/design/loginstyle.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menuSimple.view.php'); 
?>

<body>
  <div class="container">
    
    <div class="back-link-container">
        <a href="../controler/main.ctrl.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Retour à l'accueil
        </a>
    </div>

    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Se connecter</h2>

    <?php if (isset($erreur) && $erreur !== ""): ?>
        <p style="color: #ff4d4d; text-align: center; font-weight: bold; background: rgba(255, 77, 77, 0.1); padding: 10px; border-radius: 8px;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>
    
    <form class="form" action="../controler/login.ctrl.php" method="POST">
      <div class="input-group">
        <span class="icon"><i class="fa-regular fa-envelope"></i></span>
        <input type="email" name="mail" placeholder="Adresse mail" required value="<?= isset($saisie['mail']) ? htmlspecialchars($saisie['mail']) : '' ?>">
      </div>

      <div class="input-group">
        <span class="icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" name="mdp" placeholder="Mot de passe" required>
      </div>

      <div class="remember-me">
        <input type="checkbox" id="remember" name="seRappeler">
        <label for="remember">Se rappeler du mot de passe</label>
      </div>

      <button class="btn-primary" type="submit" name="submit">Se connecter</button>

      <div class="footer-links">
          <p class="footer-text">
              Pas de compte ? 
              <a href="../controler/choixInscription.ctrl.php" class="link-signup"><strong>S'inscrire</strong></a>
          </p>

          <p class="footer-text separator-top">
              Vous avez un code d'invitation ?<br>
              <a href="../controler/joinaccount.ctrl.php" class="link-gift">
                  <i class="fa-solid fa-gift"></i> Rejoindre une famille
              </a>
          </p>
      </div>

    </form>
  </div>

  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
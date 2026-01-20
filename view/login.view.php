<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - GIR & te voir</title>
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
    <h2 class="subtitle">Se connecter</h2>

    <?php if (isset($erreur) && $erreur !== ""): ?>
        <p style="color: #ff4d4d; text-align: center; font-weight: bold;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    
    <form class="form" action="../controler/login.ctrl.php" method="POST">
      <div class="input-group">
        <span class="icon">✉️</span>
        <input type="email" name="mail" placeholder="Adresse mail" required value="<?= isset($saisie['mail']) ? htmlspecialchars($saisie['mail']) : '' ?>">
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="mdp" placeholder="Mot de passe" required>
      </div>

      <div class="remember-me">
        <input type="checkbox" id="remember" name="seRappeler">
        <label for="remember">Se rappeler du mot de passe</label>
      </div>

      <button class="btn-primary" type="submit" name="submit">Se connecter</button>

      <div class="footer-links" style="text-align: center; margin-top: 20px;">
          
          <p class="footer-text" style="margin-bottom: 10px;">
              Pas de compte ? 
              <a href="/controler/choixInscription.ctrl.php"><strong>S'inscrire</strong></a>
          </p>

          <p class="footer-text" style="font-size: 0.9em; border-top: 1px solid #eee; padding-top: 10px;">
              Vous avez un code d'invitation ?<br>
              <a href="/controler/joinaccount.ctrl.php" style="color: #6c5ce7; font-weight: bold; text-decoration: none;">
                  🎁 Rejoindre une famille
              </a>
          </p>
      
      </div>

    </form>
  </div>
  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
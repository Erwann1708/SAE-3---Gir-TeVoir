<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/createaccountstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">S’inscrire</h2>

    <form class="form" action="/view/verifyemail.view.php">
      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" placeholder="Prénom" required>
      </div>

      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" placeholder="Nom" required>
      </div>

      <div class="input-group">
        <span class="icon">📧</span>
        <input type="email" placeholder="Email" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" placeholder="Mot de passe" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" placeholder="Confirmer le mot de passe" required>
      </div>

      <button class="btn primary" type="submit">S’inscrire</button>

      
    </form>
    <p class="footer-text">Vous avez déjà un compte ? <a href="/controler/login.ctrl.php"><strong>Se connecter</strong></a></p>
  </div>

  <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
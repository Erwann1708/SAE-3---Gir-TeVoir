<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/loginstyle.css">
</head>
<body>

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Se connecter</h2>

    <form class="form" action="/controler/choixFamille.ctrl.php" method="POST">
      <div class="input-group">
        <span class="icon">✉️</span>
        <input type="email" name='mail' placeholder="Adresse mail" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name='mdp' placeholder="Mot de passe" required>
      </div>

      <div class="remember-me">
        <input type="checkbox" id="remember"name='seRappeler'>
        <label for="remember">Se rappeler du mot de passe</label>
      </div>

      <button class="btn-primary" type="submit" name ='submit'>Se connecter</button>

      <p class="footer-text">Pas de compte ?<a href="/controler/choixInscription.ctrl.php"><strong> S'inscrire</strong></a></p>
    </form>
  </div>

</body>
</html>
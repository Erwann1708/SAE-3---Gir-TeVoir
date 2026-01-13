<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/createaccountstyle.css">
</head>
<body>
  <article id = "cookie">
    <div id ="popup">
        <h2>Choix des cookies</h2>
        <p>
        Le site internet <strong>GIR &amp; te voir</strong> souhaite utiliser vos données
        pour le bon fonctionnement de l'application.
        Pour plus d'information, consultez les
        <a href="/view/CGU.view.php" target="_blank">conditions générales d'utilisation</a>.
        </p>

        <form class="cgu" method="POST">
            <div class="cgu-checkbox">
                <label class="cgu-line">
                    <input type="checkbox" name="read" required>
                    J’ai lu et j’accepte les CGU
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="necessary" required>
                    <strong>Acctepter les cookies nécessaires : </strong>Les cookies nécessaires sont cruciaux pour les fonctions de base du site Web.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="functional">
                    <strong>Acctepter les cookies fonctionnels : </strong>Les cookies fonctionnels permettent d'exécuter certaines fonctionnalités.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="performance">
                    <strong>Acctepter les cookies de performances : </strong>Les cookies de performance sont utilisés pour analyser les performances.
                </label>

                <label class="cgu-line">
                    <input type="checkbox" name="ads">
                    <strong>Acctepter les cookies de publicité :</strong> Les cookies de publicité sont utilisés pour fournir des publicités personnalisées.
                </label>
            </div>

            <div class="cgu-buttons">
                <button type="submit" class="btn-primary">Valider</button>
                <button type="button" class="btn-refuse">Refuser</button>
            </div>
        </form>
    </div>
  </article>

  

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">S’inscrire et créer sa famille</h2>

    <?php if (isset($erreur) && $erreur !== ""): ?>
        <p style="color: #ff4d4d; text-align: center; font-weight: bold;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="form" action="../controler/createaccount.ctrl.php" method="POST">
      
      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="prenom" placeholder="Prénom" required>
      </div>

      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="nom" placeholder="Nom" required>
      </div>

      <div class="input-group">
        <span class="icon">📧</span>
        <input type="email" name="mail" placeholder="Email" required>
      </div>

      <div class="input-group">
        <span class="icon">👨‍👩‍👧‍👦</span>
        <input type="text" placeholder="Nom de votre famille" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="mdp" placeholder="Mot de passe" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="mdp_confirm" placeholder="Confirmer le mot de passe" required>
      </div>

      <button class="btn primary" type="submit">S’inscrire</button>
      
    </form>
    <p class="footer-text">Vous avez déjà un compte ? <a href="/controler/login.ctrl.php"><strong>Se connecter</strong></a></p>
  </div>
  <script src="../js/popUp.view.js"></script>

</body>
</html>
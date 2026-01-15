<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/contactstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>
   <?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menu.view.php'); 
   ?>

   <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); ?>
    <?php endif; ?>

  <div class="container">
    <h1 class="title">Contactez le support</h1>
    <p class="intro">
      Un souci avec l’application ?  
      Remplissez le formulaire ci-dessous, notre équipe vous répondra rapidement.
    </p>

    <form class="form" action="../controler/contact.ctrl.php" method="POST">
      
      <div class="row">
        <div class="input-group">
          <span class="icon">👤</span>
          <input type="text" name="prenom" placeholder="Prénom" required>
        </div>

        <div class="input-group">
          <span class="icon">👤</span>
          <input type="text" name="nom" placeholder="Nom" required>
        </div>
      </div>

      <div class="input-group">
        <span class="icon">📧</span>
        <input type="email" name="email" placeholder="Adresse email" required>
      </div>

      <div class="input-group">
        <span class="icon">❓</span>
        <select name="motif" required>
          <option value="" disabled selected>Motif de votre demande</option>
          <option value="fonctionnalite">Fonctionnalité indisponible</option>
          <option value="erreur">Erreur incomprise</option>
          <option value="membres">Ajout / suppression de membres</option>
          <option value="politiques">Nos politiques</option>
          <option value="autre">Autre</option>
        </select>
      </div>

      <div class="input-group textarea-group">
        <span class="icon">📝</span>
        <textarea name="description" placeholder="Décrivez votre problème en détail..." rows="6" required></textarea>
      </div>

      <button class="btn primary" name="submit" type="submit">Envoyer le message</button>
      
    </form>

    <p class="footer-text">
      Retour à l’accueil ?
      <a href="/controler/home.ctrl.php"><strong>Accueil</strong></a>
    </p>
  </div>
  <script src="/js/feedback.js"></script>

  <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>

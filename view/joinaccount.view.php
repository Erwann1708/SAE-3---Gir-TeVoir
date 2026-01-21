<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rejoindre une famille - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/createaccountstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menuSimple.view.php'); 
   ?>
<body>

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Rejoindre une famille</h2>

    <?php if (isset($feedback) && $feedback !== ""): ?>
        <p style="color:red; font-weight:bold; text-align:center;"><?= htmlspecialchars($feedback) ?></p>
    <?php endif; ?>

    <form class="form" action="../controler/joinaccount.ctrl.php" method="POST">
      
      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="prenom" placeholder="Prénom" required value="<?= isset($saisie['prenom']) ? htmlspecialchars($saisie['prenom']) : '' ?>">
      </div>
      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="nom" placeholder="Nom" required value="<?= isset($saisie['nom']) ? htmlspecialchars($saisie['nom']) : '' ?>">
      </div>
      <div class="input-group">
        <span class="icon">📧</span>
        <input type="email" name="mail" placeholder="Email" required value="<?= isset($saisie['mail']) ? htmlspecialchars($saisie['mail']) : '' ?>">
      </div>
      <div class="input-group">
        <span class="icon">👥</span>
        <input type="text" name="code_invitation" placeholder="Code d'invitation (reçu dans le mail d'invitation)" required value="<?= isset($saisie['code_invitation']) && $saisie['code_invitation'] !== '' ? htmlspecialchars($saisie['code_invitation']) : htmlspecialchars($_GET['code'] ?? '') ?>">
      </div>
      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="mdp" placeholder="Mot de passe" required>
      </div>
      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="mdp_confirm" placeholder="Confirmer le mot de passe" required>
      </div>
      <div class="consent-section">
        <h3>Choix des cookies et CGU</h3>
        <p>
          Le site <strong>GIR &amp; te voir</strong> souhaite utiliser vos données pour le fonctionnement de l'application. 
          Consultez les <a href="../controler/legal.ctrl.php?page=cgu" target="_blank" id="link-cgu" style="color:blue; text-decoration:underline;">conditions générales d'utilisation</a>.
        </p>

        <div class="cgu-checkbox">
            <label class="cgu-line cgu-disabled" id="label-cgu" title="Veuillez cliquer sur le lien CGU ci-dessus pour activer cette case">
                <input type="checkbox" name="read_cgu" id="check-cgu" required disabled>
                J’ai lu et j’accepte les CGU *
            </label>

            <label class="cgu-line">
                <input type="checkbox" name="necessary" id="input-necessary" required>
                <strong>Accepter les cookies Essentiels * : </strong>Ces cookies sont strictement nécessaires au fonctionnement du site et ne peuvent pas être désactivés.
            </label>

            <label class="cgu-line">
                <input type="checkbox" name="functional" id="input-functional">
                <strong>Accepter les cookies de préferences : </strong>Permet au site de retenir des informations qui modifient la manière dont le site se comporte (langue, région, couleur).
            </label>

            <label class="cgu-line">
                <input type="checkbox" name="performance" id="input-statistics">
                <strong>Accepter les cookies de Statistiques : </strong>Aident à comprendre comment les visiteurs interagissent avec le site via la collecte d'infos anonymes.
            </label>

            <label class="cgu-line">
                <input type="checkbox" name="ads" id="input-marketing">
                <strong>Accepter les cookies de Marketing :</strong> Utilisés pour afficher des publicités pertinentes pour l'utilisateur.
            </label>

            <label class="cgu-line">
                <input type="checkbox" name="analytics" id="input-analytics">
                <strong>Accepter les cookies Analytique :</strong>Fournissent des informations sur les métriques du nombre de visiteurs, le taux de rebond, etc.
            </label>
        </div>
      </div>  


      <button class="btn primary" type="submit">S’inscrire</button>

    </form>
    
    <p class="footer-text">Vous avez déjà un compte ? <a href="/controler/login.ctrl.php"><strong>Se connecter</strong></a></p>
  </div>

  <script src="../js/popUp.view.js"></script>
  
<script>
      document.addEventListener('DOMContentLoaded', function() {
          // Gestion CGU
          const link = document.getElementById('link-cgu');
          const checkbox = document.getElementById('check-cgu');
          const label = document.getElementById('label-cgu');

          link.addEventListener('click', function() {
              checkbox.disabled = false;
              label.classList.remove('cgu-disabled');
              label.style.cursor = 'pointer';
              label.removeAttribute('title');
          });

          // SYNC COOKIES : On sauvegarde dans le localStorage lors de la soumission
          const form = document.getElementById('signup-form');
          form.addEventListener('submit', function() {
              // On sauvegarde aussi les essentiels car maintenant l'utilisateur a le choix
              localStorage.setItem('cookie-necessary', document.getElementById('input-necessary').checked);
          
              localStorage.setItem('cookie-functional', document.getElementById('input-functional').checked);
              localStorage.setItem('cookie-statistics', document.getElementById('input-statistics').checked);
              localStorage.setItem('cookie-marketing', document.getElementById('input-marketing').checked);
              localStorage.setItem('cookie-analytics', document.getElementById('input-analytics').checked);
              localStorage.setItem('cookie_consent_date', new Date().toISOString());
          });
      });
  </script>

  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
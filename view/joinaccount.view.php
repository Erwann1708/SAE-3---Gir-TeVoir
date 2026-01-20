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
  
  <article id="cookie">
    <div id="popup">
        <h2>Choix des cookies</h2>
        <p>
        Le site internet <strong>GIR &amp; te voir</strong> souhaite utiliser vos données...
        <a href="/view/CGU.view.php" target="_blank">conditions générales d'utilisation</a>.
        </p>

        <form class="cgu">
            <div class="cgu-checkbox">
                <label class="cgu-line"><input type="checkbox" name="read"> J’ai lu et j’accepte les CGU</label>
                <label class="cgu-line"><input type="checkbox" name="Essentiels" id="join-essential" required> <strong>Cookies Essentiels (Requis)</strong></label>
                
                <label class="cgu-line"><input type="checkbox" name="Préference" id="join-functional"> <strong>Cookies Préference</strong></label>
                <label class="cgu-line"><input type="checkbox" name="Statistiques" id="join-statistics"> <strong>Cookies Statistiques</strong></label>
                <label class="cgu-line"><input type="checkbox" name="Marketing" id="join-marketing"> <strong>Cookies Marketing</strong></label>
                <label class="cgu-line"><input type="checkbox" name="Analytique" id="join-analytics"> <strong>Cookies Analytique</strong></label>
            </div>

            <div class="cgu-buttons">
                <button type="button" class="btn-primary" onclick="saveJoinCookies()">Valider</button>
                <button type="button" class="btn-refuse" onclick="refuseJoinCookies()">Refuser</button>
            </div>
        </form>
    </div>
  </article>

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
        <input type="email" name="mail" placeholder="Email (reçu dans l'invitation)" required value="<?= isset($saisie['mail']) ? htmlspecialchars($saisie['mail']) : '' ?>">
      </div>
      <div class="input-group">
        <span class="icon">👥</span>
        <input type="text" name="code_invitation" placeholder="Code d'invitation" required value="<?= isset($saisie['code_invitation']) && $saisie['code_invitation'] !== '' ? htmlspecialchars($saisie['code_invitation']) : htmlspecialchars($_GET['code'] ?? '') ?>">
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
  
  <script>
      function saveJoinCookies() {
          // On vérifie si les essentiels sont cochés (normalement oui car 'required' bloque le form, mais sécurité en plus)
          const essential = document.getElementById('join-essential');
          if(!essential.checked) {
              alert("Vous devez accepter les cookies essentiels pour continuer.");
              return;
          }

          localStorage.setItem('cookie-necessary', essential.checked);
          localStorage.setItem('cookie-functional', document.getElementById('join-functional').checked);
          localStorage.setItem('cookie-statistics', document.getElementById('join-statistics').checked);
          localStorage.setItem('cookie-marketing', document.getElementById('join-marketing').checked);
          localStorage.setItem('cookie-analytics', document.getElementById('join-analytics').checked);
          localStorage.setItem('cookie_consent_date', new Date().toISOString());
          
          document.getElementById('cookie').style.display='none';
      }

      function refuseJoinCookies() {
          localStorage.setItem('cookie-functional', false);
          localStorage.setItem('cookie-statistics', false);
          localStorage.setItem('cookie-marketing', false);
          localStorage.setItem('cookie-analytics', false);
          localStorage.setItem('cookie_consent_date', new Date().toISOString());
          
          document.getElementById('cookie').style.display='none';
      }
  </script>

  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
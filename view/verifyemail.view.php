<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vérification Email - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/verifymailstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>

<body>
    <?php 
    $pageTitle = "GIR & te voir"; 
    // Correction : Le menu doit être DANS le body car il contient des éléments d'affichage
    include_once(__DIR__ . '/menuSimple.view.php'); 
    ?>

  <div class="container">
    <a href="/controler/createaccount.ctrl.php" class="back-button">⬅️</a>

    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">Vérifions votre Email</h2>

    <div class="email-icon">
      <img src="https://cdn-icons-png.flaticon.com/512/561/561127.png" alt="Email">
    </div>

    <p class="instruction-text">
        Un code de vérification a été envoyé à <strong><?= htmlspecialchars($email ?? 'votre adresse') ?></strong>
    </p>

    <?php if (isset($erreur) && $erreur !== ""): ?>
        <p style="color: #e74c3c; font-weight: bold; text-align: center; margin-bottom: 15px;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form class="form" action="../controler/verifyemail.ctrl.php" method="POST">
      <div class="code-container">
        <input type="text" name="c1" class="code-input" maxlength="1" required autofocus>
        <input type="text" name="c2" class="code-input" maxlength="1" required>
        <input type="text" name="c3" class="code-input" maxlength="1" required>
        <input type="text" name="c4" class="code-input" maxlength="1" required>
      </div>

      <p class="resend-text">
        Vous n’avez rien reçu ? <a href="../controler/verifyemail.ctrl.php?action=resend"><strong>Renvoyer</strong></a>
      </p>

      <button class="btn primary" type="submit">Vérifier le mail</button>
    </form>
  </div>
  
  <?php include_once(__DIR__ . '/footer.view.php'); ?>
  
  <script>
    const inputs = document.querySelectorAll('.code-input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if(e.target.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        // Pour revenir en arrière avec Effacer
        input.addEventListener('keydown', (e) => {
            if(e.key === 'Backspace' && e.target.value === '' && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
  </script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
</body>
</html>
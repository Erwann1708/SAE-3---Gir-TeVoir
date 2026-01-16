<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Choisir une famille - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/loginstyle.css">
</head>
<?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menuSimple.view.php'); 
   ?>
<body>

  <div class="container">
    <h1 class="title">GIR &amp; te voir</h1>
    <h2 class="subtitle">M/Mme. XXX Vous êtes connecté !</h2>    
    <h2 class="subtitle">Choisissez votre famille</h2>

    <form class="form" action="/controler/home.ctrl.php" method="POST">

      <div class="input-group">
        <span class="icon">👨‍👩‍👧‍👦</span>
        <select name="family" class="select-field" required>
          <option value="" disabled selected>-- Sélectionnez une famille --</option>
          <option value="famille1">Famille Dupont</option>
          <option value="famille2">Famille Martin</option>
          <option value="famille3">Famille Bernard</option>
        </select>
      </div>

      <button class="btn-primary" type="submit">
        Continuer
      </button>

    </form>
  </div>
<?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>

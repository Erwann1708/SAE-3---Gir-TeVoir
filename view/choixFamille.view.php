<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Choisir une famille - GIR & te voir</title>
  <link rel="stylesheet" href="/view/design/loginstyle.css">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<?php 
    // Menu simple car pas encore de contexte famille chargé
    include_once(__DIR__ . '/menuSimple.view.php'); 
?>
<body>

  <div class="container">
    <h1 class="title">Bonjour <?= htmlspecialchars($user_prenom) ?></h1>
    <h2 class="subtitle">Avec quelle famille souhaitez-vous vous connecter ?</h2>

    <?php if(isset($erreur)): ?>
        <p style="color:red; text-align:center; margin-bottom:15px;"><?= $erreur ?></p>
    <?php endif; ?>

    <form class="form" action="choixFamille.ctrl.php" method="POST">

      <div class="input-group">
        <span class="icon" style="display:flex; align-items:center; justify-content:center;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        </span>
        
        <select name="famille_id" class="select-field" required>
          <option value="" disabled selected>-- Sélectionnez une famille --</option>
          
          <?php if (!empty($familles)): ?>
              <?php foreach($familles as $f): ?>
                  <option value="<?= $f['famille_id'] ?>">
                      <?= htmlspecialchars($f['nom']) ?> (<?= ucfirst(strtolower($f['role'])) ?>)
                  </option>
              <?php endforeach; ?>
          <?php else: ?>
              <option value="" disabled>Aucune famille trouvée</option>
          <?php endif; ?>
          
        </select>
      </div>

      <button class="btn-primary" type="submit">
        Accéder à l'espace
      </button>

    </form>
    
    <div style="text-align:center; margin-top:20px;">
        <a href="login.ctrl.php" style="color:#666; text-decoration:none; font-size:0.9em;">Se déconnecter</a>
    </div>
  </div>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
<?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
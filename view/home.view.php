<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - GIR & te voir</title>
  <link rel="stylesheet" href="../view/design/homestyle.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

    <main class="home-container">
        
        <section class="card simulator-card">
          <div class="card-header">
             <h3 class="card-title">Simulateur d’aides</h3>
          </div>
          <div class="card-body simulator-body">
            <div class="card-text">
                <h3>Vérifiez vos droits</h3>
                <p>Découvrez les aides auxquelles vous avez droit en quelques clics grâce à notre simulateur simplifié.</p>
                <button class="btn-main" onclick="window.location.href='/controler/simulator.ctrl.php'">Lancer la simulation</button>
            </div>
            <img src="https://cdn-icons-png.flaticon.com/512/2454/2454282.png" alt="Aides" class="card-icon">
          </div>
        </section>

        <section class="card alerts-card">
          <div class="card-header">
             <h3 class="card-title">Vos alertes</h3>
          </div>
          <ul class="alert-list">
            <?php if (isset($mesAlertes) && !empty($mesAlertes)): ?>
                <?php foreach ($mesAlertes as $alerte): ?>
                    <?php 
                        // Calcul Date Limite (Rappel + 7j)
                        $dateRappel = new DateTime($alerte['date_rappel']);
                        $dateLimite = clone $dateRappel; 
                        $dateLimite->modify('+7 days');
                        $dateFr = $dateLimite->format('d/m/Y');
                        
                        // Couleur Rouge si dépassé
                        $now = new DateTime();
                        $classDate = ($dateLimite < $now) ? 'date-alert style="background:#ffeaa7; color:#d63031;"' : 'date-alert style="background:#e0f7fa; color:#0097a7;"';
                    ?>
                    <li>
                        <div class="alert-info">
                            <span class="alert-name"><?php echo htmlspecialchars($alerte['nom']); ?></span>
                            <span class="alert-desc">Renouvellement avant le :</span>
                        </div>
                        <span class="<?= $classDate ?>"><?php echo $dateFr; ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="empty-state">
                    <i class="fa-regular fa-bell-slash"></i>
                    <p>Aucune alerte pour le moment.</p>
                </li>
            <?php endif; ?>
          </ul>
        </section>

        <?php if (isset($role_famille) && $role_famille !== 'AIDE'): ?>
        
            <section class="card profile-card">
              <div class="card-header">
                 <h3 class="card-title">Profil aidé</h3>
              </div>
              <div class="card-body">
                  
                  <?php if (isset($leAide) && $leAide): ?>
                      <div class="profile-layout">
                        <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Photo" class="profile-avatar">
                        <div class="profile-details">
                            <p><span class="label">Prénom :</span> <strong><?= htmlspecialchars($leAide['prenom']) ?></strong></p>
                            <p><span class="label">Nom :</span> <strong><?= htmlspecialchars($leAide['nom']) ?></strong></p>
                            <p><span class="label">Email :</span> <?= htmlspecialchars($leAide['email']) ?></p>
                            <div class="role-tag">Aidé</div>
                        </div>
                      </div>

                  <?php else: ?>
                      <div class="empty-state">
                          <div class="avatar-placeholder">?</div>
                          <p>Aucun profil "Aidé" associé.</p>
                          <p style="font-size:0.85em; color:#666;">Les informations apparaîtront ici une fois le compte créé.</p>
                          
                          <a href="/controler/account.ctrl.php" class="btn-text">
                              <i class="fa-solid fa-user-plus"></i> Inviter l'aidé
                          </a>
                      </div>
                  <?php endif; ?>

              </div>
            </section>

        <?php endif; ?>

        <section class="card chat-card">
            <div class="card-header purple-header">
                <h3 class="card-title"><span style="font-size:1.2em; margin-right:5px;">🤖</span> Assistant Virtuel</h3>
            </div>
            <div class="chat-area">
                <div class="chat-messages" style="display:flex; align-items:center; justify-content:center; color:#b2bec3;">
                    <p>Posez-moi une question sur vos aides...</p>
                </div>
                <div class="chat-input-wrapper">
                    <input type="text" placeholder="Écrivez votre message...">
                    <button class="btn-send"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </section>
    </main>
    
<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
   <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
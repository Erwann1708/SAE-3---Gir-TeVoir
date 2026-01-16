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
          <div class="card-body">
            <div class="card-text">
                <p>Découvrez les aides auxquelles vous avez droit en quelques clics.</p>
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
                        // On prend la date de rappel (alerte)
                        $dateRappel = new DateTime($alerte['date_rappel']);
                        
                        // On ajoute 7 jours pour afficher la date de "Renouvellement" (Date limite)
                        $dateLimite = clone $dateRappel; 
                        $dateLimite->modify('+7 days');

                        $dateFr = $dateLimite->format('d/m/Y');
                        
                        // Si la date limite est passée, c'est rouge. Sinon vert.
                        $styleDate = ($dateLimite <= new DateTime()) ? 'color:#e74c3c;' : 'color:#27ae60;';
                    ?>
                    <li>
                        <div class="alert-info">
                            <span class="alert-name"><?php echo htmlspecialchars($alerte['nom']); ?></span>
                            <span class="alert-desc">Date limite de renouvellement :</span>
                        </div>
                        <span class="date-alert" style="<?php echo $styleDate; ?>"><?php echo $dateFr; ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="empty-state">
                    <img src="https://cdn-icons-png.flaticon.com/512/748/748151.png" width="40" style="opacity:0.3; margin-bottom:10px;">
                    <p>Aucune alerte pour le moment.</p>
                </li>
            <?php endif; ?>
          </ul>
        </section>

        <section class="card profile-card">
          <div class="card-header">
             <h3 class="card-title">Profil aidé</h3>
          </div>
          <div class="profile-layout">
            <div class="profile-pic-box">
               <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Photo" class="profile-avatar">
            </div>
            <div class="profile-details">
                <p><span class="label">Prénom :</span> Testeur</p>
                <p><span class="label">Nom :</span> Exemple</p>
                <p><span class="label">Statut :</span> Aidant familial</p>
                <p><span class="label">GIR :</span> 2</p>
            </div>
          </div>
        </section>

        <section class="card chat-card">
            <div class="card-header purple-header">
                <h3 class="card-title"><span class="bot-icon">🤖</span> Une question ?</h3>
            </div>
            <div class="chat-area">
                <div class="chat-input-wrapper">
                    <input type="text" placeholder="Posez votre question ici...">
                    <button class="btn-send"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </section>
    </main>
    
<script src="../js/feedback.js"></script>

   <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - GIR & te voir</title>
<link rel="stylesheet" href="../view/design/homestyle.css">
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

    <main class="home-container">
        <section class="card simulator-card">
          <h3 class="card-title">Simulateur d’aides</h3>
          <div class="card-body">
            <div class="card-text">
                <p>Profites enfin des aides auquel tu a le droit !</p>
                <button class="btn-main" onclick="window.location.href='/controler/simulator.ctrl.php'">Je fais la simulation</button>
            </div>
            <img src="https://cdn-icons-png.flaticon.com/512/2454/2454282.png" alt="Aides" class="card-icon">
          </div>
        </section>

        <section class="card alerts-card">
          <h3 class="card-title">Vos alertes</h3>
          <ul class="alert-list">
            <li><span>Aide n°X prend fin le :</span> <span class="date-alert">XX/XX/XXXX</span></li>
            <li><span>Document n°X prends fin le :</span> <span class="date-alert">XX/XX/XXXX</span></li>
            <li><span>Document n°X prend fin le :</span> <span class="date-alert">XX/XX/XXXX</span></li>
          </ul>
        </section>

        <section class="card profile-card">
          <h3 class="card-title">Profile aidé</h3>
          <div class="profile-layout">
            <div class="profile-pic-box">
               <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Photo" class="profile-avatar">
            </div>
            <div class="profile-details">
                <p>Prénom : <span>XXX</span></p>
                <p>Nom : <span>XXXX</span></p>
                <p>Statut : <span>XXXX</span></p>
                <p>GIR : <span>XXX</span></p>
                <p>Age : <span>XXX</span></p>
                <p>Autorisation restreinte : <span>NON</span></p>
            </div>
          </div>
        </section>

        <section class="card chat-card">
            <h3 class="card-title purple-header">
                <span class="bot-icon">🤖</span> Avez vous des questions ?
            </h3>
            <div class="chat-area">
                <div class="chat-input-wrapper">
                    <input type="text" placeholder="Posez votre question ici !">
                    <button class="btn-send">✈️</button>
                </div>
            </div>
        </section>
    </main>
    
<script src="../js/feedback.js"></script>

   <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
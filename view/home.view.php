<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - GIR & te voir</title>
  <link rel="stylesheet" href="/SAE_3.01/view/design/homestyle.css">
</head>
<body>

    <?php 
      $pageTitle = "GIR & te voir"; // Change selon la page
      include_once(__DIR__ . '/menu.view.php'); 
    ?>
  
    <section class="card simulator-card">
      <h3 class="card-title">Simulateur d’aides</h3>
      <div class="card-body">
        <p>Profites enfin des aides auquel tu a le droit !</p>
        <img src="https://cdn-icons-png.flaticon.com/512/2454/2454282.png" alt="Aides" class="card-icon">
      </div>
      <button class="btn secondary" onclick="window.location.href='/SAE_3.01/controler/simulator.ctrl.php'">Je fais la simulation</button>
    </section>

    <section class="card alerts-card">
      <h3 class="card-title">Vos alertes</h3>
      <ul class="alert-list">
        <li><span>Aide n°X prend fin le :</span> <span class="date red">XX/XX/XXXX</span></li>
        <li><span>Document n°X prend fin le :</span> <span class="date red">XX/XX/XXXX</span></li>
        <li><span>Document n°X prend fin le :</span> <span class="date red">XX/XX/XXXX</span></li>
      </ul>
    </section>

    <section class="card profile-card">
      <h3 class="card-title">Profile aidé</h3>
      <div class="profile-main">
        <div class="profile-pic">
           <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Photo">
        </div>
        <p class="profile-name">Prénom Nom</p>
      </div>
      <div class="profile-info">
        <p>Statut : XXXX</p>
        <p>Age : XXX</p>
        <p>GIR : XXX</p>
      </div>

    </section>

  </main>


</body>
</html>
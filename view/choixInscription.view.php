<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - GIR & te voir</title>
  
  <link rel="stylesheet" href="../view/design/mainstyle.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" href="../view/img/logo_app.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  
  <style>
      /* =========================================
         1. BASE (MOBILE FIRST)
         ========================================= */
      body {
          display: flex;
          flex-direction: column;
          min-height: 100vh;
      }

      /* Conteneur principal centré */
      .choice-page-container {
          flex: 1;
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          padding: 20px;
          gap: 30px;
          width: 100%;
          box-sizing: border-box;
      }

      /* En-tête (Titres) */
      .header-text {
          text-align: center;
          width: 100%;
      }
      .header-text h1 {
          font-size: 1.8rem;
          color: #2c3e50;
          margin: 0 0 10px 0;
      }
      .header-text p {
          color: #636e72;
          font-size: 1rem;
          margin: 0;
          line-height: 1.4;
      }

      /* Conteneur des cartes (Colonne sur mobile) */
      .cards-wrapper {
          display: flex;
          flex-direction: column;
          gap: 20px;
          width: 100%;
      }

      /* Carte individuelle (Style tactile) */
      .choice-card {
          background: white;
          padding: 25px;
          border-radius: 20px;
          text-align: center;
          border: 1px solid #f1f2f6;
          box-shadow: 0 5px 15px rgba(0,0,0,0.05);
          text-decoration: none;
          color: #2d3436;
          display: flex;
          flex-direction: column;
          align-items: center;
          transition: transform 0.2s, border-color 0.2s;
      }

      .choice-card:active {
          transform: scale(0.98);
          background-color: #fafafa;
      }

      /* Icône dans la carte */
      .choice-icon {
          width: 60px; height: 60px;
          border-radius: 50%;
          background: #efeefe; /* Violet très pâle */
          color: #6c5ce7;       /* Violet principal */
          display: flex; 
          align-items: center; 
          justify-content: center;
          font-size: 1.5rem;
          margin-bottom: 15px;
      }

      .choice-card h3 { 
          margin: 0 0 8px 0; 
          color: #6c5ce7; 
          font-size: 1.2rem;
      }
      
      .choice-card p { 
          font-size: 0.9rem; 
          color: #636e72; 
          margin: 0;
          line-height: 1.4;
      }

      /* Bouton Retour Accueil */
      .btn-back-home {
          display: inline-flex;
          align-items: center;
          gap: 10px;
          color: #6c5ce7;
          font-weight: 700;
          text-decoration: none;
          padding: 10px 20px;
          border-radius: 30px;
          background: white;
          box-shadow: 0 2px 10px rgba(0,0,0,0.05);
          transition: all 0.2s;
          margin-top: 20px;
      }
      
      .btn-back-home:hover {
          background-color: #f0f0f5;
          transform: translateY(-2px);
      }

      /* =========================================
         2. RESPONSIVE PC (Largeur > 768px)
         ========================================= */
      @media (min-width: 768px) {
          
          .header-text h1 { font-size: 2.5rem; }
          .header-text p { font-size: 1.1rem; }

          /* Passage en ligne */
          .cards-wrapper {
              flex-direction: row;
              justify-content: center;
              gap: 40px;
              max-width: 900px;
          }

          .choice-card {
              flex: 1; /* Largeur égale */
              max-width: 350px;
              padding: 40px;
              transition: transform 0.3s ease, box-shadow 0.3s ease;
          }

          .choice-card:hover {
              transform: translateY(-8px);
              box-shadow: 0 15px 35px rgba(108, 92, 231, 0.15);
              border-color: #a29bfe;
          }

          .choice-icon {
              width: 80px; height: 80px;
              font-size: 2rem;
              margin-bottom: 25px;
          }

          .choice-card h3 { font-size: 1.4rem; }
      }
  </style>
</head>

<?php 
    $pageTitle = "GIR & te voir"; 
    include_once(__DIR__ . '/menuSimple.view.php'); 
?>

<body>

  <div class="choice-page-container">
    
    <div class="header-text">
        <h1>Bienvenue !</h1>
        <p>Comment souhaitez-vous commencer ?</p>
    </div>

    <div class="cards-wrapper">
        
        <a href="../controler/createaccount.ctrl.php" class="choice-card">
            <div class="choice-icon">
                <i class="fa-solid fa-house-chimney-medical"></i>
            </div>
            <h3>Créer ma famille</h3>
            <p>Je suis le premier aidant et je souhaite créer l'espace pour mon proche.</p>
        </a>

        <a href="../controler/joinaccount.ctrl.php" class="choice-card">
            <div class="choice-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <h3>Rejoindre une famille</h3>
            <p>J'ai reçu un code d'invitation et je veux rejoindre un espace existant.</p>
        </a>

    </div>
    
    <div>
        <a href="../controler/main.ctrl.php" class="btn-back-home">
            <i class="fa-solid fa-arrow-left"></i> Retour à l'accueil
        </a>
    </div>

  </div>

  <?php include_once(__DIR__ . '/waves.view.php'); ?>
  <?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
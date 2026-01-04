<style>
/* --- 1. Header (Fixe et toujours au-dessus) --- */
.main-header {
    background-color: #6c5ce7;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 15px;
    position: fixed; /* Fixé en haut de l'écran */
    top: 0;
    left: 0;
    width: 100%;
    z-index: 5000; /* Valeur très haute pour rester au-dessus du menu */
    box-sizing: border-box;
}

.header-logo {
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
    margin: 0;
}

.user-badge img {
    width: 35px;
    height: 35px;
    background: white;
    border-radius: 50%;
}

.menu-burger {
    background: none;
    border: none;
    display: flex;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
}

.menu-burger span {
    display: block;
    width: 25px;
    height: 3px;
    background-color: white;
    border-radius: 2px;
}

/* --- 2. Menu Latéral (Coulisse sous le header) --- */
.side-nav {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4); 
    z-index: 4000; /* Plus bas que le header (5000) */
    transition: right 0.3s ease-in-out;
}

.side-nav.active {
    right: 0;
}

.side-nav-content {
    position: absolute;
    right: 0;
    width: 80%; /* Largeur du volet violet */
    height: 100%;
    background-color: #6c5ce7;
    /* On commence le padding APRES le header (60px) */
    padding: 60px 0 20px 0; 
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    box-shadow: -5px 0 15px rgba(0,0,0,0.2);
}

/* --- 3. Liens du Menu --- */
.nav-item {
    display: flex;
    align-items: center;
    color: white !important;
    text-decoration: none !important;
    font-size: 1.15rem;
    font-weight: 600;
    padding: 20px 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    width: 100%;
    box-sizing: border-box;
}

.nav-icon {
    display: inline-block;
    width: 35px;
    margin-right: 15px;
    text-align: center;
}

/* Ajustement pour le contenu de la page pour ne pas être caché sous le header fixe */
body {
    padding-top: 60px;
}

</style>

<header class="main-header">
  <a href="/SAE_3.01/controler/account.ctrl.php" class="user-link">
    <div class="user-badge">
      <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="User">
    </div>
  </a>

  <h1 class="header-logo"><?php echo $pageTitle ?? 'GIR & te voir'; ?></h1>

  <div class="menu-burger" id="burgerBtn">
    <span></span><span></span><span></span>
  </div>
</header>

<nav id="sideMenu" class="side-nav">
  <div class="side-nav-content">
    <a href="/SAE_3.01/controler/home.ctrl.php" class="nav-item">
        <span class="nav-icon">🏠</span> Accueil
    </a>
    <a href="/SAE_3.01/controler/simulator.ctrl.php" class="nav-item">
        <span class="nav-icon">❓</span> Simulateur
    </a>
    <a href="/SAE_3.01/controler/budget.ctrl.php" class="nav-item">
        <span class="nav-icon">💳</span> Budget
    </a>
    <a href="/SAE_3.01/controler/aides.ctrl.php" class="nav-item">
        <span class="nav-icon">📋</span> Aides financières
    </a>
    <a href="/SAE_3.01/controler/document.ctrl.php" class="nav-item">
        <span class="nav-icon">📁</span> Documents partagés
    </a>
    <a href="/SAE_3.01/controler/account.ctrl.php" class="nav-item">
        <span class="nav-icon">👤</span> Mon compte
    </a>
  </div>
</nav>

<script>
  (function() {
    const burgerBtn = document.getElementById('burgerBtn');
    const sideMenu = document.getElementById('sideMenu');

    burgerBtn.onclick = function(e) {
      sideMenu.classList.toggle('active');
      e.stopPropagation();
    };

    // Fermer si on clique sur l'ombre à gauche du menu
    document.onclick = function(e) {
      if (!sideMenu.contains(e.target) && sideMenu.classList.contains('active')) {
        sideMenu.classList.remove('active');
      }
    };
  })();
</script>
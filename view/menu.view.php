<style>
/* --- 1. Header de Base (Mobile) --- */
.main-header {
    background-color: #6c5ce7;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 15px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 5000;
    box-sizing: border-box;
}

/* Titre mobile (centré par défaut) */
.header-logo {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
    margin: 0;
    text-decoration: none;
    white-space: nowrap;
}

.user-badge img {
    width: 35px;
    height: 35px;
    background: white;
    border-radius: 50%;
    display: block;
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

/* --- 2. Navigation Mobile (Drawer) --- */
.side-nav {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4); 
    z-index: 4000;
    transition: right 0.3s ease-in-out;
}

.side-nav.active { right: 0; }

.side-nav-content {
    position: absolute;
    right: 0;
    width: 80%;
    height: 100%;
    background-color: #6c5ce7;
    padding: 70px 0 20px 0; 
    display: flex;
    flex-direction: column;
}

.nav-item {
    display: flex;
    align-items: center;
    color: white !important;
    text-decoration: none !important;
    padding: 15px 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.nav-icon { margin-right: 15px; }

/* --- 3. VERSION PC (Tout aligné à gauche + Animations) --- */
@media (min-width: 1024px) {
    .main-header {
        height: 80px;
        justify-content: flex-start; /* Aligne tout le contenu à gauche */
        padding: 0 30px;
    }

    /* Le titre n'est plus au milieu mais suit l'avatar */
    .header-logo {
        position: static; /* Retire le centrage absolu */
        transform: none;
        margin-left: 20px; /* Espace après l'avatar */
        font-size: 1.6rem;
        margin-right: 40px; /* Espace avant les icônes */
    }

    .menu-burger { display: none; }

    .side-nav {
        position: static;
        width: auto;
        height: auto;
        background: none;
        display: flex !important;
    }

    .side-nav-content {
        position: static;
        flex-direction: row;
        background: none;
        width: auto;
        padding: 0;
    }

    .nav-item {
        flex-direction: column;
        justify-content: center;
        border: none;
        height: 80px;
        padding: 0 15px;
        font-size: 0.8rem;
        gap: 5px;
        min-width: 90px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Animation fluide */
        position: relative;
    }

    .nav-icon {
        margin-right: 0;
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }

    /* --- ANIMATIONS AU SURVOL --- */
    .nav-item:hover {
        background-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px); /* Petit saut vers le haut */
    }

    .nav-item:hover .nav-icon {
        transform: scale(1.2); /* Zoom sur l'icône */
    }

    /* Soulignement animé */
    .nav-item::after {
        content: '';
        position: absolute;
        bottom: 10px;
        left: 50%;
        width: 0;
        height: 2px;
        background-color: white;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-item:hover::after {
        width: 60%;
    }

    /* État actif (Page actuelle) */
    .nav-item.active {
        background-color: rgba(255, 255, 255, 0.25);
        font-weight: bold;
    }
}

body { padding-top: 60px; }
@media (min-width: 1024px) { body { padding-top: 80px; } }
</style>

<header class="main-header">
  <a href="/SAE_3.01/controler/account.ctrl.php" class="user-link">
    <div class="user-badge">
      <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="User">
    </div>
  </a>

  <h1 class="header-logo">
      <?php echo $pageTitle ?? 'GIR & te voir'; ?>
  </h1>

  <div class="menu-burger" id="burgerBtn">
    <span></span><span></span><span></span>
  </div>

  <nav id="sideMenu" class="side-nav">
    <div class="side-nav-content">
      <?php $current = basename($_SERVER['PHP_SELF']); ?>
      
      <a href="/SAE_3.01/controler/home.ctrl.php" class="nav-item <?= ($current == 'home.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">🏠</span> <span>Accueil</span>
      </a>
      <a href="/SAE_3.01/controler/simulator.ctrl.php" class="nav-item <?= ($current == 'simulator.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">❓</span> <span>Simulateur</span>
      </a>
      <a href="/SAE_3.01/controler/budget.ctrl.php" class="nav-item <?= ($current == 'budget.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">💳</span> <span>Budget</span>
      </a>
      <a href="/SAE_3.01/controler/aides.ctrl.php" class="nav-item <?= ($current == 'aides.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">📋</span> <span>Aides financières</span>
      </a>
      <a href="/SAE_3.01/controler/document.ctrl.php" class="nav-item <?= ($current == 'document.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">📁</span> <span>Documents</span>
      </a>
      <a href="/SAE_3.01/controler/account.ctrl.php" class="nav-item <?= ($current == 'account.view.php') ? 'active' : '' ?>">
          <span class="nav-icon">👤</span> <span>Mon compte</span>
      </a>
    </div>
  </nav>
</header>

<script>
  (function() {
    const burgerBtn = document.getElementById('burgerBtn');
    const sideMenu = document.getElementById('sideMenu');

    if(burgerBtn) {
        burgerBtn.onclick = function(e) {
          sideMenu.classList.toggle('active');
          e.stopPropagation();
        };
    }

    document.onclick = function(e) {
      if (sideMenu && sideMenu.classList.contains('active') && !sideMenu.contains(e.target)) {
        sideMenu.classList.remove('active');
      }
    };
  })();
</script>
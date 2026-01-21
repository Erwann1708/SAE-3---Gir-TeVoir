<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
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
    z-index: 10000 !important; 
    box-sizing: border-box;
}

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
    z-index: 10001;
}

.user-badge img {
    width: 70px;          
    height: 70px;         
    background: none;     
    border-radius: 0;     
    display: block;
    object-fit: contain;  
}

.menu-burger {
    background: none;
    border: none;
    display: flex;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
    z-index: 10001;
}

.menu-burger span {
    display: block;
    width: 25px;
    height: 3px;
    background-color: white;
    border-radius: 2px;
}


.side-nav {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4); 
    z-index: 9000; 
    transition: right 0.3s ease-in-out;
}

.side-nav.active { right: 0; }

.side-nav-content {
    position: absolute;
    right: 0;
    width: 80%;
    height: 100%;
    background-color: #6c5ce7;
    margin-top: 60px; 
    padding: 0;       
    display: flex;
    flex-direction: column;
}

.nav-item {
    display: flex;
    align-items: center;
    color: white !important;
    text-decoration: none !important;
    padding: 18px 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

/* Modification ici : l'icône est maintenant gérée par FontAwesome, on garde le style de base */
.nav-icon { width: 30px; margin-right: 15px; text-align: center; }

@media (min-width: 1024px) {
    .main-header {
        height: 65px;
        justify-content: flex-start;
        padding: 0 30px;
    }

    .header-logo {
        position: static; 
        transform: none;
        margin-left: 20px; 
        font-size: 1.5rem;
        margin-right: 30px; 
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
        margin-top: 0;
        padding: 0;
    }

    .nav-item {
        flex-direction: column;
        justify-content: center;
        border: none;
        height: 65px;
        padding: 0 15px;
        font-size: 0.8rem;
        gap: 5px; /* Un peu plus d'espace entre icône et texte */
        min-width: 90px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-icon {
        margin-right: 0;
        font-size: 1.2rem; /* Taille adaptée pour le desktop */
        transition: transform 0.3s ease;
    }

    /* --- ANIMATIONS AU SURVOL --- */
    .nav-item:hover {
        background-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px);
    }

    .nav-item:hover .nav-icon {
        transform: scale(1.1);
    }

    /* Trait de soulignement (Ajusté pour éviter le conflit) */
    .nav-item::after {
        content: '';
        position: absolute;
        bottom: 2px; /* Descendu au maximum pour ne pas toucher le texte */
        left: 50%;
        width: 0;
        height: 2px;
        background-color: white;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-item:hover::after {
        width: 70%;
    }

    /* État actif */
    .nav-item.active {
        background-color: rgba(255, 255, 255, 0.25);
        font-weight: bold;
    }

}

body { padding-top: 60px; }
@media (min-width: 1024px) { body { padding-top: 65px; } }
</style>

<header class="main-header">
  <div class="user-badge">
    <a href="../controler/home.ctrl.php">
      <img src="../view/img/logo_app.png" alt="Logo GIR & te voir">
    </a>
  </div>

  <h1 class="header-logo"><?php echo $pageTitle ?? 'GIR & te voir'; ?></h1>

  <div class="menu-burger" id="burgerBtn">
    <span></span><span></span><span></span>
  </div>

  <nav id="sideMenu" class="side-nav">
    <div class="side-nav-content">
      <?php $current = basename($_SERVER['PHP_SELF']); ?>

        <a href="../controler/home.ctrl.php"
           class="nav-item <?= ($current === 'home.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-house nav-icon"></i> <span>Accueil</span>
        </a>

        <a href="../controler/simulator.ctrl.php"
           class="nav-item <?= ($current === 'simulator.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-circle-question nav-icon"></i> <span>Simulateur</span>
        </a>

        <a href="../controler/budget.ctrl.php"
           class="nav-item <?= ($current === 'budget.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-credit-card nav-icon"></i> <span>Budget</span>
        </a>

        <a href="../controler/aides.ctrl.php"
           class="nav-item <?= ($current === 'aides.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-hand-holding-dollar nav-icon"></i> <span>Aides financières</span>
        </a>

        <a href="../controler/document.ctrl.php"
           class="nav-item <?= ($current === 'document.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-folder-open nav-icon"></i> <span>Documents</span>
        </a>

        <a href="../controler/account.ctrl.php"
           class="nav-item <?= ($current === 'account.ctrl.php') ? 'active' : '' ?>">
           <i class="fa-solid fa-user nav-icon"></i> <span>Mon compte</span>
        </a>

        <a href="../controler/faq.ctrl.php"
           class="nav-item <?= ($current === 'faq.ctrl.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-question nav-icon"></i><span>FAQ</span>
        </a>
    </div>
  </nav>
</header>

<script>
    //permet le cliqe sur les icones pour aller sur la page
    //Gère aussi le "responsive" avec le menu burger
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
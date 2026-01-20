<style>
.simple-header {
    background-color: #6c5ce7;
    height: 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 10000;
    box-sizing: border-box;
}

.simple-header .logout-btn {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.2s;
}

.simple-header .logout-btn:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

.simple-header .brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

.simple-header .brand img {
    height: 40px;
    width: auto;
    display: block;
}

.simple-header .header-title {
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
    margin: 0;
    white-space: nowrap;
}

@media (min-width: 1024px) {
    .simple-header {
        height: 65px;
        padding: 0 30px;
    }

    .simple-header .brand img {
        height: 45px;
    }

    .simple-header .header-title {
        font-size: 1.5rem;
    }
}

body {
    padding-top: 60px;
}

@media (min-width: 1024px) {
    body {
        padding-top: 65px;
    }
}
</style>

<header class="simple-header">
    <a href="#" class="brand">
        <img src="../view/img/logo_app.png" alt="Logo GIR & te voir">
        <h1 class="header-title">
            <?php echo $pageTitle ?? 'GIR & te voir'; ?>
        </h1>
    </a>
    <?php if (isset($isAjoutDepenseSolo) && $isAjoutDepenseSolo): ?>
        <a href="/view/login.view.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    <?php endif; ?>
</header>

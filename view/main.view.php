<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIR & te voir</title>
    <link rel="stylesheet" href="/SAE_3.01/view/design/mainstyle.css">
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="avatar">
                <img src="https://img.icons8.com/ios-filled/100/4caf50/user.png" alt="user icon">
            </div>
            <div class="header-text">
                <h1 class="title">GIR &amp; te voir</h1>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="intro-section">
            <h2 class="main-intro">Ici, pour accéder à votre compte GIR & te voir</h2>
            <p class="sub-intro">Suivez vos démarches administratives, vos dépenses et simulez votre position face aux aides disponibles</p>
        </div>

        <div class="button-container">
            <div class="auth-column">
                <p class="auth-label">Vous ne possédez pas encore un compte</p>
                <form action="/SAE_3.01/controler/createaccount.ctrl.php">
                    <button class="btn primary">S'inscrire</button>
                </form>
            </div>

            <div class="auth-column">
                <p class="auth-label">Vous avez déjà un compte</p>
                <form action="/SAE_3.01/controler/login.ctrl.php">
                    <button class="btn secondary">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
    
    <footer class="main-footer">FOOTER</footer>
</body>
</html>
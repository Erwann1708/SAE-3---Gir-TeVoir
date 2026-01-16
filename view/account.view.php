<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/accountstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

    <?php 
      $pageTitle = "Mon compte"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <?php /****Pour les feedback****/
    if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']);?>
    <?php endif; ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Mon compte</span>
        </nav>
        <form method="post" name="formAccount">
        <section class="profile-header">
            <div class="avatar-large">
                <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Profil">
            </div>
            <h2 class="user-name">PRENOM NOM <span class="edit-icon">📝</span></h2>
        </section>

        <div class="accordion">
            <div class="accordion-header purple" onclick="toggleAccordion('family-list')">
                <div class="header-left">
                    <img src="https://cdn-icons-png.flaticon.com/512/681/681494.png" class="header-icon" alt="famille">
                    <span class="header-title">Votre famille</span>
                </div>
                <span class="chevron">∨</span>
            </div>
            <div id="family-list" class="accordion-content open">
                <div class="member-item">
                    <div class="member-info">
                        <span class="name">NOM Prenom</span>
                        <small>Aidant</small>
                    </div>
                    <button name="accountDelete" class="btn-delete"><span>❌</span> Supprimer</button>
                </div>
                <div class="member-item">
                    <div class="member-info">
                        <span class="name">NOM Prenom</span>
                        <small>Professionnel</small>
                    </div>
                    <button name="accountDelete" class="btn-delete"><span>❌</span> Supprimer</button>
                </div>
                <div class="member-item">
                    <div class="member-info">
                        <span class="name">NOM Prenom</span>
                        <small>Aidé</small>
                    </div>
                    <button name="accountDelete" class="btn-delete"><span>❌</span> Supprimer</button>
                </div>
            </div>
        </div>

        <div class="accordion">
            <div class="accordion-header purple-light" onclick="toggleAccordion('add-member')">
                <div class="header-left">
                    <span class="header-icon-plus">⊕</span>
                    <span class="header-title">Ajouter un membre</span>
                </div>
                <span class="chevron">∨</span>
            </div>
            <div id="add-member" class="accordion-content">
                <div class="add-row">
                    <span>Ajouter un aidant</span>
                    <button name="accountAdd" class="btn-add-member" onclick="openInviteModal()"><span>+</span> Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un professionnel</span>
                    <button name="accountAdd" class="btn-add-member"><span>+</span> Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un aidé</span>
                    <button name="accountAdd" class="btn-add-member"><span>+</span> Ajouter</button>
                </div>
            </div>
        </div>

        <div class="logout-container">
            
            <a href="/view/main.view.php" class="btn-logout">
                <svg class="logout-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 3H19C20.1046 3 21 3.89543 21 5V19C21 20.1046 20.1046 21 19 21H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 17L15 12L10 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Déconnexion</span>
            </a>

            <form action="../controler/account.ctrl.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement votre compte ? Cette action est irréversible.');" style="width: 100%;">
    
                <input type="hidden" name="action" value="supprimer_compte">
                
                <button type="submit" class="btn-logout btn-danger" style="margin-top: 15px; width: 100%; border: none; cursor: pointer; font-family: inherit; font-size: inherit;">
                    <span style="font-size: 1.2rem;">🗑️</span>
                    <span>Supprimer le compte</span>
                </button>

            </form>

        </div>
        </form>
    </main>

    <div id="inviteModal" class="modal">
        <div class="modal-card">
            <p>Invitez un aidant à rejoindre la famille</p>
            <input type="email" placeholder="Entrez l'adresse mail">
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeInviteModal()"><span>❌</span> Annuler</button>
                <button class="btn-send"><span>🚀</span> Envoyer</button>
            </div>
        </div>
    </div>

    <script>
        function toggleAccordion(id) {
            const content = document.getElementById(id);
            content.classList.toggle('open');
        }

        function openInviteModal() {
            document.getElementById('inviteModal').style.display = 'flex';
        }

        function closeInviteModal() {
            document.getElementById('inviteModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                closeInviteModal();
            }
        }
    </script>
<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
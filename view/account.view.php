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

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Mon compte</span>
        </nav>

        <section class="profile-header">
            <div class="avatar-large">
                <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Profil">
            </div>
            <h2 class="user-name">
                <?php echo htmlspecialchars($user->getPrenom() . ' ' . $user->getNom()); ?>
                
                <button onclick="openEditModal()" style="background:none; border:none; cursor:pointer; color:inherit; vertical-align: middle;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </button>
            </h2>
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
                    <button class="btn-delete"><span>❌</span> Supprimer</button>
                </div>
                <div class="member-item">
                    <div class="member-info">
                        <span class="name">NOM Prenom</span>
                        <small>Professionnel</small>
                    </div>
                    <button class="btn-delete"><span>❌</span> Supprimer</button>
                </div>
                <div class="member-item">
                    <div class="member-info">
                        <span class="name">NOM Prenom</span>
                        <small>Aidé</small>
                    </div>
                    <button class="btn-delete"><span>❌</span> Supprimer</button>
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
                    <button class="btn-add-member" onclick="openInviteModal()"><span>+</span> Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un professionnel</span>
                    <button class="btn-add-member"><span>+</span> Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un aidé</span>
                    <button name="accountAdd" class="btn-add-member"><span>+</span> Ajouter</button>
                </div>
            </div>
        </div>

        <div class="logout-container">
            
            <a href="../controler/logout.ctrl.php" class="btn-logout">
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

    <div id="editProfileModal" class="modal">
        <div class="modal-card">
            <h3>Modifier mes informations</h3>
            
            <form action="../controler/account.ctrl.php" method="POST">
                <input type="hidden" name="action" value="modifier_infos">
                
                <label for="new_nom">Nom :</label>
                <input type="text" name="new_nom" id="new_nom" value="<?php echo htmlspecialchars($user->getNom()); ?>" required style="width: 100%; margin-bottom: 10px; padding: 8px;">
                
                <label for="new_prenom">Prénom :</label>
                <input type="text" name="new_prenom" id="new_prenom" value="<?php echo htmlspecialchars($user->getPrenom()); ?>" required style="width: 100%; margin-bottom: 20px; padding: 8px;">

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()"><span>❌</span> Annuler</button>
                    <button type="submit" class="btn-send"><span>💾</span> Enregistrer</button>
                </div>
            </form>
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

                // Ajoutez ceci dans votre bloc <script> existant
        function openEditModal() {
            document.getElementById('editProfileModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editProfileModal').style.display = 'none';
        }

        // Mettre à jour la fermeture au clic en dehors (window.onclick)
        window.onclick = function(event) {
            // Si on clique sur le fond gris de l'invitation
            if (event.target == document.getElementById('inviteModal')) {
                closeInviteModal();
            }
            // Si on clique sur le fond gris de la modification
            if (event.target == document.getElementById('editProfileModal')) {
                closeEditModal();
            }
        }
    </script>
    <footer class="footer">FOOTER</footer>
</body>
</html>
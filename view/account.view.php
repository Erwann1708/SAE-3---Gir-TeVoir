<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/accountstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
    <style>
        .family-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .family-row.active {
            background-color: #f0f4ff; /* Bleu très clair pour la famille active */
            border-left: 4px solid #6c5ce7;
        }
        .family-info {
            display: flex;
            flex-direction: column;
        }
        .family-role {
            font-size: 0.85em;
            color: #666;
        }
        .btn-switch {
            background-color: #fff;
            border: 1px solid #6c5ce7;
            color: #6c5ce7;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }
        .btn-switch:hover {
            background-color: #6c5ce7;
            color: #fff;
        }
        .badge-active {
            background-color: #6c5ce7;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8em;
        }
        .create-family-form {
            padding: 15px;
            background-color: #fafafa;
            margin-top: 10px;
            border-top: 1px dashed #ccc;
        }
        .input-inline {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 70%;
        }
    </style>
</head>
<body>

    <?php 
      $pageTitle = "GIR & te voir"; 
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
            <span class="separator">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </span> 
            <span class="current">Mon compte</span>
        </nav>
        
        <section class="profile-header">
            <div class="avatar-large">
                <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Profil">
            </div>
            <h2 class="user-name">
                <?php echo htmlspecialchars($user->getPrenom() . ' ' . $user->getNom()); ?>
                <button type="button" onclick="openEditModal()" class="icon-btn" title="Modifier">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6c5ce7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                </button>
            </h2>
        </section>

        <?php if (!empty($message)): ?>
            <div style="background-color:#d4edda; color:#155724; padding:10px; margin:10px 0; border-radius:5px; text-align:center;">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="accordion">
            <div class="accordion-header purple" onclick="toggleAccordion('families-list')">
                <div class="header-left">
                    <svg class="header-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span class="header-title">Mes Familles</span>
                </div>
                <svg class="chevron-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div id="families-list" class="accordion-content">
                
                <?php if (!empty($familles)): ?>
                    <?php foreach ($familles as $f): ?>
                        <?php 
                            $isActive = (isset($currentFamilleId) && $f['famille_id'] == $currentFamilleId);
                        ?>
                        <div class="family-row <?= $isActive ? 'active' : '' ?>">
                            <div class="family-info">
                                <strong class="name">
                                    <?= htmlspecialchars($f['nom']) ?>
                                    <?php if($isActive): ?>
                                        <span class="badge-active">Active</span>
                                    <?php endif; ?>
                                </strong>
                                <span class="family-role">Mon rôle : <?= htmlspecialchars($f['role']) ?></span>
                            </div>

                            <?php if(!$isActive): ?>
                                <form action="../controler/account.ctrl.php" method="POST">
                                    <input type="hidden" name="action" value="changer_famille">
                                    <input type="hidden" name="famille_id" value="<?= $f['famille_id'] ?>">
                                    <button type="submit" class="btn-switch">Basculer</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="padding:10px;">Aucune famille trouvée.</p>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['role_famille']) && $_SESSION['role_famille'] === 'ADMIN'): ?>
                    
                    <div class="create-family-form">
                        <h4>Créer une nouvelle famille</h4>
                        <form action="../controler/account.ctrl.php" method="POST" style="display:flex; gap:10px;">
                            <input type="hidden" name="action" value="creer_famille">
                            <input type="text" name="nom_famille" placeholder="Nom de la nouvelle famille..." required class="input-inline">
                            <button type="submit" class="btn-add-member" style="margin:0;">Créer</button>
                        </form>
                    </div>

                <?php endif; ?>
            </div>
        </div>
        <div class="accordion">
            <div class="accordion-header purple-light" onclick="toggleAccordion('members-list')">
                <div class="header-left">
                    <img src="https://cdn-icons-png.flaticon.com/512/681/681494.png" class="header-icon" alt="famille">
                    <span class="header-title">Membres (Famille active)</span>
                </div>
                <svg class="chevron-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div id="members-list" class="accordion-content open">
                <?php if (empty($membres)): ?>
                    <p style="padding:15px; text-align:center; color:#666;">Votre famille est vide. Ajoutez des membres !</p>
                <?php else: ?>
                    <?php foreach ($membres as $m): ?>
                        <div class="member-item">
                            <div class="member-info">
                                <span class="name">
                                    <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
                                    <?php if($m['email'] === $user->getEmail()) echo " (Moi)"; ?>
                                </span>
                                <span class="role-badge"><?= htmlspecialchars($m['role']) ?></span>
                            </div>
                            <?php 
                                // Protection : Seul l'admin peut supprimer (si nécessaire)
                                // Ou on laisse ouvert comme dans ton code initial
                                if($m['email'] !== $user->getEmail()): 
                            ?>
                                <button type="button" class="btn-icon-delete" title="Supprimer">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="accordion">
            <div class="accordion-header purple-light" onclick="toggleAccordion('add-member')">
                <div class="header-left">
                    <svg class="header-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6c5ce7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span class="header-title">Ajouter un membre</span>
                </div>
                <svg class="chevron-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
            <div id="add-member" class="accordion-content">
                <div class="add-row">
                    <span>Ajouter un aidant</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('AIDANT')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Ajouter
                    </button>
                </div>
                <div class="add-row">
                    <span>Ajouter un professionnel</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('PROFESSIONNEL')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Ajouter
                    </button>
                </div>
                <div class="add-row">
                    <span>Ajouter un aidé</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('AIDE')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Ajouter
                    </button>
                </div>
            </div>
        </div>

        <div class="logout-container">
            <a href="../controler/logout.ctrl.php" class="btn-logout">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Déconnexion
            </a>
            
            <form action="../controler/account.ctrl.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement votre compte ?');" style="width:100%;">
                <input type="hidden" name="action" value="supprimer_compte">
                <button type="submit" class="btn-logout btn-danger">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                    Supprimer le compte
                </button>
            </form>
        </div>
    </main>

    <div id="inviteModal" class="modal">
        <div class="modal-card">
            <h3>Inviter un membre</h3>
            <form action="../controler/account.ctrl.php" method="POST">
                <input type="hidden" name="action" value="invite">
                <label>Adresse email :</label>
                <input type="email" name="email_invite" placeholder="email@exemple.com" required style="width:100%; padding:8px; margin-bottom:10px;">
                <label>Rôle :</label>
                <select name="role_invite" id="roleSelect" style="width:100%; padding:8px; margin-bottom:20px;">
                    <option value="AIDANT">Aidant</option>
                    <option value="PROFESSIONNEL">Professionnel</option>
                    <option value="AIDE">Aidé</option>
                </select>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeInviteModal()">Annuler</button>
                    <button type="submit" class="btn-send">Envoyer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editProfileModal" class="modal">
        <div class="modal-card">
            <h3>Modifier mes informations</h3>
            <form action="../controler/account.ctrl.php" method="POST">
                <input type="hidden" name="action" value="modifier_infos">
                <label>Nom :</label>
                <input type="text" name="new_nom" value="<?php echo htmlspecialchars($user->getNom()); ?>" required style="width:100%; padding:8px; margin-bottom:10px;">
                <label>Prénom :</label>
                <input type="text" name="new_prenom" value="<?php echo htmlspecialchars($user->getPrenom()); ?>" required style="width:100%; padding:8px; margin-bottom:20px;">
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Annuler</button>
                    <button type="submit" class="btn-send">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAccordion(id) {
            const el = document.getElementById(id);
            const header = el.previousElementSibling;
            el.classList.toggle('open');
            // Animation de rotation du chevron
            const chevron = header.querySelector('.chevron-icon');
            if(el.classList.contains('open')) {
                chevron.style.transform = 'rotate(180deg)';
            } else {
                chevron.style.transform = 'rotate(0deg)';
            }
        }

        // Modals
        function openInviteModal(role) {
            document.getElementById('inviteModal').style.display = 'flex';
            if(role) document.getElementById('roleSelect').value = role;
        }
        function closeInviteModal() { document.getElementById('inviteModal').style.display = 'none'; }
        
        function openEditModal() { document.getElementById('editProfileModal').style.display = 'flex'; }
        function closeEditModal() { document.getElementById('editProfileModal').style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target == document.getElementById('inviteModal')) closeInviteModal();
            if (event.target == document.getElementById('editProfileModal')) closeEditModal();
        }
    </script>
<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
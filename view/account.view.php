<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/accountstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background-color: #f0f4ff;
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
        .btn-switch:hover { background-color: #6c5ce7; color: #fff; }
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
        /* Nouveaux styles pour les boutons d'action famille */
        .family-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-icon-action {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1em;
            padding: 5px;
            color: #95a5a6;
            transition: color 0.2s;
        }
        .btn-icon-action.edit:hover { color: #3498db; }
        .btn-icon-action.delete:hover { color: #e74c3c; }
    </style>
</head>
<body>

    <?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> 
            <span class="separator"><i class="fa-solid fa-chevron-right" style="font-size: 0.8em;"></i></span> 
            <span class="current">Mon compte</span>
        </nav>
        
        <section class="profile-header">
            <div class="avatar-large">
                <img src="https://cdn-icons-png.flaticon.com/512/1144/1144760.png" alt="Profil">
            </div>
            <h2 class="user-name">
                <?php echo htmlspecialchars($user->getPrenom() . ' ' . $user->getNom()); ?>
                <button type="button" onclick="openEditModal()" class="icon-btn" title="Modifier">
                    <i class="fa-solid fa-pen-to-square"></i>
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
                    <i class="fa-solid fa-users header-icon"></i>
                    <span class="header-title">Mes Familles</span>
                </div>
                <i class="fa-solid fa-chevron-down chevron-icon"></i>
            </div>
            <div id="families-list" class="accordion-content">
                
                <?php if (!empty($familles)): ?>
                    <?php foreach ($familles as $f): ?>
                        <?php 
                            $isActive = (isset($currentFamilleId) && $f['famille_id'] == $currentFamilleId);
                            $isAdminOfThis = ($f['role'] === 'ADMIN');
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

                            <div class="family-actions">
                                <?php if(!$isActive): ?>
                                    <form action="../controler/account.ctrl.php" method="POST" style="margin:0;">
                                        <input type="hidden" name="action" value="changer_famille">
                                        <input type="hidden" name="famille_id" value="<?= $f['famille_id'] ?>">
                                        <button type="submit" class="btn-switch">Basculer</button>
                                    </form>
                                <?php endif; ?>

                                <?php if($isAdminOfThis): ?>
                                    <button type="button" class="btn-icon-action edit" title="Renommer" 
                                            onclick="openRenameModal('<?= $f['famille_id'] ?>', '<?= htmlspecialchars($f['nom'], ENT_QUOTES) ?>')">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <form action="../controler/account.ctrl.php" method="POST" style="margin:0;" onsubmit="return confirm('Attention ! Supprimer cette famille effacera toutes les données associées (budget, documents, membres...). Continuer ?');">
                                        <input type="hidden" name="action" value="supprimer_famille">
                                        <input type="hidden" name="famille_id" value="<?= $f['famille_id'] ?>">
                                        <button type="submit" class="btn-icon-action delete" title="Supprimer la famille">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="padding:10px;">Aucune famille trouvée.</p>
                <?php endif; ?>
                
                <?php if ((isset($_SESSION['role_famille']) && $_SESSION['role_famille'] === 'ADMIN') || empty($familles)): ?>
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
                    <i class="fa-solid fa-user-group header-icon"></i>
                    <span class="header-title">Membres (Famille active)</span>
                </div>
                <i class="fa-solid fa-chevron-down chevron-icon"></i>
            </div>
            <div id="members-list" class="accordion-content open">
                <?php if (empty($membres)): ?>
                    <p style="padding:15px; text-align:center; color:#666;">Votre famille est vide ou aucune famille sélectionnée.</p>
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
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="accordion">
            <div class="accordion-header purple-light" onclick="toggleAccordion('add-member')">
                <div class="header-left">
                    <i class="fa-solid fa-user-plus header-icon"></i>
                    <span class="header-title">Ajouter un membre</span>
                </div>
                <i class="fa-solid fa-chevron-down chevron-icon"></i>
            </div>
            <div id="add-member" class="accordion-content">
                <div class="add-row">
                    <span>Ajouter un aidant</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('AIDANT')">Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un professionnel</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('AUTRE')">Ajouter</button>
                </div>
                <div class="add-row">
                    <span>Ajouter un aidé</span>
                    <button type="button" class="btn-add-member" onclick="openInviteModal('AIDE')">Ajouter</button>
                </div>
            </div>
        </div>

        <div class="logout-container">
            <a href="../controler/logout.ctrl.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket" style="margin-right:8px;"></i> Déconnexion
            </a>
            
            <form action="../controler/account.ctrl.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement votre compte ?');" style="width:100%;">
                <input type="hidden" name="action" value="supprimer_compte">
                <button type="submit" class="btn-logout btn-danger">
                    <i class="fa-solid fa-user-xmark" style="margin-right:8px;"></i> Supprimer le compte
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
                    <option value="AUTRE">Professionnel</option>
                    <option value="AIDE">Aidé</option>
                </select>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('inviteModal').style.display='none'">Annuler</button>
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
                    <button type="button" class="btn-cancel" onclick="document.getElementById('editProfileModal').style.display='none'">Annuler</button>
                    <button type="submit" class="btn-send">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="renameFamilyModal" class="modal">
        <div class="modal-card">
            <h3>Renommer la famille</h3>
            <form action="../controler/account.ctrl.php" method="POST">
                <input type="hidden" name="action" value="renommer_famille">
                <input type="hidden" name="famille_id" id="rename_famille_id">
                
                <label>Nouveau nom :</label>
                <input type="text" name="nouveau_nom" id="rename_famille_nom" required style="width:100%; padding:8px; margin-bottom:20px;">
                
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('renameFamilyModal').style.display='none'">Annuler</button>
                    <button type="submit" class="btn-send">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAccordion(id) {
            const el = document.getElementById(id);
            const header = el.previousElementSibling;
            el.classList.toggle('open');
            const chevron = header.querySelector('.chevron-icon');
            if(el.classList.contains('open')) {
                chevron.style.transform = 'rotate(180deg)';
            } else {
                chevron.style.transform = 'rotate(0deg)';
            }
        }

        // Modals Helpers
        function openInviteModal(role) {
            document.getElementById('inviteModal').style.display = 'flex';
            if(role) document.getElementById('roleSelect').value = role;
        }
        
        function openEditModal() { 
            document.getElementById('editProfileModal').style.display = 'flex'; 
        }

        function openRenameModal(id, nom) {
            document.getElementById('rename_famille_id').value = id;
            document.getElementById('rename_famille_nom').value = nom;
            document.getElementById('renameFamilyModal').style.display = 'flex';
        }

        // Fermer si clic dehors
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
<script src="../js/feedback.js"></script>
<?php include_once(__DIR__ . '/footer.view.php'); ?>

</body>
</html>
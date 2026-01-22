<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos aides - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/aidestyle.css?v=<?php echo time(); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

    <?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">

    <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); ?>
    <?php endif; ?>

        <nav class="breadcrumb">
            <a href="../controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Vos aides</span>
        </nav>

        <div id="section-liste">
            <section class="intro-card">
                <div class="intro-content">
                    <img src="https://cdn-icons-png.flaticon.com/512/2907/2907150.png" alt="Papier" class="intro-img">
                    <div>
                        <h3>Suivez vos demandes d’aides sans difficulté !</h3>
                        <p style="opacity:0.9; font-size:0.9rem;">De la demande à la réception, gardez le fil de vos démarches.</p>
                    </div>
                </div>
            </section>

            <div style="margin: 0 20px 20px 20px; text-align: right;">
                <button onclick="document.getElementById('modalCustom').showModal()" class="btn-create-custom">
                    <i class="fas fa-plus-circle"></i> Créer une aide personnalisée
                </button>
            </div>

            <div class="aides-container">
                <?php if (isset($mesAides) && !empty($mesAides)): ?>
                    <?php foreach ($mesAides as $aide): ?>
                        <?php
                            $statut = $aide['statut'];
                            $color = 'blue'; $text = $statut; $icon = 'fa-question';

                            switch($statut) {
                                case 'A_DEMANDER': $color = 'purple'; $text = 'À demander'; $icon = 'fa-file-signature'; break;
                                case 'EN_ATTENTE': $color = 'orange'; $text = 'En attente'; $icon = 'fa-hourglass-half'; break;
                                case 'DOC_MANQUANT': $color = 'red'; $text = 'Doc. manquant'; $icon = 'fa-exclamation-circle'; break;
                                case 'RECU': $color = 'green'; $text = 'Reçu'; $icon = 'fa-check-circle'; break;
                                case 'ARCHIVE': $color = 'gray'; $text = 'Archivé'; $icon = 'fa-archive'; break;
                            }

                            $isRenouvellement = false;
                            if (isset($aide['rappel_info']) && $aide['rappel_info']) {
                                $today = date('Y-m-d');
                                if ($today >= $aide['rappel_info']['date_rappel']) {
                                    $color = 'blue'; $text = 'À Renouveler'; $icon = 'fa-sync-alt';
                                    $isRenouvellement = true;
                                }
                            }
                            
                            $descJS = addslashes($aide['description'] ?? "Pas de description.");
                            $lienJS = addslashes($aide['lien'] ?? ""); 
                            $docsJS = addslashes($aide['document_requis'] ?? ""); 
                            $fichiersJSON = htmlspecialchars(json_encode($aide['fichiers'], JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="aide-item" style="border-left-color: var(--<?php echo $color; ?>)">
                            <div>
                                <p class="aide-title"><?php echo htmlspecialchars($aide['nom']); ?></p>
                                <span class="status-badge <?php echo $color; ?>"><i class="fas <?php echo $icon; ?>"></i> <?php echo $text; ?></span>
                                <?php if(count($aide['fichiers']) > 0): ?>
                                    <span style="font-size:0.8rem; color:#7f8c8d; margin-left:10px;">
                                        <i class="fas fa-paperclip"></i> <?php echo count($aide['fichiers']); ?> doc(s)
                                    </span>
                                <?php endif; ?>
                            </div>
                            <button class="btn-ouvrir" onclick="voirDetails('<?php echo $aide['aide_id']; ?>', '<?php echo addslashes($aide['nom']); ?>', '<?php echo $statut; ?>', <?php echo $isRenouvellement ? 'true' : 'false'; ?>, '<?php echo $descJS; ?>', '<?php echo $lienJS; ?>', '<?php echo $fichiersJSON; ?>', '<?php echo $docsJS; ?>')">
                                Ouvrir
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center; padding:50px; background:white; border-radius:20px;">
                        <p style="color:#7f8c8d; font-weight:bold;">Aucune aide suivie pour le moment.</p>
                        <a href="../controler/question.ctrl.php" class="btn-ouvrir">Lancer le simulateur</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="section-detail" style="display: none;">
            <button class="btn-revenir" onclick="retourListe()"><i class="fas fa-arrow-left"></i> Retour</button>
            
            <div class="detail-header" id="detail-nom-aide">Nom de l'aide</div>
            <div class="detail-card">
                
                <div class="current-status-box">
                    <strong>Statut actuel :</strong> <span id="detail-status-text" style="font-weight:bold;">...</span>
                </div>

                <div style="background:#f8f9fa; padding:20px; border-radius:12px; margin-bottom:20px; border-left:4px solid #6c5ce7;">
                    <h4 style="margin-top:0; color:#2c3e50;"><i class="fas fa-info-circle"></i> Infos</h4>
                    <p id="detail-description" style="color:#555; line-height:1.6; margin-bottom:15px;"></p>
                    <a id="detail-lien" href="#" target="_blank" class="btn-goat bg-teal" style="display:none; text-decoration:none; width:fit-content;">
                        <i class="fas fa-external-link-alt"></i> Accéder au site officiel
                    </a>
                </div>

                <div class="action-grid">
                    
                    <div id="bloc-renouvellement" style="display:none;">
                        <form action="../controler/aides.ctrl.php" method="POST">
                            <input type="hidden" name="action" value="validate_renewal">
                            <input type="hidden" name="aide_id" id="form-renew-id">
                            <button type="submit" class="btn-goat bg-blue">
                                <i class="fas fa-calendar-check"></i> VALIDER LE RENOUVELLEMENT
                            </button>
                        </form>
                    </div>

                    <div class="rappel-box" style="border-style: solid; border-color:#dfe6e9;">
                        <span class="rappel-title"><i class="fas fa-folder-open"></i> Mes documents</span>
                        
                        <div id="file-list-container" style="margin-bottom:15px;"></div>

                        <div id="checklist-container" class="checklist-container" style="display:none;">
                            <span class="checklist-title"><i class="fas fa-list-check"></i> Documents à fournir :</span>
                            <div id="checklist-items"></div>
                        </div>
                        
                        <form action="../controler/aides.ctrl.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload_file">
                            <input type="hidden" name="aide_id" id="form-upload-id">
                            <input type="file" name="document" id="real-file-input" style="display:none;" accept=".pdf, .jpg, .jpeg, .png" onchange="this.form.submit()">
                            <label for="real-file-input" class="btn-goat bg-purple" style="cursor:pointer; display:block; text-align:center; width:fit-content; margin:0 auto;">
                                <i class="fas fa-file-upload"></i> Ajouter un document
                            </label>
                            <p style="text-align:center; font-size:0.8rem; color:#e74c3c; font-weight:bold; margin-top:5px;">
                                <i class="fas fa-exclamation-circle"></i> PDF, JPG, PNG uniquement.
                            </p>
                        </form>
                    </div>

                    <div style="margin-top:10px;">
                        <p style="margin-bottom:8px; font-weight:bold; color:#555;">Mettre à jour le statut :</p>
                        <form action="../controler/aides.ctrl.php" method="POST" class="status-group">
                            <input type="hidden" name="action" value="update_statut">
                            <input type="hidden" name="aide_id" id="form-statut-id">
                            
                            <button type="submit" name="statut" value="A_DEMANDER" class="btn-statut-opt purple">À demander</button>
                            <button type="submit" name="statut" value="EN_ATTENTE" class="btn-statut-opt orange">En attente</button>
                            <button type="submit" name="statut" value="DOC_MANQUANT" class="btn-statut-opt red">Docs manquants</button>
                            <button type="button" onclick="openRecuModal()" class="btn-statut-opt green">Reçu</button>
                            <button type="submit" name="statut" value="ARCHIVE" class="btn-statut-opt gray">Archivé</button>
                        </form>
                    </div>

                    <div id="rappel-active" class="rappel-box" style="display:none;">
                        <span class="rappel-title"><i class="fas fa-sync-alt"></i> Configurer le renouvellement automatique</span>
                        <form action="../controler/aides.ctrl.php" method="POST">
                            <input type="hidden" name="action" value="create_rappel">
                            <input type="hidden" name="aide_id" id="form-rappel-id">
                            
                            <div style="display:flex; flex-direction:column; gap:10px;">
                                <select name="frequence" class="input-goat" style="width:100%;" required>
                                    <option value="mensuel">Mensuel (Alerte 7 jours avant)</option>
                                    <option value="annuel">Annuel (Alerte 1 mois avant)</option>
                                </select>
                                <label style="font-size:0.9rem; color:#555; margin-bottom:-5px;">Date d'acceptation / de début :</label>
                                <input type="date" name="date_acceptation" class="input-goat" style="width:100%; box-sizing:border-box;" required>
                            </div>
                            <button type="submit" class="btn-create-rappel" style="width:100%; margin-top:15px;">Activer le suivi</button>
                        </form>
                    </div>

                    <div id="rappel-locked" class="rappel-box" style="display:none; opacity: 0.6; background: #eee; border-color: #ddd;">
                        <p style="margin: 0; color: #7f8c8d; font-style: italic; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-lock"></i> 
                            Validez l'aide (Statut "Reçu") pour configurer le renouvellement.
                        </p>
                    </div>

                    <form action="../controler/aides.ctrl.php" method="POST" onsubmit="return confirm('Confirmer la suppression définitive ?');" style="margin-top:10px;">
                        <input type="hidden" name="action" value="delete_aide">
                        <input type="hidden" name="aide_id" id="form-delete-id">
                        <button type="submit" class="btn-goat bg-red">
                            <i class="fas fa-trash-alt"></i> Supprimer l'aide
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <dialog id="modalCustom">
            <h3 style="color:#6c5ce7; margin-top:0; text-align:center;"><i class="fas fa-magic"></i> Créer une aide</h3>
            <form action="../controler/aides.ctrl.php" method="POST" class="custom-form">
                <input type="hidden" name="action" value="create_custom">
                
                <label>Nom de l'aide *</label>
                <input type="text" name="nom_aide" required placeholder="Ex: Aide régionale vélo, Bourse...">

                <label>Description</label>
                <textarea name="description" placeholder="A quoi sert cette aide ?"></textarea>

                <label>Documents requis (séparés par des virgules)</label>
                <input type="text" name="documents" placeholder="Ex: RIB, Carte d'identité, Facture">

                <label>Lien officiel </label>
                <input type="url" name="lien" placeholder="https://...">

                <div style="display:flex; justify-content:space-between; margin-top:20px;">
                    <button type="button" onclick="document.getElementById('modalCustom').close()" style="background:none; border:none; cursor:pointer; color:#7f8c8d;">Annuler</button>
                    <button type="submit" class="btn-create-custom" style="width:auto;">Ajouter cette aide</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalRecu">
            <h3 style="color:#27ae60; margin-top:0;"><i class="fas fa-check-circle"></i> Félicitations !</h3>
            <p>Vous avez reçu cette aide. Profitons-en pour mettre à jour votre suivi.</p>
            <form action="../controler/aides.ctrl.php" method="POST">
                <input type="hidden" name="action" value="confirm_receipt">
                <input type="hidden" name="aide_id" id="form-recu-id">
                <input type="hidden" name="nom_aide_hidden" id="form-recu-nom">
                <div class="toggle-section" id="box-budget">
                    <label class="row-check"><input type="checkbox" name="add_budget" value="1" onchange="toggleFields('box-budget')"> Cette aide verse un revenu financier ?</label>
                    <div class="hidden-fields">
                        <label>Montant (€) :</label>
                        <input type="number" name="montant_revenu" class="input-goat" step="0.01" style="width:100px;">
                        <select name="frequence_revenu" class="input-goat">
                            <option value="Ponctuel">Une fois</option>
                            <option value="Mensuel">Tous les mois</option>
                        </select>
                    </div>
                </div>
                <div class="toggle-section" id="box-rappel">
                    <label class="row-check"><input type="checkbox" name="add_rappel" value="1" onchange="toggleFields('box-rappel')"> Programmer un rappel de renouvellement ?</label>
                    <div class="hidden-fields">
                        <label style="display:block; font-size:0.9rem; color:#666;">Date d'acceptation du dossier (pour le calcul) :</label>
                        <input type="date" name="date_acceptation" class="input-goat" value="<?= date('Y-m-d') ?>">
                        <select name="frequence_rappel" class="input-goat" style="margin-top:10px; width:100%;">
                            <option value="annuel">Annuel (Alerte 1 mois avant)</option>
                            <option value="mensuel">Mensuel (Alerte 7 jours avant)</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex; justify-content:space-between; margin-top:20px;">
                    <button type="button" onclick="document.getElementById('modalRecu').close()" style="background:none; border:none; cursor:pointer; color:#7f8c8d;">Annuler</button>
                    <button type="submit" class="btn-create-rappel" style="background:#27ae60;">Confirmer</button>
                </div>
            </form>
        </dialog>

    </main>

    <script>
        // Vérifier si une aide est déjà sélectionnée au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');
            const aideId = urlParams.get('id');
            
            if (action === 'view' && aideId) {
                // Trouver l'aide correspondante dans la liste
                <?php if (isset($mesAides) && !empty($mesAides)): ?>
                    <?php foreach ($mesAides as $aide): ?>
                        <?php 
                            $statut = $aide['statut'];
                            $isRenouvellement = false;
                            if (isset($aide['rappel_info']) && $aide['rappel_info']) {
                                $today = date('Y-m-d');
                                if ($today >= $aide['rappel_info']['date_rappel']) {
                                    $isRenouvellement = true;
                                }
                            }
                            $descJS = addslashes($aide['description'] ?? "Pas de description.");
                            $lienJS = addslashes($aide['lien'] ?? ""); 
                            $docsJS = addslashes($aide['document_requis'] ?? "");
                            $fichiersJSON = htmlspecialchars(json_encode($aide['fichiers']), ENT_QUOTES, 'UTF-8');
                        ?>
                        if (<?php echo $aide['aide_id']; ?> == <?php echo isset($aideSelectionnee) ? $aideSelectionnee['aide_id'] : 'null'; ?>) {
                            voirDetails(
                                <?php echo $aide['aide_id']; ?>, 
                                '<?php echo addslashes($aide['nom']); ?>', 
                                '<?php echo $statut; ?>', 
                                <?php echo $isRenouvellement ? 'true' : 'false'; ?>, 
                                '<?php echo $descJS; ?>', 
                                '<?php echo $lienJS; ?>', 
                                '<?php echo $fichiersJSON; ?>', 
                                '<?php echo $docsJS; ?>'
                            );
                        }
                    <?php endforeach; ?>
                <?php endif; ?>
            }
        });

        function voirDetails(id, nom, statutDB, isRenouvellement, description, lien, fichiersJSON, docsString) {
            document.getElementById('section-liste').style.display = 'none';
            document.getElementById('section-detail').style.display = 'block';
            document.getElementById('detail-nom-aide').innerText = nom;
            document.getElementById('detail-description').innerText = description;

            const linkBtn = document.getElementById('detail-lien');
            if (lien && lien.trim() !== "") {
                linkBtn.href = lien;
                linkBtn.style.display = 'inline-block';
            } else { linkBtn.style.display = 'none'; }

            // GESTION DES FICHIERS
            const fileContainer = document.getElementById('file-list-container');
            fileContainer.innerHTML = ''; 
            const fichiers = JSON.parse(fichiersJSON);
            
            if (fichiers.length > 0) {
                fichiers.forEach(f => {
                    const div = document.createElement('div');
                    div.style.cssText = 'display:flex; justify-content:space-between; align-items:center; background:white; padding:10px; margin-bottom:8px; border-radius:8px; border:1px solid #eee;';
                    div.innerHTML = `
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="fas fa-file-pdf" style="color:#e74c3c; font-size:1.2rem;"></i>
                            <span style="font-weight:bold; color:#555;">${f.nom_origine}</span>
                        </div>
                        <div style="display:flex; gap:5px;">
                            <a href="../controler/aides.ctrl.php?action=view_file&id=${f.fichier_id}" target="_blank" class="btn-create-rappel" style="padding:5px 10px; background:#9b59b6;" title="Visualiser"><i class="fas fa-eye"></i></a>
                            <a href="../controler/aides.ctrl.php?action=download_file&id=${f.fichier_id}" class="btn-create-rappel" style="padding:5px 10px; background:#0984e3;" title="Télécharger"><i class="fas fa-download"></i></a>
                            <form action="../controler/aides.ctrl.php" method="POST" onsubmit="return confirm('Supprimer ce fichier ?');" style="margin:0;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="fichier_id" value="${f.fichier_id}">
                                <button type="submit" class="btn-create-rappel" style="padding:5px 10px; background:#e74c3c;" title="Supprimer"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    `;
                    fileContainer.appendChild(div);
                });
            } else {
                fileContainer.innerHTML = '<p style="text-align:center; color:#bdc3c7; font-style:italic;">Aucun document ajouté.</p>';
            }

            // GESTION DE LA CHECKLIST
            const checklistContainer = document.getElementById('checklist-container');
            const checklistItems = document.getElementById('checklist-items');
            checklistItems.innerHTML = ''; // Reset

            if (docsString && docsString.trim() !== "") {
                const docs = docsString.split(',');
                docs.forEach(doc => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'checklist-item';
                    itemDiv.innerHTML = `
                        <label style="cursor:pointer; display:flex; align-items:center; gap:10px;">
                            <input type="checkbox" onclick="this.parentElement.style.textDecoration = this.checked ? 'line-through' : 'none'; this.parentElement.style.color = this.checked ? '#b2bec3' : '#555';">
                            <span>${doc.trim()}</span>
                        </label>
                    `;
                    checklistItems.appendChild(itemDiv);
                });
                checklistContainer.style.display = 'block';
            } else {
                checklistContainer.style.display = 'none';
            }

            // Statut et couleurs
            const statusBox = document.getElementById('detail-status-text');
            const renewBlock = document.getElementById('bloc-renouvellement');
            document.querySelectorAll('.btn-statut-opt').forEach(b => b.classList.remove('active'));

            if (isRenouvellement) {
                statusBox.innerHTML = '<i class="fas fa-sync-alt"></i> À Renouveler';
                statusBox.className = 'text-blue';
                renewBlock.style.display = 'block';
            } else {
                renewBlock.style.display = 'none';
                let label = '', className = '', icon = '';
                switch(statutDB) {
                    case 'A_DEMANDER': label='À demander'; className='text-purple'; icon='fa-file-signature'; document.querySelector('.btn-statut-opt.purple')?.classList.add('active'); break;
                    case 'EN_ATTENTE': label='En attente'; className='text-orange'; icon='fa-hourglass-half'; document.querySelector('.btn-statut-opt.orange')?.classList.add('active'); break;
                    case 'DOC_MANQUANT': label='Doc. manquant'; className='text-red'; icon='fa-exclamation-circle'; document.querySelector('.btn-statut-opt.red')?.classList.add('active'); break;
                    case 'RECU': label='Reçu'; className='text-green'; icon='fa-check-circle'; document.querySelector('.btn-statut-opt.green')?.classList.add('active'); break;
                    case 'ARCHIVE': label='Archivé'; className='text-gray'; icon='fa-archive'; document.querySelector('.btn-statut-opt.gray')?.classList.add('active'); break;
                    default: label=statutDB; className='text-blue'; icon='fa-question'; break;
                }
                statusBox.innerHTML = `<i class="fas ${icon}"></i> ${label}`;
                statusBox.className = className;
            }

            // Blocage Rappel
            const cleanStatut = statutDB ? statutDB.trim().toUpperCase() : '';
            const boxActive = document.getElementById('rappel-active');
            const boxLocked = document.getElementById('rappel-locked');
            if (cleanStatut === 'RECU') { boxActive.style.display = 'block'; boxLocked.style.display = 'none'; } 
            else { boxActive.style.display = 'none'; boxLocked.style.display = 'block'; }

            // IDs cachés
            document.getElementById('form-statut-id').value = id;
            document.getElementById('form-rappel-id').value = id;
            document.getElementById('form-delete-id').value = id;
            document.getElementById('form-renew-id').value = id;
            document.getElementById('form-upload-id').value = id;
            document.getElementById('form-recu-id').value = id;
            document.getElementById('form-recu-nom').value = nom;
        }

        function openRecuModal() { document.getElementById('modalRecu').showModal(); }
        function toggleFields(idBox) {
            const box = document.getElementById(idBox);
            const checkbox = box.querySelector('input[type="checkbox"]');
            const fields = box.querySelector('.hidden-fields');
            if (checkbox.checked) { fields.style.display = 'block'; box.classList.add('active'); } 
            else { fields.style.display = 'none'; box.classList.remove('active'); }
        }
        function retourListe() {
            document.getElementById('section-liste').style.display = 'block';
            document.getElementById('section-detail').style.display = 'none';
        }
    </script>
    <script src="../js/feedback.js"></script>
    <?php // include_once(__DIR__ . '/debug_perf.php'); ?>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>

    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
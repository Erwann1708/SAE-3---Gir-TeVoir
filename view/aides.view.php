<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos aides - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/aidestyle.css?v=<?php echo time(); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        <?php unset($_SESSION['feedback']); // on supprime le feedback après affichage ?>
    <?php endif; ?>




        <nav class="breadcrumb">
            <a href="../controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Vos aides</span>
        </nav>

        <div id="section-liste">
            <section class="intro-card">
                <div class="intro-content">
                    <div>
                        <h3>Suivez vos demandes d’aides sans difficulté !</h3>
                        <p style="opacity:0.9; font-size:0.9rem;">Gérez vos statuts, ajoutez vos documents et ne ratez aucun renouvellement.</p>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/512/2907/2907150.png" alt="Papier" class="intro-img">
                </div>
            </section>

            <div class="aides-container">
                <?php if (isset($mesAides) && !empty($mesAides)): ?>
                    <?php foreach ($mesAides as $aide): ?>
                        <?php
                            $statut = $aide['statut'];
                            $color = 'orange'; $text = 'En cours'; $icon = 'fa-spinner';

                            if ($statut === 'TERMINE') { $color = 'green'; $text = 'Terminé'; $icon = 'fa-check'; }
                            elseif ($statut === 'ANNULE') { $color = 'red'; $text = 'Annulé'; $icon = 'fa-times'; }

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
                            $fichiersJSON = htmlspecialchars(json_encode($aide['fichiers']), ENT_QUOTES, 'UTF-8');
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
                            <button class="btn-ouvrir" onclick="voirDetails('<?php echo $aide['aide_id']; ?>', '<?php echo addslashes($aide['nom']); ?>', '<?php echo $statut; ?>', <?php echo $isRenouvellement ? 'true' : 'false'; ?>, '<?php echo $descJS; ?>', '<?php echo $lienJS; ?>', '<?php echo $fichiersJSON; ?>')">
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
            <button class="btn-revenir" onclick="retourListe()"><i class="fas fa-arrow-left"></i> Revenir aux aides</button>
            
            <div class="detail-header" id="detail-nom-aide">Nom de l'aide</div>
            <div class="detail-card">
                
                <div class="current-status-box">
                    <strong>Statut actuel :</strong> <span id="detail-status-text" style="font-weight:bold;">En cours</span>
                </div>

                <div style="background:#f8f9fa; padding:20px; border-radius:12px; margin-bottom:20px; border-left:4px solid #6c5ce7;">
                    <h4 style="margin-top:0; color:#2c3e50;"><i class="fas fa-info-circle"></i> À propos de cette aide</h4>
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
                        
                        <form action="../controler/aides.ctrl.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload_file">
                            <input type="hidden" name="aide_id" id="form-upload-id">
                            
                            <input type="file" name="document" id="real-file-input" style="display:none;" onchange="this.form.submit()">
                            
                            <label for="real-file-input" class="btn-goat bg-purple" style="cursor:pointer; display:block; text-align:center; width:fit-content; margin:0 auto;">
                                <i class="fas fa-file-upload"></i> Ajouter un document
                            </label>
                            
                            <p style="text-align:center; font-size:0.8rem; color:#aaa; margin-top:5px;">(PDF, JPG, PNG acceptés)</p>
                        </form>
                    </div>

                    <div style="margin-top:10px;">
                        <p style="margin-bottom:8px; font-weight:bold; color:#555;">Changer le statut :</p>
                        <form action="../controler/aides.ctrl.php" method="POST" class="status-group">
                            <input type="hidden" name="action" value="update_statut">
                            <input type="hidden" name="aide_id" id="form-statut-id">
                            <button type="submit" name="statut" value="EN_COURS" class="btn-statut-opt orange">En cours</button>
                            <button type="submit" name="statut" value="TERMINE" class="btn-statut-opt green">Terminé</button>
                            <button type="submit" name="statut" value="ANNULE" class="btn-statut-opt red">Annulé</button>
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
                            Validez l'aide (Statut "Terminé") pour configurer le renouvellement.
                        </p>
                    </div>

                    <form action="../controler/aides.ctrl.php" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" style="margin-top:10px;">
                        <input type="hidden" name="action" value="delete_aide">
                        <input type="hidden" name="aide_id" id="form-delete-id">
                        <button type="submit" class="btn-goat bg-red">
                            <i class="fas fa-trash-alt"></i> Supprimer l'aide
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script>
        function voirDetails(id, nom, statutDB, isRenouvellement, description, lien, fichiersJSON) {
            document.getElementById('section-liste').style.display = 'none';
            document.getElementById('section-detail').style.display = 'block';
            
            document.getElementById('detail-nom-aide').innerText = nom;
            document.getElementById('detail-description').innerText = description;

            const linkBtn = document.getElementById('detail-lien');
            if (lien && lien.trim() !== "") {
                linkBtn.href = lien;
                linkBtn.style.display = 'inline-block';
            } else { linkBtn.style.display = 'none'; }

            const fileContainer = document.getElementById('file-list-container');
            fileContainer.innerHTML = ''; 
            const fichiers = JSON.parse(fichiersJSON);
            
            if (fichiers.length > 0) {
                fichiers.forEach(f => {
                    const div = document.createElement('div');
                    div.style.cssText = 'display:flex; justify-content:space-between; align-items:center; background:white; padding:10px; margin-bottom:8px; border-radius:8px; border:1px solid #eee;';
                    // ICI LA MODIFICATION : f.nom_origine
                    div.innerHTML = `
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="fas fa-file-pdf" style="color:#e74c3c; font-size:1.2rem;"></i>
                            <span style="font-weight:bold; color:#555;">${f.nom_origine}</span>
                            <span style="font-size:0.8rem; color:#999;">(${f.date_creation})</span>
                        </div>
                        <a href="../controler/aides.ctrl.php?action=download_file&id=${f.fichier_id}" class="btn-create-rappel" style="padding:5px 10px; font-size:0.8rem; text-decoration:none;">
                            <i class="fas fa-download"></i>
                        </a>
                    `;
                    fileContainer.appendChild(div);
                });
            } else {
                fileContainer.innerHTML = '<p style="text-align:center; color:#bdc3c7; font-style:italic;">Aucun document ajouté.</p>';
            }

            const statusBox = document.getElementById('detail-status-text');
            const renewBlock = document.getElementById('bloc-renouvellement');
            document.querySelectorAll('.btn-statut-opt').forEach(b => b.classList.remove('active'));

            if (isRenouvellement) {
                statusBox.innerHTML = '<i class="fas fa-sync-alt"></i> À Renouveler';
                statusBox.className = 'text-blue';
                renewBlock.style.display = 'block';
            } else {
                renewBlock.style.display = 'none';
                if(statutDB === 'EN_COURS') {
                    statusBox.innerHTML = '<i class="fas fa-spinner"></i> En cours';
                    statusBox.className = 'text-orange';
                    document.querySelector('.btn-statut-opt.orange').classList.add('active');
                } else if(statutDB === 'TERMINE') {
                    statusBox.innerHTML = '<i class="fas fa-check"></i> Terminé';
                    statusBox.className = 'text-green';
                    document.querySelector('.btn-statut-opt.green').classList.add('active');
                } else {
                    statusBox.innerHTML = '<i class="fas fa-times"></i> Annulé';
                    statusBox.className = 'text-red';
                    document.querySelector('.btn-statut-opt.red').classList.add('active');
                }
            }

            // --- LOGIQUE DE BLOCAGE ---
            const cleanStatut = statutDB ? statutDB.trim().toUpperCase() : '';
            const boxActive = document.getElementById('rappel-active');
            const boxLocked = document.getElementById('rappel-locked');

            if (cleanStatut === 'TERMINE') {
                boxActive.style.display = 'block';
                boxLocked.style.display = 'none';
            } else {
                boxActive.style.display = 'none';
                boxLocked.style.display = 'block';
            }

            // Mise à jour des IDs cachés
            document.getElementById('form-statut-id').value = id;
            document.getElementById('form-rappel-id').value = id;
            document.getElementById('form-delete-id').value = id;
            document.getElementById('form-renew-id').value = id;
            document.getElementById('form-upload-id').value = id;
        }

        function retourListe() {
            document.getElementById('section-liste').style.display = 'block';
            document.getElementById('section-detail').style.display = 'none';
        }
    </script>
    <script src="../js/feedback.js"></script>

    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
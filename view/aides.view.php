<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos aides - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/aidestyle.css?v=<?php echo time(); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Style simple pour la pop-up */
        dialog {
            border: none; border-radius: 16px; padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); width: 90%; max-width: 500px;
        }
        dialog::backdrop { background: rgba(0,0,0,0.5); backdrop-filter: blur(3px); }
        .toggle-section { margin-bottom: 15px; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #ddd; }
        .toggle-section.active { border-left-color: #27ae60; background: #e8f5e9; }
        .row-check { display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: bold; margin-bottom: 10px; }
        .hidden-fields { display: none; margin-top: 10px; padding-left: 25px; }
    </style>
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
                    <div>
                        <h3>Suivez vos demandes d’aides sans difficulté !</h3>
                        <p style="opacity:0.9; font-size:0.9rem;">De la demande à la réception, gardez le fil de vos démarches.</p>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/512/2907/2907150.png" alt="Papier" class="intro-img">
                </div>
            </section>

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
                            
                            $descJS = addslashes($aide['description'] ?? "");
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
                        <p style="color:#7f8c8d; font-weight:bold;">Aucune aide suivie.</p>
                        <a href="../controler/question.ctrl.php" class="btn-ouvrir">Simulateur</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="section-detail" style="display: none;">
            <button class="btn-revenir" onclick="retourListe()"><i class="fas fa-arrow-left"></i> Retour</button>
            <div class="detail-header" id="detail-nom-aide">Nom de l'aide</div>
            <div class="detail-card">
                <div class="current-status-box">
                    <strong>Statut :</strong> <span id="detail-status-text" style="font-weight:bold;">...</span>
                </div>

                <div style="background:#f8f9fa; padding:20px; border-radius:12px; margin-bottom:20px; border-left:4px solid #6c5ce7;">
                    <h4 style="margin-top:0; color:#2c3e50;"><i class="fas fa-info-circle"></i> Infos</h4>
                    <p id="detail-description" style="color:#555;"></p>
                    <a id="detail-lien" href="#" target="_blank" class="btn-goat bg-teal" style="display:none; width:fit-content;">
                        <i class="fas fa-external-link-alt"></i> Site officiel
                    </a>
                </div>

                <div class="action-grid">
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
                        </form>
                    </div>

                    <form action="../controler/aides.ctrl.php" method="POST" onsubmit="return confirm('Supprimer définitivement ?');" style="margin-top:10px;">
                        <input type="hidden" name="action" value="delete_aide">
                        <input type="hidden" name="aide_id" id="form-delete-id">
                        <button type="submit" class="btn-goat bg-red">
                            <i class="fas fa-trash-alt"></i> Supprimer l'aide
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <dialog id="modalRecu">
            <h3 style="color:#27ae60; margin-top:0;"><i class="fas fa-check-circle"></i> Félicitations !</h3>
            <p>Vous avez reçu cette aide. Profitons-en pour mettre à jour votre suivi.</p>
            
            <form action="../controler/aides.ctrl.php" method="POST">
                <input type="hidden" name="action" value="confirm_receipt">
                <input type="hidden" name="aide_id" id="form-recu-id">
                <input type="hidden" name="nom_aide_hidden" id="form-recu-nom">

                <div class="toggle-section" id="box-budget">
                    <label class="row-check">
                        <input type="checkbox" name="add_budget" value="1" onchange="toggleFields('box-budget')">
                        Cette aide verse un revenu financier ?
                    </label>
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
                    <label class="row-check">
                        <input type="checkbox" name="add_rappel" value="1" onchange="toggleFields('box-rappel')">
                        Programmer un rappel de renouvellement ?
                    </label>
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
                    div.innerHTML = `
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="fas fa-file-pdf" style="color:#e74c3c; font-size:1.2rem;"></i>
                            <span style="font-weight:bold; color:#555;">${f.nom_origine}</span>
                        </div>
                        <a href="../controler/aides.ctrl.php?action=download_file&id=${f.fichier_id}" class="btn-create-rappel" style="padding:5px 10px;">
                            <i class="fas fa-download"></i>
                        </a>
                    `;
                    fileContainer.appendChild(div);
                });
            } else {
                fileContainer.innerHTML = '<p style="text-align:center; color:#bdc3c7; font-style:italic;">Aucun document.</p>';
            }

        
            const statusBox = document.getElementById('detail-status-text');
            statusBox.innerHTML = statutDB; 
            

           
            document.getElementById('form-statut-id').value = id;
            document.getElementById('form-upload-id').value = id;
            document.getElementById('form-delete-id').value = id;
            
            
            document.getElementById('form-recu-id').value = id;
            document.getElementById('form-recu-nom').value = nom;
        }

        function openRecuModal() {
            document.getElementById('modalRecu').showModal();
        }

        function toggleFields(idBox) {
            const box = document.getElementById(idBox);
            const checkbox = box.querySelector('input[type="checkbox"]');
            const fields = box.querySelector('.hidden-fields');
            
            if (checkbox.checked) {
                fields.style.display = 'block';
                box.classList.add('active');
            } else {
                fields.style.display = 'none';
                box.classList.remove('active');
            }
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
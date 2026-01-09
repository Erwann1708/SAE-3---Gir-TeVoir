<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos aides - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/aidestyle.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <?php 
      $pageTitle = "Vos aides"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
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
                            // Si on dépasse la date de rappel
                            if (isset($aide['rappel_info']) && $aide['rappel_info']) {
                                $today = date('Y-m-d');
                                if ($today >= $aide['rappel_info']['date_rappel']) {
                                    $color = 'blue';
                                    $text = 'À Renouveler';
                                    $icon = 'fa-sync-alt';
                                    $isRenouvellement = true;
                                }
                            }
                        ?>
                        <div class="aide-item" style="border-left-color: var(--<?php echo $color; ?>)">
                            <div>
                                <p class="aide-title"><?php echo htmlspecialchars($aide['nom']); ?></p>
                                <span class="status-badge <?php echo $color; ?>"><i class="fas <?php echo $icon; ?>"></i> <?php echo $text; ?></span>
                            </div>
                            <button class="btn-ouvrir" onclick="voirDetails('<?php echo $aide['aide_id']; ?>', '<?php echo addslashes($aide['nom']); ?>', '<?php echo $statut; ?>', <?php echo $isRenouvellement ? 'true' : 'false'; ?>)">
                                Ouvrir
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center; padding:50px; background:white; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                        <i class="fas fa-folder-open" style="font-size:3rem; color:#bdc3c7; margin-bottom:15px;"></i>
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
                    <strong>Statut actuel :</strong> 
                    <span id="detail-status-text" style="font-weight:bold;">En cours</span>
                </div>

                <div class="action-grid">
                    
                    <div id="bloc-renouvellement" style="display:none;">
                        <form action="aides.ctrl.php" method="POST">
                            <input type="hidden" name="action" value="validate_renewal">
                            <input type="hidden" name="aide_id" id="form-renew-id">
                            <button type="submit" class="btn-goat bg-blue">
                                <i class="fas fa-calendar-check"></i> VALIDER LE RENOUVELLEMENT
                            </button>
                        </form>
                        <p style="text-align:center; font-size:0.85rem; color:#2980b9; margin-top:-10px;">
                            En cliquant, vous confirmez avoir fait la démarche. Le prochain rappel sera calculé automatiquement.
                        </p>
                    </div>

                    <button class="btn-goat bg-purple">
                        <i class="fas fa-file-upload"></i> Ajouter un document
                    </button>

                    <div style="margin-top:10px;">
                        <p style="margin-bottom:8px; font-weight:bold; color:#555;">Changer le statut :</p>
                        <form action="aides.ctrl.php" method="POST" class="status-group">
                            <input type="hidden" name="action" value="update_statut">
                            <input type="hidden" name="aide_id" id="form-statut-id">
                            
                            <button type="submit" name="statut" value="EN_COURS" class="btn-status-opt orange">En cours</button>
                            <button type="submit" name="statut" value="TERMINE" class="btn-status-opt green">Terminé</button>
                            <button type="submit" name="statut" value="ANNULE" class="btn-status-opt red">Annulé</button>
                        </form>
                    </div>

                    <div class="rappel-box">
                        <span class="rappel-title">
                            <i class="fas fa-sync-alt"></i> Configurer le renouvellement automatique
                        </span>
                        
                        <p style="font-size:0.85rem; color:#7f8c8d; margin-bottom:15px;">
                            Saisissez la date de début de votre aide. Nous vous préviendrons 
                            <strong>1 semaine avant</strong> chaque échéance mensuelle.
                        </p>

                        <form action="aides.ctrl.php" method="POST">
                            <input type="hidden" name="action" value="create_rappel">
                            <input type="hidden" name="aide_id" id="form-rappel-id">
                            
                            <div style="display:flex; flex-direction:column; gap:10px;">
                                <div>
                                    <label style="font-size:0.9rem; font-weight:bold; color:#555;">Fréquence :</label>
                                    <select name="frequence" class="input-goat" style="width:100%;" required>
                                        <option value="mensuel">Mensuel (Alerte 7 jours avant)</option>
                                        <option value="annuel">Annuel (Alerte 1 mois avant)</option>
                                    </select>
                                </div>

                                <div>
                                    <label style="font-size:0.9rem; font-weight:bold; color:#555;">Date d'acceptation / début :</label>
                                    <input type="date" name="date_acceptation" class="input-goat" style="width:100%; box-sizing:border-box;" required>
                                </div>
                            </div>

                            <button type="submit" class="btn-create-rappel" style="width:100%; margin-top:15px;">
                                Activer le suivi
                            </button>
                        </form>
                    </div>

                    <form action="aides.ctrl.php" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" style="margin-top:10px;">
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
        function voirDetails(id, nom, statutDB, isRenouvellement) {
            document.getElementById('section-liste').style.display = 'none';
            document.getElementById('section-detail').style.display = 'block';
            
            document.getElementById('detail-nom-aide').innerText = nom;
            
            // Gestion affichage Statut Texte et Couleur
            const statusBox = document.getElementById('detail-status-text');
            const renewBlock = document.getElementById('bloc-renouvellement');
            
            // Reset des boutons actifs
            document.querySelectorAll('.btn-status-opt').forEach(b => b.classList.remove('active'));

            if (isRenouvellement) {
                statusBox.innerHTML = '<i class="fas fa-sync-alt"></i> À Renouveler';
                statusBox.className = 'text-blue';
                renewBlock.style.display = 'block'; // Affiche le gros bouton bleu
            } else {
                renewBlock.style.display = 'none';
                if(statutDB === 'EN_COURS') {
                    statusBox.innerHTML = '<i class="fas fa-spinner"></i> En cours';
                    statusBox.className = 'text-orange';
                    document.querySelector('.btn-status-opt.orange').classList.add('active');
                } else if(statutDB === 'TERMINE') {
                    statusBox.innerHTML = '<i class="fas fa-check"></i> Terminé';
                    statusBox.className = 'text-green';
                    document.querySelector('.btn-status-opt.green').classList.add('active');
                } else {
                    statusBox.innerHTML = '<i class="fas fa-times"></i> Annulé';
                    statusBox.className = 'text-red';
                    document.querySelector('.btn-status-opt.red').classList.add('active');
                }
            }

            // Update IDs
            document.getElementById('form-statut-id').value = id;
            document.getElementById('form-rappel-id').value = id;
            document.getElementById('form-delete-id').value = id;
            document.getElementById('form-renew-id').value = id;
        }

        function retourListe() {
            document.getElementById('section-liste').style.display = 'block';
            document.getElementById('section-detail').style.display = 'none';
        }
    </script>
</body>
</html>
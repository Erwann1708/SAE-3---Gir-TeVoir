<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget - GIR & te voir</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="/view/design/budgetstyle.css?v=<?php echo time(); ?>">
    <style>
        /* Modales centrées */
        dialog {
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            margin: 0; width: 90%; max-width: 400px; padding: 25px;
            border: none; border-radius: 12px; background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3); z-index: 1000;
        }
        dialog::backdrop { background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(2px); }
        .btn-action { background: none; border: none; cursor: pointer; font-size: 1.1rem; transition: 0.2s; color: #555; }
        .btn-action:hover { transform: scale(1.2); color: #000; }
        .text-green { color: #2ecc71; font-weight: bold; }
        .text-red { color: #e74c3c; font-weight: bold; }
        #displayDate { text-transform: capitalize; font-weight: bold; min-width: 150px; text-align: center; display: inline-block; }
        
        /* Ajustement icônes */
        .icon-box { font-size: 1.2em; margin-right: 5px; }
    </style>
    <link rel="stylesheet" href="/view/design/budgetstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>
    <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); // on supprime le feedback après affichage ?>
    <?php endif; ?>

    <?php 
      if(file_exists(__DIR__ . '/menu.view.php')){
        $pageTitle = "GIR & te voir"; 
        include_once(__DIR__ . '/menu.view.php'); 
      }  
      
      $nomsAffiches = [
          'COURSES' => 'Courses', 'LOYER' => 'Loyer', 'MEDICAMENTS' => 'Santé', 
          'MATERIEL_MEDICAL' => 'Matériel Médical', 'DIVERS' => 'Divers / Transport / Loisirs', 'AIDE' => 'Aides'
      ];
      
      // Mapping des catégories vers des icônes FontAwesome
      $iconsCat = [
          'COURSES' => 'fa-cart-shopping',
          'LOYER' => 'fa-house',
          'MEDICAMENTS' => 'fa-heart-pulse',
          'MATERIEL_MEDICAL' => 'fa-crutch',
          'DIVERS' => 'fa-layer-group',
          'AIDE' => 'fa-hand-holding-heart'
      ];
      
      $moisFr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
      $ts = strtotime($currentDate);
      $jour = date('d', $ts);
      $moisNum = (int)date('m', $ts);
      $annee = date('Y', $ts);
      
      if ($currentMode == 'day') $dateTexte = "$jour " . $moisFr[$moisNum] . " $annee";
      elseif ($currentMode == 'month') $dateTexte = $moisFr[$moisNum] . " $annee";
      else $dateTexte = $annee;
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> <span class="separator"><i class="fa-solid fa-chevron-right" style="font-size: 0.8em;"></i></span> <span class="current">Budget</span>
        </nav>

        <div class="dashboard-grid">
            
            <div class="col-left">
                
                <section class="period-selector">
                    <div class="filter-tabs">
                        <button class="tab-btn <?= ($currentMode == 'year') ? 'active' : '' ?>" onclick="changeMode('year')">Année</button>
                        <button class="tab-btn <?= ($currentMode == 'month') ? 'active' : '' ?>" onclick="changeMode('month')">Mois</button>
                        <button class="tab-btn <?= ($currentMode == 'day') ? 'active' : '' ?>" onclick="changeMode('day')">Jour</button>
                    </div>
                    <div class="nav-bar">
                        <button class="arrow" onclick="changeDate(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                        <div style="position: relative; display: inline-block; text-align: center;">
                            <span id="displayDate" style="cursor: pointer; border-bottom: 1px dashed #333;" title="Cliquez pour changer la date">
                                <?= $dateTexte ?> <i class="fa-regular fa-calendar-days"></i>
                            </span>
                            <input type="date" value="<?= $currentDate ?>" onchange="goToDate(this.value)"
                                style="position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                        </div>
                        <button class="arrow" onclick="changeDate(1)"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </section>

                <section class="balance-display">
                    <div class="circle-container">
                        <div class="balance-circle">
                            <span class="amount"><?php echo number_format($soldeGlobal, 2, ',', ' '); ?>€</span>
                            <span class="label">restant</span>
                        </div>
                    </div>
                </section>

                <div class="budget-actions">
                    <button class="btn-budget" id="btnIncome" onclick="document.getElementById('modalRevenu').showModal()">
                        <span class="icon-circle"><i class="fa-solid fa-plus"></i></span> Revenu
                    </button>
                    <button class="btn-budget" id="btnExpense" onclick="document.getElementById('modalDepense').showModal()">
                        <span class="icon-circle"><i class="fa-solid fa-minus"></i></span> Dépense
                    </button>
                </div>

                <section class="history-container">
                    <div class="history-header"><span>Historique</span> <span class="chevron"><i class="fa-solid fa-chevron-down"></i></span></div>
                    <div class="history-body" style="max-height: 300px; overflow-y: auto;">
                        <?php if (isset($budget) && count($budget->getDepenses()) > 0) : ?>
                            <ul style="list-style: none; padding: 0;">
                                <?php foreach ($budget->getDepenses() as $ligne) : ?>
                                    <?php 
                                        $isRevenu = $ligne->getMontant() < 0;
                                        $classColor = $isRevenu ? 'text-green' : 'text-red';
                                        $signe = $isRevenu ? '+' : '-';
                                        $montantAbs = abs($ligne->getMontant());
                                        $catBD = $ligne->getCategorie();
                                        $nomAff = isset($nomsAffiches[$catBD]) ? $nomsAffiches[$catBD] : $catBD;
                                        $titre = $ligne->getTitre();
                                        // Gestion icône
                                        $iconClass = isset($iconsCat[$catBD]) ? $iconsCat[$catBD] : 'fa-circle-question';
                                        if($isRevenu) $iconClass = 'fa-money-bill-wave';
                                    ?>
                                    <li style="display: flex; justify-content: space-between; align-items: center; padding: 12px 10px; border-bottom: 1px solid #f0f0f0;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 30px; text-align: center; color: #666;">
                                                <i class="fa-solid <?= $iconClass ?>"></i>
                                            </div>
                                            <div style="display: flex; flex-direction: column;">
                                                <span style="font-weight: bold; color: #333;"><?= htmlspecialchars($isRevenu ? "Revenu" : $nomAff) ?></span>
                                                <span style="font-size: 0.9em; color: #666;"><?= htmlspecialchars($titre) ?></span>
                                            </div>
                                        </div>
                                        <div style="display:flex; align-items:center; gap: 10px;">
                                            <span class="<?= $classColor ?>"><?= $signe ?> <?= number_format($montantAbs, 2, ',', ' ') ?> €</span>
                                            
                                            <button class="btn-action" title="Modifier" onclick="openEditModal('<?= $ligne->getId() ?>', '<?= htmlspecialchars($titre, ENT_QUOTES) ?>', '<?= $montantAbs ?>', '<?= $catBD ?>', '<?= $isRevenu ? 1 : 0 ?>', '<?= $ligne->getDate() ?>')">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            
                                            <form method="POST" action="budget.ctrl.php" onsubmit="return confirm('Supprimer ?');" style="margin:0;">
                                                <input type="hidden" name="action" value="supprimer_depense">
                                                <input type="hidden" name="id_depense" value="<?= $ligne->getId() ?>">
                                                <button type="submit" class="btn-action" title="Supprimer" style="color:red;">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="empty-text" style="text-align: center; padding: 20px; color: #888;">Aucune opération ce jour</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div> 
            <div class="col-right">
                <section class="category-section">
                    <div class="category-card">
                        <div class="item"><span class="icon-box yellow"><i class="fa-solid fa-house"></i></span> <span class="item-name">Loyer</span> <span class="price"><?php echo number_format($stats['LOYER'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item"><span class="icon-box blue"><i class="fa-solid fa-cart-shopping"></i></span> <span class="item-name">Courses</span> <span class="price"><?php echo number_format($stats['COURSES'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item"><span class="icon-box green"><i class="fa-solid fa-heart-pulse"></i></span> <span class="item-name">Santé</span> <span class="price"><?php echo number_format($stats['MEDICAMENTS'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item"><span class="icon-box orange"><i class="fa-solid fa-car"></i></span> <span class="item-name">Transport</span> <span class="price"><?php echo number_format($stats['DIVERS'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item"><span class="icon-box grey"><i class="fa-solid fa-masks-theater"></i></span> <span class="item-name">Loisirs</span> <span class="price"><?php echo number_format($stats['DIVERS'] ?? 0, 2, ',', ' '); ?>€</span></div>
                    </div>
                </section>

                <section class="projects-section">
                    <div class="projects-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                        <h3 style="margin:0; color:#2c3e50;">Mes Projets <i class="fa-solid fa-bullseye"></i></h3>
                        <button class="btn-add-mini" onclick="document.getElementById('modalProjet').showModal()"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="projects-grid">
                        <?php if (isset($mesProjets) && count($mesProjets) > 0): ?>
                            <?php foreach ($mesProjets as $projet): ?>
                                <?php 
                                    $cible = $projet->getMontantCible();
                                    $actuel = max(0, $soldeGlobal); 
                                    $pourcentage = ($cible > 0) ? min(100, round(($actuel / $cible) * 100)) : 0;
                                    $hue = $pourcentage * 1.2; 
                                    $color = "hsl($hue, 70%, 45%)";
                                ?>
                                <div class="project-card">
                                    <div class="project-info">
                                        <span class="project-name"><?= htmlspecialchars($projet->getNom()) ?></span>
                                        <div style="display:flex; gap:5px;">
                                            <button class="btn-trash-mini" title="Modifier" onclick="openEditProjetModal('<?= $projet->getId() ?>', '<?= htmlspecialchars($projet->getNom(), ENT_QUOTES) ?>', '<?= $projet->getMontantCible() ?>')">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <form method="POST" action="budget.ctrl.php" onsubmit="return confirm('Supprimer ce projet ?');" style="margin:0;">
                                                <input type="hidden" name="action" value="supprimer_projet">
                                                <input type="hidden" name="id_projet" value="<?= $projet->getId() ?>">
                                                <button type="submit" class="btn-trash-mini" title="Supprimer">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="progress-container">
                                        <div class="progress-bar" style="width: <?= $pourcentage ?>%; background-color: <?= $color ?>;"></div>
                                    </div>
                                    <div class="project-stats">
                                        <span style="font-weight:bold; color:<?= $color ?>"><?= number_format($actuel, 2, ',', ' ') ?>€</span>
                                        <span style="color:#7f8c8d; font-size:0.8em;">sur <?= number_format($cible, 0, ',', ' ') ?>€</span>
                                        <span style="font-weight:bold; color: <?= $color ?>"><?= $pourcentage ?>%</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color:#95a5a6; font-style:italic; text-align:center;">Aucun projet en cours.</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div> 
        
        <dialog id="modalDepense">
            <form method="POST" action="budget.ctrl.php" style="display: flex; flex-direction: column; gap: 15px;">
                <h3 style="text-align: center; color: #e74c3c; margin:0;">Nouvelle Dépense</h3>
                <input type="hidden" name="action" value="ajouter_depense">
                <input type="text" name="titre" required placeholder="Titre" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <div style="display:flex; flex-direction:column;">
                    <label style="font-size:0.9em; font-weight:bold;">Date</label>
                    <input type="date" name="date" required value="<?= date('Y-m-d') ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <input type="number" step="0.01" name="montant" required placeholder="Montant (€)" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <select name="categorie" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    <option value="COURSES">Courses</option>
                    <option value="LOYER">Loyer</option>
                    <option value="MEDICAMENTS">Santé</option>
                    <option value="DIVERS">Transport</option>
                    <option value="DIVERS">Loisirs</option>
                </select>
                <div style="display:flex; justify-content:space-between;">
                    <button type="button" onclick="document.getElementById('modalDepense').close()">Annuler</button>
                    <button type="submit" style="background:#e74c3c; color:white; border:none; padding:10px 20px; border-radius:6px;">Valider</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalRevenu">
            <form method="POST" action="budget.ctrl.php" style="display: flex; flex-direction: column; gap: 15px;">
                <h3 style="text-align: center; color: #2ecc71; margin:0;">Nouveau Revenu</h3>
                <input type="hidden" name="action" value="ajouter_revenu">
                <input type="text" name="titre" required placeholder="Source" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <div style="display:flex; flex-direction:column;">
                    <label style="font-size:0.9em; font-weight:bold;">Date</label>
                    <input type="date" name="date" required value="<?= date('Y-m-d') ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <input type="number" step="0.01" name="montant" required placeholder="Montant (€)" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <select name="categorie" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    <option value="DIVERS">Salaire</option>
                    <option value="DIVERS">Divers</option>
                    <option value="AIDE">Aide</option>
                    <option value="MEDICAMENTS">Remboursement</option>
                </select>
                <div style="display:flex; justify-content:space-between;">
                    <button type="button" onclick="document.getElementById('modalRevenu').close()">Annuler</button>
                    <button type="submit" style="background:#2ecc71; color:white; border:none; padding:10px 20px; border-radius:6px;">Ajouter</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalModif">
            <form method="POST" action="budget.ctrl.php" style="display: flex; flex-direction: column; gap: 15px;">
                <h3 style="text-align: center; color: #3498db; margin:0;">Modifier</h3>
                <input type="hidden" name="action" value="modifier_depense">
                <input type="hidden" id="modif_id" name="id_depense">
                <input type="hidden" id="modif_is_revenu" name="is_revenu">
                
                <input type="text" id="modif_titre" name="titre" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                
                <div style="display:flex; flex-direction:column;">
                    <label style="font-size:0.9em; font-weight:bold;">Date</label>
                    <input type="date" id="modif_date" name="date" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <input type="number" id="modif_montant" step="0.01" name="montant" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                
                <select id="modif_categorie" name="categorie" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    </select>
                
                <div style="display:flex; justify-content:space-between;">
                    <button type="button" onclick="document.getElementById('modalModif').close()">Annuler</button>
                    <button type="submit" style="background:#3498db; color:white; border:none; padding:10px 20px; border-radius:6px;">Enregistrer</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalProjet">
            <form method="POST" action="budget.ctrl.php" style="display: flex; flex-direction: column; gap: 15px;">
                <h3 style="text-align: center; color: #8e44ad; margin:0;">Nouveau Projet</h3>
                <input type="hidden" name="action" value="ajouter_projet">
                <input type="hidden" name="date" value="<?= $currentDate ?>">
                <input type="text" name="nom_projet" required placeholder="Nom (ex: Fauteuil roulant)" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <label style="font-size:0.9em; font-weight:bold;">Coût total (€)</label>
                <input type="number" step="1" name="montant_cible" required placeholder="Ex: 300" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <div style="display:flex; justify-content:space-between;">
                    <button type="button" onclick="document.getElementById('modalProjet').close()">Annuler</button>
                    <button type="submit" style="background:#8e44ad; color:white; border:none; padding:10px 20px; border-radius:6px;">Créer</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalModifProjet">
            <form method="POST" action="budget.ctrl.php" style="display: flex; flex-direction: column; gap: 15px;">
                <h3 style="text-align: center; color: #3498db; margin:0;">Modifier le Projet</h3>
                <input type="hidden" name="action" value="modifier_projet">
                <input type="hidden" id="modif_projet_id" name="id_projet">
                <input type="hidden" name="date" value="<?= $currentDate ?>">
                <label style="font-size:0.9em; font-weight:bold;">Nom du projet</label>
                <input type="text" id="modif_projet_nom" name="nom_projet" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <label style="font-size:0.9em; font-weight:bold;">Nouvel Objectif (€)</label>
                <input type="number" step="1" id="modif_projet_cible" name="montant_cible" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <div style="display:flex; justify-content:space-between;">
                    <button type="button" onclick="document.getElementById('modalModifProjet').close()">Annuler</button>
                    <button type="submit" style="background:#3498db; color:white; border:none; padding:10px 20px; border-radius:6px;">Enregistrer</button>
                </div>
            </form>
        </dialog>

    </main>

    <script>
        let currentMode = "<?= $currentMode ?>";
        let currentDateStr = "<?= $currentDate ?>";

        function changeMode(newMode) {
            window.location.href = `budget.ctrl.php?mode=${newMode}&date=${currentDateStr}`;
        }
        function changeDate(direction) {
            let date = new Date(currentDateStr);
            if (currentMode === 'day') date.setDate(date.getDate() + direction);
            else if (currentMode === 'month') date.setMonth(date.getMonth() + direction);
            else if (currentMode === 'year') date.setFullYear(date.getFullYear() + direction);

            let m = String(date.getMonth()+1).padStart(2,'0');
            let d = String(date.getDate()).padStart(2,'0');
            window.location.href = `budget.ctrl.php?mode=${currentMode}&date=${date.getFullYear()}-${m}-${d}`;
        }
        function goToDate(selectedDate) {
            if (!selectedDate) return;
            window.location.href = `budget.ctrl.php?mode=day&date=${selectedDate}`;
        }
        
        // --- MISE À JOUR IMPORTANTE ---
        function openEditModal(id, titre, montant, categorie, isRevenu, date) {
            document.getElementById('modif_id').value = id;
            document.getElementById('modif_titre').value = titre;
            document.getElementById('modif_montant').value = montant;
            document.getElementById('modif_is_revenu').value = isRevenu;
            document.getElementById('modif_date').value = date;

            const select = document.getElementById('modif_categorie');
            
            // On vide les options actuelles pour insérer les bonnes
            select.innerHTML = "";

            if (isRevenu == '1') {
                // Options pour REVENU (Mise à jour : Sans émojis, nouvelles catégories)
                select.innerHTML = `
                    <option value="DIVERS">Salaire</option>
                    <option value="DIVERS">Divers</option>
                    <option value="AIDE">Aide</option>
                    <option value="MEDICAMENTS">Remboursement</option>
                `;
            } else {
                // Options pour DÉPENSE (Mise à jour : Sans émojis)
                select.innerHTML = `
                    <option value="COURSES">Courses</option>
                    <option value="LOYER">Loyer</option>
                    <option value="MEDICAMENTS">Santé</option>
                    <option value="DIVERS">Transport</option>
                    <option value="DIVERS">Loisirs</option>
                `;
            }

            // On tente de remettre la catégorie actuelle
            select.value = categorie;

            const h3 = document.querySelector('#modalModif h3');
            if(isRevenu=='1') { 
                h3.textContent="Modifier Revenu"; 
                h3.style.color="#2ecc71"; 
            } else { 
                h3.textContent="Modifier Dépense"; 
                h3.style.color="#e74c3c"; 
            }
            document.getElementById('modalModif').showModal();
        }
        
        function openEditProjetModal(id, nom, cible) {
            document.getElementById('modif_projet_id').value = id;
            document.getElementById('modif_projet_nom').value = nom;
            document.getElementById('modif_projet_cible').value = cible;
            document.getElementById('modalModifProjet').showModal();
        }
    </script>

    <script src="../js/feedback.js"></script>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
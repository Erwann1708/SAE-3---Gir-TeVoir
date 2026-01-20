<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget - GIR & te voir</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/view/design/budgetstyle.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
    
    <style>
        /* --- STYLES DES MODALES --- */
        dialog {
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            margin: 0; width: 90%; max-width: 400px; padding: 30px;
            border: none; border-radius: 20px; background: #ffffff;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3); z-index: 10000;
            opacity: 0; pointer-events: none; 
        }

        dialog[open] {
            opacity: 1; pointer-events: auto;
            animation: zoomIn 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes zoomIn {
            0% { opacity: 0; transform: translate(-50%, -50%) scale(0.9); }
            100% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
        }

        dialog::backdrop { background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(3px); }
        dialog form { display: flex; flex-direction: column; gap: 18px; }
        
        dialog h3 { margin: 0 0 10px 0; font-size: 1.5rem; text-align: center; font-family: sans-serif; }

        dialog input, dialog select {
            width: 100%; padding: 12px 15px; border: 2px solid #eee; border-radius: 12px;
            font-size: 1rem; background: #f9f9f9; box-sizing: border-box; transition: 0.3s;
        }
        dialog input:focus, dialog select:focus { outline: none; border-color: #6c5ce7; background: #fff; }
        dialog label { font-weight: 600; color: #555; font-size: 0.9em; margin-bottom: -10px; margin-left: 5px;}

        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; }
        
        .btn-cancel { background: #f1f2f6; color: #57606f; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; }
        .btn-confirm { background: #6c5ce7; color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3); }

        .btn-action { background: none; border: none; cursor: pointer; font-size: 1.1rem; color: #999; transition: 0.2s; }
        .btn-action:hover { transform: scale(1.2); color: #333; }
        .text-green { color: #2ecc71; font-weight: bold; }
        .text-red { color: #e74c3c; font-weight: bold; }
        
        #displayDate { text-transform: capitalize; font-weight: bold; min-width: 150px; text-align: center; display: inline-block; cursor: pointer; }
        .budget-actions { display: flex; justify-content: center; gap: 15px; margin: 20px 0; }
        select option { padding: 10px; }

        .category-card .item { cursor: pointer; transition: 0.3s; border-left: 4px solid transparent; }
        .category-card .item:hover { transform: translateX(-5px); background: #f8f9fa; }
        .category-card .item.active-filter { background: #e0e7ff; border-left-color: #6c5ce7; padding-left: 10px; }
        
        .transaction-row { transition: all 0.4s ease; overflow: hidden; max-height: 100px; opacity: 1; }
        .transaction-row.hidden { max-height: 0; opacity: 0; margin: 0; border: 0; }
        
        #resetFilterBtn { display: none; margin: 0 auto 15px auto; padding: 6px 14px; background: #6c5ce7; color: white; border: none; border-radius: 20px; cursor: pointer; }
        
        /* STYLE DU SLIDER */
        input[type=range] {
            -webkit-appearance: none; width: 100%; height: 10px; border-radius: 5px; background: #d3d3d3; outline: none; margin-top: 10px;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none; appearance: none; width: 25px; height: 25px; border-radius: 50%; background: #6c5ce7; cursor: pointer; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* --- CSS ICÔNES PROJET --- */
        .project-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
            align-items: center;
            width: 100%;
        }

        .btn-mini {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: white;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-mini:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 6px 15px rgba(0,0,0,0.15); }
        .btn-mini:active { transform: scale(0.95); }

        /* Couleurs */
        .btn-mini.piggy { background: linear-gradient(135deg, #f1c40f, #f39c12); } /* Jaune */
        .btn-mini.edit { background: linear-gradient(135deg, #3498db, #2980b9); } /* Bleu */
        .btn-mini.check { background: linear-gradient(135deg, #2ecc71, #27ae60); } /* Vert */
        .btn-mini.trash { background: linear-gradient(135deg, #e74c3c, #c0392b); } /* Rouge */

        /* Pousser à droite */
        .push-right { margin-left: auto; }
    </style>
</head>
<body>
    <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); ?>
    <?php endif; ?>

    <?php 
      if(file_exists(__DIR__ . '/menu.view.php')){
        $pageTitle = "GIR & te voir"; 
        include_once(__DIR__ . '/menu.view.php'); 
      }  
      
      $nomsAffiches = [ 'COURSES' => 'Courses', 'LOYER' => 'Loyer', 'MEDICAMENTS' => 'Santé', 'MATERIEL_MEDICAL' => 'Matériel Médical', 'DIVERS' => 'Divers', 'AIDE' => 'Aides' ];
      
      $moisFr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
      $ts = strtotime($currentDate);
      $dateTexte = ($currentMode == 'day') ? date('d', $ts)." ".$moisFr[(int)date('m', $ts)]." ".date('Y', $ts) : 
                   (($currentMode == 'month') ? $moisFr[(int)date('m', $ts)]." ".date('Y', $ts) : date('Y', $ts));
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
                            <span id="displayDate"><?= $dateTexte ?> <i class="fa-regular fa-calendar-days"></i></span>
                            <input type="date" value="<?= $currentDate ?>" onchange="goToDate(this.value)" style="position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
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
                    <button type="button" class="btn-budget" id="btnIncome" onclick="document.getElementById('modalRevenu').showModal()">
                        <span class="icon-circle"><i class="fa-solid fa-plus"></i></span> Revenu
                    </button>
                    <button type="button" class="btn-budget" id="btnExpense" onclick="document.getElementById('modalDepense').showModal()">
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
                                        $titre = $ligne->getTitre();
                                        $titreAffiche = $titre;
                                        $iconClass = 'fa-circle-question'; 

                                        if ($isRevenu) {
                                            if ($catBD === 'DIVERS' && strpos($titre, '[SALAIRE]') === 0) { 
                                                $iconClass = 'fa-sack-dollar'; 
                                                $nomAff = "Salaire"; 
                                                $titreAffiche = substr($titre, 10);
                                            } 
                                            elseif ($catBD === 'AIDE') { $iconClass = 'fa-hand-holding-heart'; $nomAff = "Aide"; }
                                            elseif ($catBD === 'MEDICAMENTS') { $iconClass = 'fa-file-medical'; $nomAff = "Remboursement"; }
                                            else { 
                                                $iconClass = 'fa-money-bill-wave'; 
                                                $nomAff = ($catBD === 'DIVERS') ? "Revenu Divers" : (isset($nomsAffiches[$catBD]) ? $nomsAffiches[$catBD] : "Revenu"); 
                                            }
                                        } else {
                                            $iconClass = match($catBD) {
                                                'COURSES' => 'fa-cart-shopping', 'LOYER' => 'fa-house', 'MEDICAMENTS' => 'fa-heart-pulse',
                                                'MATERIEL_MEDICAL' => 'fa-crutch', 'DIVERS' => 'fa-layer-group', 'AIDE' => 'fa-hand-holding-heart', default => 'fa-bag-shopping'
                                            };
                                            $nomAff = isset($nomsAffiches[$catBD]) ? $nomsAffiches[$catBD] : $catBD;
                                        }
                                    ?>
                                    <li class="transaction-row" data-category="<?= $catBD ?>" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 10px; border-bottom: 1px solid #f0f0f0;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 35px; height:35px; border-radius:50%; background: #f8f9fa; display:flex; align-items:center; justify-content:center; color: #555;">
                                                <i class="fa-solid <?= $iconClass ?>"></i>
                                            </div>
                                            <div style="display: flex; flex-direction: column;">
                                                <span style="font-weight: bold; color: #333;"><?= htmlspecialchars($nomAff) ?></span>
                                                <span style="font-size: 0.9em; color: #666;"><?= htmlspecialchars($titreAffiche) ?></span>
                                            </div>
                                        </div>
                                        <div style="display:flex; align-items:center; gap: 10px;">
                                            <span class="<?= $classColor ?>"><?= $signe ?> <?= number_format($montantAbs, 2, ',', ' ') ?> €</span>
                                            <button class="btn-action" onclick="openEditModal('<?= $ligne->getId() ?>', '<?= htmlspecialchars($titre, ENT_QUOTES) ?>', '<?= $montantAbs ?>', '<?= $catBD ?>', '<?= $isRevenu ? 1 : 0 ?>', '<?= $ligne->getDate() ?>')"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <form method="POST" action="budget.ctrl.php" onsubmit="return confirm('Supprimer ?');" style="margin:0;">
                                                <input type="hidden" name="action" value="supprimer_depense">
                                                <input type="hidden" name="id_depense" value="<?= $ligne->getId() ?>">
                                                <button type="submit" class="btn-action" style="color:#e74c3c;"><i class="fa-solid fa-trash-can"></i></button>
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
                        <div style="text-align:center;">
                            <button id="resetFilterBtn" onclick="filterTransactions('ALL')"><i class="fa-solid fa-layer-group"></i> Tout voir</button>
                        </div>
                        <div class="item" onclick="filterTransactions('LOYER')"><span class="icon-box yellow"><i class="fa-solid fa-house"></i></span> <span class="item-name">Loyer</span> <span class="price"><?php echo number_format($stats['LOYER'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item" onclick="filterTransactions('COURSES')"><span class="icon-box blue"><i class="fa-solid fa-cart-shopping"></i></span> <span class="item-name">Courses</span> <span class="price"><?php echo number_format($stats['COURSES'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item" onclick="filterTransactions('MEDICAMENTS')"><span class="icon-box green"><i class="fa-solid fa-heart-pulse"></i></span> <span class="item-name">Santé</span> <span class="price"><?php echo number_format($stats['MEDICAMENTS'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item" onclick="filterTransactions('MATERIEL_MEDICAL')"><span class="icon-box green"><i class="fa-solid fa-crutch"></i></span> <span class="item-name">Matériel</span> <span class="price"><?php echo number_format($stats['MATERIEL_MEDICAL'] ?? 0, 2, ',', ' '); ?>€</span></div>
                        <div class="item" onclick="filterTransactions('DIVERS')"><span class="icon-box orange"><i class="fa-solid fa-car"></i></span> <span class="item-name">Transport / Divers</span> <span class="price"><?php echo number_format($stats['DIVERS'] ?? 0, 2, ',', ' '); ?>€</span></div>
                    </div>
                </section>

                <section class="projects-section">
                    <div class="projects-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                        <h3 style="margin:0; color:#2c3e50;">Mes investissements <i class="fa-solid fa-bullseye"></i></h3>
                        <button class="btn-add-mini" onclick="document.getElementById('modalProjet').showModal()"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="projects-grid">
                        <?php if (isset($mesProjets) && count($mesProjets) > 0): ?>
                            <?php foreach ($mesProjets as $projet): ?>
                                <?php 
                                    $cible = $projet->getMontantCible();
                                    $actuel = $projet->getMontantActuel(); 
                                    $pourcentage = ($cible > 0) ? min(100, round(($actuel / $cible) * 100)) : 0;
                                    $hue = $pourcentage * 1.2; $color = "hsl($hue, 70%, 45%)";
                                    $resteAFinancer = max(0, $cible - $actuel);
                                ?>
                                <div class="project-card">
                                    <div class="project-info">
                                        <span class="project-name"><?= htmlspecialchars($projet->getNom()) ?></span>
                                        <div class="project-actions">
                                            <button class="btn-mini piggy" onclick="openContribModal(<?= $projet->getId() ?>, '<?= htmlspecialchars($projet->getNom(), ENT_QUOTES) ?>', <?= $resteAFinancer ?>, <?= max(0, $soldeGlobal) ?>)" title="Ajouter de l'argent">
                                                <i class="fa-solid fa-piggy-bank"></i>
                                            </button>

                                            <button class="btn-mini edit" onclick="openModifProjet(<?= $projet->getId() ?>, '<?= htmlspecialchars($projet->getNom(), ENT_QUOTES) ?>', <?= $cible ?>)" title="Modifier le projet">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <form method="POST" action="budget.ctrl.php" onsubmit="return confirm('Projet terminé et payé ? (L\'argent restera dépensé)');" style="margin:0;">
                                                <input type="hidden" name="action" value="projet_abouti">
                                                <input type="hidden" name="id_projet" value="<?= $projet->getId() ?>">
                                                <button type="submit" class="btn-mini check" title="Projet abouti (Terminé)">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="budget.ctrl.php" onsubmit="return confirm('Annuler le projet ? L\'argent cagnoté sera remboursé dans le budget.');" style="margin:0;" class="push-right">
                                                <input type="hidden" name="action" value="supprimer_projet">
                                                <input type="hidden" name="id_projet" value="<?= $projet->getId() ?>">
                                                <button type="submit" class="btn-mini trash" title="Annuler et rembourser">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="progress-container"><div class="progress-bar" style="width: <?= $pourcentage ?>%; background-color: <?= $color ?>;"></div></div>
                                    <div class="project-stats">
                                        <span style="font-weight:bold; color:<?= $color ?>"><?= number_format($actuel, 2, ',', ' ') ?>€</span>
                                        <span style="color:#7f8c8d; font-size:0.8em;">sur <?= number_format($cible, 0, ',', ' ') ?>€</span>
                                        <span style="font-weight:bold; color: <?= $color ?>"><?= $pourcentage ?>%</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color:#95a5a6; font-style:italic; text-align:center;">Aucun investissement en cours.</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div> 
        
        <dialog id="modalDepense">
            <form method="POST" action="budget.ctrl.php">
                <h3 style="color:#e74c3c">Nouvelle Dépense</h3>
                <input type="hidden" name="action" value="ajouter_depense">
                <label>Titre</label> <input type="text" name="titre" required placeholder="Ex: Courses Leclerc">
                <label>Date</label> <input type="date" name="date" required value="<?= date('Y-m-d') ?>">
                <label>Montant (€)</label> <input type="number" step="0.01" name="montant" required placeholder="0.00">
                <label>Catégorie</label>
                <select name="categorie">
                    <option value="COURSES">Courses</option> <option value="LOYER">Loyer</option> <option value="MEDICAMENTS">Santé</option>
                    <option value="MATERIEL_MEDICAL">Matériel Médical</option> <option value="DIVERS">Transport</option> <option value="DIVERS">Loisirs / Divers</option>
                </select>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalDepense').close()">Annuler</button>
                    <button type="submit" class="btn-confirm" >Ajouter</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalRevenu">
            <form method="POST" action="budget.ctrl.php">
                <h3 style="color:#2ecc71">Nouveau Revenu</h3>
                <input type="hidden" name="action" value="ajouter_revenu">
                <label>Titre</label> <input type="text" id="titreRevenu" name="titre" required placeholder="Ex: Salaire Janvier">
                <label>Date</label> <input type="date" name="date" required value="<?= date('Y-m-d') ?>">
                <label>Montant (€)</label> <input type="number" step="0.01" name="montant" required placeholder="0.00">
                <label>Catégorie</label>
                <select id="catRevenu" name="categorie" onchange="autoFillTitle(this.value)">
                    <option value="SALAIRE">Salaire</option> <option value="DIVERS">Divers</option> <option value="AIDE">Aide</option> <option value="MEDICAMENTS">Remboursement</option>
                </select>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalRevenu').close()">Annuler</button>
                    <button type="submit" class="btn-confirm">Ajouter</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalContrib">
            <form method="POST" action="budget.ctrl.php">
                <h3 style="color:#2ecc71">Ajouter au projet</h3>
                <p id="contribInfo" style="text-align:center; color:#666; font-size:0.9em; margin:0;"></p>
                <input type="hidden" name="action" value="ajouter_contribution_projet">
                <input type="hidden" id="contrib_id" name="id_projet">
                <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
                <label>Montant à ajouter (€)</label>
                <input type="range" id="rangeContrib" min="0" step="1" value="0" oninput="syncInputs(this.value)">
                <input type="number" id="numContrib" name="montant_contribution" min="0" step="0.01" value="0" oninput="syncInputs(this.value)">
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalContrib').close()">Annuler</button>
                    <button type="submit" class="btn-confirm" style="background:#2ecc71">Confirmer</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalModifProjet">
            <form method="POST" action="budget.ctrl.php">
                <h3 style="color:#3498db">Modifier le Projet</h3>
                <input type="hidden" name="action" value="modifier_projet">
                <input type="hidden" id="modif_projet_id" name="id_projet">
                <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
                <label>Nom du projet</label> <input type="text" id="modif_projet_nom" name="nom_projet" required>
                <label>Objectif (€)</label> <input type="number" id="modif_projet_cible" name="montant_cible" step="1" required>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalModifProjet').close()">Annuler</button>
                    <button type="submit" class="btn-confirm" style="background:#3498db">Enregistrer</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalModif">
            <form method="POST" action="budget.ctrl.php">
                <h3 id="modalModifTitle">Modifier</h3>
                <input type="hidden" name="action" value="modifier_depense">
                <input type="hidden" id="modif_id" name="id_depense">
                <input type="hidden" id="modif_is_revenu" name="is_revenu">
                <label>Titre</label> <input type="text" id="modif_titre" name="titre" required>
                <label>Date</label> <input type="date" id="modif_date" name="date" required>
                <label>Montant (€)</label> <input type="number" id="modif_montant" step="0.01" name="montant" required>
                <label>Catégorie</label> <select id="modif_categorie" name="categorie"></select>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalModif').close()">Annuler</button>
                    <button type="submit" id="btnModifConfirm" class="btn-confirm">Enregistrer</button>
                </div>
            </form>
        </dialog>

        <dialog id="modalProjet">
            <form method="POST" action="budget.ctrl.php">
                <h3 style="color:#8e44ad">Nouveau Projet</h3>
                <input type="hidden" name="action" value="ajouter_projet">
                <input type="hidden" name="date" value="<?= $currentDate ?>">
                <label>Nom</label> <input type="text" name="nom_projet" required placeholder="Ex: Fauteuil roulant">
                <label>Coût total (€)</label> <input type="number" step="1" name="montant_cible" required placeholder="Ex: 300">
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('modalProjet').close()">Annuler</button>
                    <button type="submit" class="btn-confirm" style="background:#8e44ad">Créer</button>
                </div>
            </form>
        </dialog>

    </main>

    <script>
        let currentMode = "<?= $currentMode ?>"; let currentDateStr = "<?= $currentDate ?>";
        function changeMode(m) { window.location.href = `budget.ctrl.php?mode=${m}&date=${currentDateStr}`; }
        function changeDate(d) {
            let date = new Date(currentDateStr);
            if(currentMode==='day') date.setDate(date.getDate()+d);
            else if(currentMode==='month') date.setMonth(date.getMonth()+d);
            else date.setFullYear(date.getFullYear()+d);
            let m=String(date.getMonth()+1).padStart(2,'0'), dy=String(date.getDate()).padStart(2,'0');
            window.location.href = `budget.ctrl.php?mode=${currentMode}&date=${date.getFullYear()}-${m}-${dy}`;
        }
        function goToDate(d) { if(d) window.location.href = `budget.ctrl.php?mode=day&date=${d}`; }
        
        let currentFilter = 'ALL';
        function filterTransactions(cat) {
            if(currentFilter===cat) cat='ALL'; currentFilter=cat;
            document.querySelectorAll('.category-card .item').forEach(i => {
                i.classList.toggle('active-filter', cat!=='ALL' && i.getAttribute('onclick').includes(cat));
            });
            document.getElementById('resetFilterBtn').style.display = (cat==='ALL'?'none':'inline-block');
            document.querySelectorAll('.transaction-row').forEach((r, idx) => {
                let show = (cat==='ALL' || r.getAttribute('data-category')===cat);
                if(show) { r.classList.remove('hidden'); r.style.transitionDelay = (idx*0.05)+'s'; }
                else { r.classList.add('hidden'); r.style.transitionDelay = '0s'; }
            });
        }

        function autoFillTitle(val) {
            const t = document.getElementById('titreRevenu'), s = document.getElementById('catRevenu');
            if(s.options[s.selectedIndex].text.includes("Salaire") && t.value==="") t.value="Salaire";
        }

        function openEditModal(id, titre, montant, categorie, isRevenu, date) {
            document.getElementById('modif_id').value = id;
            document.getElementById('modif_montant').value = montant;
            document.getElementById('modif_is_revenu').value = isRevenu;
            document.getElementById('modif_date').value = date;
            const s = document.getElementById('modif_categorie'); s.innerHTML="";
            
            if(isRevenu=='1') {
                s.innerHTML = `<option value="SALAIRE">Salaire</option><option value="DIVERS">Divers</option><option value="AIDE">Aide</option><option value="MEDICAMENTS">Remboursement</option>`;
                if(titre.startsWith('[SALAIRE]')) {
                    s.value = "SALAIRE";
                    document.getElementById('modif_titre').value = titre.substring(10);
                } else {
                    s.value = categorie;
                    document.getElementById('modif_titre').value = titre;
                }
                document.getElementById('modalModifTitle').textContent="Modifier Revenu";
                document.getElementById('modalModifTitle').style.color="#2ecc71";
                document.getElementById('btnModifConfirm').style.background="#2ecc71";
            } else {
                s.innerHTML = `<option value="COURSES">Courses</option><option value="LOYER">Loyer</option><option value="MEDICAMENTS">Santé</option><option value="MATERIEL_MEDICAL">Matériel Médical</option><option value="DIVERS">Transport</option><option value="DIVERS">Loisirs / Divers</option>`;
                s.value = categorie;
                document.getElementById('modif_titre').value = titre;
                document.getElementById('modalModifTitle').textContent="Modifier Dépense";
                document.getElementById('modalModifTitle').style.color="#e74c3c";
                document.getElementById('btnModifConfirm').style.background="#e74c3c";
            }
            document.getElementById('modalModif').showModal();
        }

        function openContribModal(id, nom, resteAFinancer, soldeDispo) {
            document.getElementById('contrib_id').value = id;
            document.getElementById('contribInfo').textContent = "Projet : " + nom;
            
            let maxVal = Math.min(resteAFinancer, soldeDispo);
            if(maxVal < 0) maxVal = 0;

            const slider = document.getElementById('rangeContrib');
            const num = document.getElementById('numContrib');

            slider.max = maxVal;
            num.max = maxVal;
            slider.value = 0;
            num.value = 0;

            document.getElementById('modalContrib').showModal();
        }

        function openModifProjet(id, nom, cible) {
            document.getElementById('modif_projet_id').value = id;
            document.getElementById('modif_projet_nom').value = nom;
            document.getElementById('modif_projet_cible').value = cible;
            document.getElementById('modalModifProjet').showModal();
        }

        function syncInputs(val) {
            document.getElementById('rangeContrib').value = val;
            document.getElementById('numContrib').value = val;
        }
    </script>
    <script src="../js/feedback.js"></script>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
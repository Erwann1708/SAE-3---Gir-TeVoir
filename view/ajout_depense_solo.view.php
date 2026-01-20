<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout de dépense - GIR & te voir</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/view/design/budgetstyle.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="/view/img/logo_app.png">
    
    <style>
        /* Style pour le bouton de suppression de compte */
        #btnSupprimerCompte:hover {
            background-color: #c0392b !important;
            text-decoration: none;
        }
        
        /* CORRECTION CRUCIALE : Le box-sizing global empêche le décalage des inputs */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
            overflow-x: hidden; /* Empêche le scroll horizontal sur mobile */
        }
        
        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px; /* Réduit pour les téléphones */
        }
        
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .welcome-message {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.1em;
            color: #7f8c8d;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 25px;
            width: 100%; /* S'adapte à l'écran */
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        /* RÉGLAGE DES INPUTS : Largeur exacte et alignement */
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            display: block;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fff;
        }
        
        .form-control:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        /* BOUTON ADAPTÉ AU MOBILE */
        .btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
        
        /* TABLEAU RESPONSIVE */
        .table-container {
            width: 100%;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            color: #2c3e50;
        }

        .text-right { text-align: right; }
        .text-danger { color: #e74c3c; font-weight: bold; }

        /* --- MEDIA QUERY POUR TÉLÉPHONES --- */
        @media (max-width: 600px) {
            .container { padding: 10px; }
            h1 { font-size: 1.4em; }
            
            /* On transforme le tableau en liste de cartes empilées */
            table thead { display: none; } /* Cache les titres du tableau */
            
            table, table tbody, table tr, table td {
                display: block;
                width: 100%;
            }

            table tr {
                margin-bottom: 15px;
                border: 1px solid #eee;
                border-radius: 8px;
                padding: 10px;
                background-color: #fff;
            }

            table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border-bottom: 1px solid #f9f9f9;
                min-height: 40px;
                display: flex;
                align-items: center;
                justify-content: flex-end;
            }

            table td:last-child { border-bottom: none; }

            /* On réinjecte les noms des colonnes via l'attribut data-label */
            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                font-weight: bold;
                text-align: left;
                color: #7f8c8d;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <?php 
    $isAjoutDepenseSolo = true; // Variable pour indiquer que nous sommes sur la page d'ajout de dépense solo
    if(file_exists(__DIR__ . '/menuSimple.view.php')){
        include_once(__DIR__ . '/menuSimple.view.php'); 
    }  
    ?>

    <div class="container">
        <h1>Ajouter une dépense</h1>
        <p class="welcome-message">Bonjour <?= htmlspecialchars($prenom) ?>, saisissez vos dépenses ici.</p>
        
        <?php if(isset($succes)): ?>
            <div style="background:#d4edda; color:#155724; padding:15px; border-radius:6px; margin-bottom:20px; border:1px solid #c3e6cb;">
                <?= htmlspecialchars($succes) ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($erreur)): ?>
            <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:6px; margin-bottom:20px; border:1px solid #f5c6cb;">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <form method="POST" action="ajout_depense_solo.ctrl.php">
                <div class="form-group">
                    <label for="montant">Montant (€)</label>
                    <input type="number" id="montant" name="montant" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label for="libelle">Libellé</label>
                    <input type="text" id="libelle" name="libelle" class="form-control" placeholder="Ex: Pharmacie, Courses..." required>
                </div>
                
                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie" class="form-control" required>
                        <?php foreach($categories as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value) ?>"><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-check-circle"></i> Enregistrer la dépense
                </button>
            </form>
        </div>
        
        <?php if (isset($isAjoutDepenseSolo) && $isAjoutDepenseSolo): ?>
        <!-- Bouton de déconnexion en haut -->
        <div style="text-align: right; margin-bottom: 20px;">
            <a href="/view/login.view.php" class="logout-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 15px; background-color: #6c5ce7; color: white; text-decoration: none; border-radius: 5px; font-size: 0.9em;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
        
        <!-- Modale de confirmation -->
        <div id="modalSuppression" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 10000; justify-content: center; align-items: center;">
            <div style="background: white; padding: 20px; border-radius: 10px; width: 90%; max-width: 500px;">
                <h3 style="margin-top: 0;">Confirmer la suppression</h3>
                <p>Êtes-vous sûr de vouloir supprimer définitivement votre compte ? Cette action est irréversible et toutes vos données seront perdues.</p>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button id="btnAnnuler" style="padding: 8px 16px; background: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer;">Annuler</button>
                    <form action="/controler/account.ctrl.php" method="POST" style="margin: 0;">
                        <input type="hidden" name="action" value="supprimer_compte">
                        <button type="submit" style="padding: 8px 16px; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fas fa-trash"></i> Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <script>
            // Attendre que le DOM soit complètement chargé
            document.addEventListener('DOMContentLoaded', function() {
                // Gestionnaire d'événement pour le bouton de suppression
                const btnSupprimer = document.getElementById('btnSupprimerCompte');
                const modal = document.getElementById('modalSuppression');
                const btnAnnuler = document.getElementById('btnAnnuler');
                
                if (btnSupprimer) {
                    btnSupprimer.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (modal) modal.style.display = 'flex';
                    });
                }
                
                if (btnAnnuler) {
                    btnAnnuler.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (modal) modal.style.display = 'none';
                    });
                }
                
                // Fermer la modale en cliquant en dehors
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            this.style.display = 'none';
                        }
                    });
                }
                
                // Ajout d'un gestionnaire de console.log pour le débogage
                console.log('Script de suppression de compte chargé');
                console.log('Éléments trouvés:', {
                    btnSupprimer: btnSupprimer ? 'Trouvé' : 'Non trouvé',
                    modal: modal ? 'Trouvée' : 'Non trouvée',
                    btnAnnuler: btnAnnuler ? 'Trouvé' : 'Non trouvé'
                });
            });
        </script>
    <?php endif; ?>
        
        <div class="card">
            <h2 style="font-size: 1.2em; margin-bottom: 15px;">Mes dernières saisies</h2>
            <?php if(empty($depenses)): ?>
                <p style="text-align:center; color:#999; font-style:italic;">Aucun historique disponible.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Libellé</th>
                                <th class="text-right">Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($depenses as $depense): ?>
                                <tr>
                                    <td data-label="Date"><?= htmlspecialchars($depense->getDate()) ?></td>
                                    <td data-label="Libellé"><?= htmlspecialchars($depense->getTitre()) ?></td>
                                    <td data-label="Montant" class="text-right text-danger">-<?= number_format($depense->getMontant(), 2, ',', ' ') ?> €</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <!-- Bouton de suppression de compte -->
            <div style="margin-top: 25px; text-align: right; padding: 15px 0 0 0; border-top: 1px solid #eee;">
                <a href="#" id="btnSupprimerCompte" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 5px; font-weight: 500; transition: background-color 0.2s; border: none; cursor: pointer;">
                    <i class="fas fa-user-times"></i> Supprimer mon compte
                </a>
            </div>
        </div>
    </div>
</body>
</html>
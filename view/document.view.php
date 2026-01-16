<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vos documents - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/docstyle.css">
    <style>
        /* Nettoyage visuel et correction du bug "Deprecated" */
        .doc-btns a { text-decoration: none !important; color: inherit; }
        
        /* Barre d'actions espacée */
        .doc-actions { 
            display: flex; justify-content: flex-start; gap: 20px; 
            margin: 20px 0 30px 0; padding: 15px; background: #ffffff; 
            border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            align-items: center;
        }

        /* Conteneur pour superposer les boutons des fichiers */
        .doc-btns.vertical {
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: flex-end;
        }

        /* Boutons des fichiers légèrement agrandis par rapport à avant */
        .btn-small {
            padding: 6px 12px;
            font-size: 13px;
            min-width: 105px; /* Un peu plus large pour le confort */
            height: auto;
            border-radius: 15px;
        }

        /* Icônes et alignement pour les boutons de dossiers */
        .btn-doc {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            border: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php $pageTitle = "Vos documents"; include_once(__DIR__ . '/menu.view.php'); ?>

    <main class="content-area">
        <div class="doc-actions">
            <form action="document.ctrl.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                <input type="text" name="nouveau_dossier" placeholder="Nom du dossier..." required style="padding: 8px; border-radius: 5px; border: 1px solid #ddd;">
                <button type="submit" class="btn-doc purple">📁 Créer dossier</button>
            </form>
            <div style="width: 1px; background: #ccc; height: 30px; margin: 0 10px;"></div>
            <form action="document.ctrl.php" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center;">
                <input type="file" name="fichier_upload" required>
                <button type="submit" class="btn-doc purple">📤 Upload fichier</button>
            </form>
        </div>

        <div id="doc-list-main">
            <?php foreach ($this->elements as $element): ?>
                <div class="doc-card" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: white; margin-bottom: 10px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                    <span class="doc-label" style="font-weight: bold; font-size: 1.1em;"><?= htmlspecialchars($element->getNom()) ?></span>
                    
                    <?php if ($element instanceof Repertoire): ?>
                        <div class="doc-btns">
                            <button class="btn-doc purple" onclick="ouvrirDossier('<?= addslashes($element->getNom()) ?>')">Ouvrir</button>
                            <button class="btn-doc purple" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'dossier')">📝 Renommer</button>
                            <a href="document.ctrl.php?supprimer_dossier=<?= $element->id ?>" onclick="return confirm('Supprimer ce dossier ?')">
                                <button type="button" class="btn-doc red">❌ Supprimer</button>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="doc-btns vertical">
                            <button class="btn-doc purple btn-small">👁️ Voir</button>
                            <button class="btn-doc purple btn-small" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'fichier')">Renommer</button>
                            <a href="document.ctrl.php?supprimer_fichier=<?= $element->id ?>" onclick="return confirm('Supprimer ce fichier ?')">
                                <button type="button" class="btn-doc red btn-small">Supprimer</button>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        function renommer(id, ancien, type) {
            let n = prompt("Nouveau nom :", ancien);
            if (n && n !== ancien) {
                window.location.href = "document.ctrl.php?renommer_id=" + id + "&nouveau_nom=" + encodeURIComponent(n) + "&type=" + type;
            }
        }
    </script>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
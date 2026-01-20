<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vos documents - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/docstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>
    <?php $pageTitle = "GIR & te voir"; include_once(__DIR__ . '/menu.view.php'); ?>
    
    <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); ?>
    <?php endif; ?>

    <main class="content-area">

        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a>

            <span class="separator">></span>
            <a href="document.ctrl.php">Documents</a>

            <?php foreach ($this->ariane as $index => $step): ?>
                <span class="separator">></span>

                <?php if ($index === array_key_last($this->ariane)): ?>
                    <span class="current"><?= htmlspecialchars($step['nom']) ?></span>
                <?php else: ?>
                    <a href="document.ctrl.php?dossier_id=<?= $step['dossier_id'] ?>">
                        <?= htmlspecialchars($step['nom']) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>


        <div class="doc-actions">
            <form action="document.ctrl.php?dossier_id=<?= $this->parent_id ?>" method="POST" style="display: flex; gap: 10px; align-items: center;">
                <input type="text" name="nouveau_dossier" placeholder="Nom du dossier..." required style="padding: 8px; border-radius: 5px; border: 1px solid #ddd;">
                <button type="submit" class="btn-doc purple">📁 Créer dossier</button>
            </form>

            <div style="width: 1px; background: #ccc; height: 30px; margin: 0 10px;"></div>

            <form id="uploadForm" action="document.ctrl.php?dossier_id=<?= $this->parent_id ?>" method="POST" enctype="multipart/form-data">
                <input type="file" id="fichier_upload" name="fichier_upload" style="display: none;" onchange="document.getElementById('uploadForm').submit();">
                <button type="button" class="btn-doc purple" onclick="document.getElementById('fichier_upload').click();">
                    📤 Téléverser un fichier
                </button>
            </form>
        </div>

        <div id="doc-list-main">
            <?php if (empty($this->elements)): ?>
                <div class="empty-msg">Ce dossier est vide.</div>
            <?php else: ?>
                <?php foreach ($this->elements as $element): ?>
                    <div class="doc-card" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: white; margin-bottom: 10px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        <span class="doc-label" style="font-weight: bold; font-size: 1.1em;"><?= htmlspecialchars($element->getNom()) ?></span>
                        
                        <div class="doc-btns">
                            <?php if ($element instanceof Repertoire): ?>
                                <a href="document.ctrl.php?dossier_id=<?= $element->id ?>"><button type="button" class="btn-doc purple">Ouvrir</button></a>
                                <button type="button" class="btn-doc purple" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'dossier')">Renommer</button>
                                <a href="document.ctrl.php?dossier_id=<?= $this->parent_id ?>&supprimer_dossier=<?= $element->id ?>" onclick="return confirm('Supprimer ce dossier ?')">
                                    <button type="button" class="btn-doc red">Supprimer</button>
                                </a>
                            <?php else: ?>
                                <div class="doc-btns vertical">
                                    <a href="document.ctrl.php?voir_fichier=<?= $element->id ?>" target="_blank"><button type="button" class="btn-doc purple btn-small">👁️ Voir</button></a>
                                    <button type="button" class="btn-doc purple btn-small" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'fichier')">Renommer</button>
                                    <a href="document.ctrl.php?dossier_id=<?= $this->parent_id ?>&supprimer_fichier=<?= $element->id ?>" onclick="return confirm('Supprimer ce fichier ?')">
                                        <button type="button" class="btn-doc red btn-small">Supprimer</button>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // fenetre qui s'ouvre pour renommer
        function renommer(id, ancien, type) {
            let n = prompt("Entrez le nouveau nom :", ancien);
            if (n && n !== ancien) { 
                window.location.href = "document.ctrl.php?dossier_id=<?= $this->parent_id ?>&renommer_id=" + id + "&nouveau_nom=" + encodeURIComponent(n) + "&type=" + type; 
            }
        }
    </script>

    <script src="../js/feedback.js"></script>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>
    <?php include_once(__DIR__ . '/footer.view.php'); ?>
</body>
</html>
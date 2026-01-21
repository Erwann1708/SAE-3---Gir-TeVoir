<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos documents - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/docstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body class="bg-pink"> <?php $pageTitle = "GIR & te voir"; include_once(__DIR__ . '/menu.view.php'); ?>
    
    <?php if(isset($_SESSION['feedback'])): ?>
        <div id="flash-message" class="flash <?= $_SESSION['feedback'][1] ?>">
            <?= htmlspecialchars($_SESSION['feedback'][0]) ?>
        </div>
        <?php unset($_SESSION['feedback']); ?>
    <?php endif; ?>

    <main class="content-area" style="flex: 1;">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a>
            <span class="separator">></span>
            <a href="document.ctrl.php">Documents</a>
            <?php foreach ($this->ariane as $index => $step): ?>
                <span class="separator">></span>
                <?php if ($index === array_key_last($this->ariane)): ?>
                    <span class="current"><?= htmlspecialchars($step['nom']) ?></span>
                <?php else: ?>
                    <a href="document.ctrl.php?dossier_id=<?= $step['dossier_id'] ?>"><?= htmlspecialchars($step['nom']) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="doc-actions">
            <form action="document.ctrl.php?dossier_id=<?= $this->parent_id ?>" method="POST" class="action-form">
                <input type="text" name="nouveau_dossier" placeholder="Nom du dossier..." required>
                <button type="submit" class="btn-doc purple"><i class="fas fa-folder-plus"></i> Créer dossier</button>
            </form>

            <div style="width: 1px; background: #ccc; height: 30px; margin: 0 10px;"></div>

            <form id="uploadForm" action="document.ctrl.php?dossier_id=<?= $this->parent_id ?>" method="POST" enctype="multipart/form-data" style="width: 100%;">
                <input type="file" id="fichier_upload" name="fichier_upload" style="display: none;" onchange="document.getElementById('uploadForm').submit();">
                <button type="button" class="btn-doc purple" style="width: 100%;" onclick="document.getElementById('fichier_upload').click();">
                    <i class="fas fa-upload"></i> Téléverser un fichier
                </button>
            </form>
        </div>

        <div id="doc-list-main">
            <?php if (empty($this->elements)): ?>
                <div class="empty-msg" style="text-align: center; padding: 40px; color: #7f8c8d; background: white; border-radius: 12px;">Ce dossier est vide.</div>
            <?php else: ?>
                <?php foreach ($this->elements as $element): ?>
                    <div class="doc-card">
                        <div class="doc-info">
                            <span class="doc-label">
                                <i class="fas <?= ($element instanceof Repertoire) ? 'fa-folder' : 'fa-file-alt' ?>" style="color: #6c5ce7; margin-right: 8px;"></i>
                                <?= htmlspecialchars($element->getNom()) ?>
                            </span>
                            <span class="doc-meta">
                                Par <?= htmlspecialchars($element->getProprietaire()->getPrenom()) ?> • <?= (new DateTime($element->getDateModification()))->format('d/m/Y') ?>
                            </span>
                        </div>
                        
                        <div class="doc-btns">
                            <?php if ($element instanceof Repertoire): ?>
                                <a href="document.ctrl.php?dossier_id=<?= $element->id ?>">
                                    <button type="button" class="btn-doc purple"><i class="fas fa-folder-open"></i> Ouvrir</button>
                                </a>
                                <button type="button" class="btn-doc purple" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'dossier')">
                                    <i class="fas fa-edit"></i> Renommer
                                </button>
                                <?php if ($_SESSION['user_id'] == $element->getProprietaire()->getId() || $_SESSION['role_famille'] === 'ADMIN'): ?>
                                    <a href="document.ctrl.php?dossier_id=<?= $this->parent_id ?>&supprimer_dossier=<?= $element->id ?>" onclick="return confirm('Supprimer ce dossier ?')">
                                        <button type="button" class="btn-doc red"><i class="fas fa-trash"></i> Supprimer</button>
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="document.ctrl.php?voir_fichier=<?= $element->id ?>" target="_blank">
                                    <button type="button" class="btn-doc purple"><i class="fas fa-eye"></i> Voir</button>
                                </a>
                                <button type="button" class="btn-doc purple" onclick="renommer('<?= $element->id ?>', '<?= addslashes($element->getNom()) ?>', 'fichier')">
                                    <i class="fas fa-edit"></i> Renommer
                                </button>
                                <?php if ($_SESSION['user_id'] == $element->getProprietaire()->getId() || $_SESSION['role_famille'] === 'ADMIN'): ?>
                                    <a href="document.ctrl.php?dossier_id=<?= $this->parent_id ?>&supprimer_fichier=<?= $element->id ?>" onclick="return confirm('Supprimer ce fichier ?')">
                                        <button type="button" class="btn-doc red"><i class="fas fa-trash"></i> Supprimer</button>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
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
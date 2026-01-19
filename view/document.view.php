<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos documents - GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/docstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

    <?php 
      $pageTitle = "GIR & te voir"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current" id="breadcrumb-doc">Vos documents</span>
        </nav>

        <div id="section-liste">
            <section class="intro-card">
                <div class="intro-content">
                    <img src="https://cdn-icons-png.flaticon.com/512/3767/3767084.png" alt="Box" class="intro-img">
                    <div>
                        <h3>Vos documents protégés et centralisés !</h3>
                        <p style="opacity:0.9; font-size:0.9rem;">
                        Déposez vos documents sur ce coffre-fort sécurisé et partagé.
                        </p>
                    </div>   
                </div>
            </section> 

            <div class="doc-card">
                <span class="doc-label">Dossier XXX</span>
                <div class="doc-btns">
                    <button class="btn-doc purple" onclick="ouvrirDossier('Dossier Personnel')">Ouvrir</button>
                    <button class="btn-doc red"><span>❌</span> Supprimer</button>
                </div>
            </div>

            <div class="doc-card">
                <span class="doc-label">Dossier XXX</span>
                <div class="doc-btns">
                    <button class="btn-doc purple" onclick="ouvrirDossier('Dossier Santé')">Ouvrir</button>
                    <button class="btn-doc red"><span>❌</span> Supprimer</button>
                </div>
            </div>

            <div class="doc-card file-item">
                <div class="file-info">
                    <span class="doc-label">Fichier XXX</span>
                    <small>Propriétaire : XXXX</small>
                </div>
                <div class="doc-btns vertical">
                    <button class="btn-doc purple small"><span>👁️</span> Visualiser</button>
                    <button class="btn-doc purple small"><span>📝</span> Renommer</button>
                    <button class="btn-doc red small"><span>❌</span> Supprimer</button>
                </div>
            </div>
        </div>

        <div id="doc-detail-view" style="display: none;">
            <button class="btn-retour-doc" onclick="fermerDossier()">Retour</button>
            <h2 class="folder-title" id="folder-name">Dossier ° XX</h2>

            <div class="doc-card">
                <span class="doc-label">Fichier intérieur</span>
                <div class="doc-btns vertical">
                    <button class="btn-doc purple small"><span>👁️</span> Visualiser</button>
                    <button class="btn-doc red small"><span>❌</span> Supprimer</button>
                </div>
            </div>
        </div>
    </main>

    <script>
        function ouvrirDossier(nom) {
            document.getElementById('doc-list-main').style.display = 'none';
            document.getElementById('doc-detail-view').style.display = 'block';
            document.getElementById('folder-name').innerText = nom;
            document.getElementById('breadcrumb-doc').innerHTML = '<a href="#" onclick="fermerDossier()">Vos documents</a> > ' + nom;
        }

        function fermerDossier() {
            document.getElementById('doc-list-main').style.display = 'block';
            document.getElementById('doc-detail-view').style.display = 'none';
            document.getElementById('breadcrumb-doc').innerText = 'Vos documents';
        }
    </script>
    <?php include_once(__DIR__ . '/waves.view.php'); ?>
</body>
<?php include_once(__DIR__ . '/footer.view.php'); ?>
</html>
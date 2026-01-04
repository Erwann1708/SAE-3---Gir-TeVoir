<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos aides - GIR & te voir</title>
    <link rel="stylesheet" href="/SAE_3.01/view/design/aidestyle.css">
</head>
<body>

    <?php 
      $pageTitle = "Vos aides"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/SAE_3.01/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current" id="breadcrumb-current">Vos aides</span>
        </nav>

        <div id="section-liste">
            <section class="intro-card">
                <div class="intro-content">
                    <h3>Suivez vos demande d’aides sans difficulté !</h3>
                    <img src="https://cdn-icons-png.flaticon.com/512/2907/2907150.png" alt="Papier" class="intro-img">
                </div>
            </section>

            <div class="aides-container">
                <div class="aide-item">
                    <div class="aide-info">
                        <p class="aide-title">Allocation Personnalisée d'Autonomie (APA)</p>
                        <p class="aide-status">Démarche : <span class="status orange">En cours</span></p>
                    </div>
                    <button class="btn-ouvrir" onclick="voirDetails('APA', 'En cours')">Ouvrir</button>
                </div>

                <div class="aide-item">
                    <div class="aide-info">
                        <p class="aide-title">Aide Ménagère</p>
                        <p class="aide-status">Démarche : <span class="status green">Terminé</span></p>
                    </div>
                    <button class="btn-ouvrir" onclick="voirDetails('Aide Ménagère', 'Terminé')">Ouvrir</button>
                </div>

                <div class="aide-item">
                    <div class="aide-info">
                        <p class="aide-title">Prise en charge repas</p>
                        <p class="aide-status">Démarche : <span class="status red">Supprimé</span></p>
                    </div>
                    <button class="btn-ouvrir" onclick="voirDetails('Prise en charge repas', 'Supprimé')">Ouvrir</button>
                </div>
            </div>
        </div>

        <div id="section-detail" style="display: none;">
            <button class="btn-revenir" onclick="retourListe()">◀ Revenir aux aides</button>

            <div class="detail-header" id="detail-nom-aide">Nom de l'aide</div>

            <div class="detail-card">
                <p><strong>Démarche :</strong> <span id="detail-status" class="status">En cours</span></p>
                <div class="detail-description">
                    <p><strong>Description :</strong></p>
                    <div class="placeholder-lines">
                        <div class="line"></div><div class="line short"></div>
                    </div>
                </div>
                <p><strong>Personne concerné :</strong> <span class="placeholder-line"></span></p>
                <p><strong>Documents nécessaires :</strong></p>
                <ul class="doc-list">
                    <li>Facture EDF</li>
                    <li>Avis d'imposition</li>
                </ul>
            </div>

            <div class="action-grid">
                <button class="btn-action red">
                    <span class="btn-icon">❌</span> Supprimer l'aide
                </button>
                <button class="btn-action purple">
                    <span class="btn-icon">📥</span> Ajouter un document
                </button>
                <button class="btn-action purple">
                    <span class="btn-icon">📝</span> Changer le statut de l'aide
                </button>
                <button class="btn-action purple">
                    <span class="btn-icon">🔔</span> Créer un rappel
                </button>
            </div>
        </div>
    </main>

    <script>
        function voirDetails(nom, status) {
            document.getElementById('section-liste').style.display = 'none';
            document.getElementById('section-detail').style.display = 'block';
            document.getElementById('detail-nom-aide').innerText = nom;
            document.getElementById('detail-status').innerText = status;
            document.getElementById('breadcrumb-current').innerHTML = '<a href="#" onclick="retourListe()">Vos aides</a> > Détail';
            
            // Gestion couleur status
            const statusEl = document.getElementById('detail-status');
            statusEl.className = 'status ' + (status === 'En cours' ? 'orange' : status === 'Terminé' ? 'green' : 'red');
        }

        function retourListe() {
            document.getElementById('section-liste').style.display = 'block';
            document.getElementById('section-detail').style.display = 'none';
            document.getElementById('breadcrumb-current').innerText = 'Vos aides';
        }
    </script>
</body>
</html>
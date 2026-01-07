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
                    <h3>Suivez vos demandes d’aides sans difficulté !</h3>
                    <img src="https://cdn-icons-png.flaticon.com/512/2907/2907150.png" alt="Papier" class="intro-img">
                </div>
            </section>

            <div class="aides-container">
                
                <?php if (isset($mesAides) && !empty($mesAides)): ?>
                    <?php foreach ($mesAides as $aide): ?>
                        <?php
                            $statut = $aide['statut'];
                            // Choix de la couleur selon le statut SQL
                            $classColor = ($statut === 'EN_COURS') ? 'orange' : 'green';
                            $textStatut = ($statut === 'EN_COURS') ? 'En cours' : 'Terminé';
                        ?>
                        <div class="aide-item">
                            <div class="aide-info">
                                <p class="aide-title"><?php echo htmlspecialchars($aide['nom']); ?></p>
                                <p class="aide-status">Démarche : <span class="status <?php echo $classColor; ?>"><?php echo $textStatut; ?></span></p>
                            </div>
                            <button class="btn-ouvrir" onclick="voirDetails('<?php echo addslashes($aide['nom']); ?>', '<?php echo $textStatut; ?>')">Ouvrir</button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; padding:30px; color:#7f8c8d;">
                        Aucune aide suivie. <br>
                        <a href="/SAE_3.01/controler/question.ctrl.php" style="color:#6c5ce7; font-weight:bold;">Faire une simulation</a>
                    </p>
                <?php endif; ?>

            </div>
        </div>

        <div id="section-detail" style="display: none;">
            <button class="btn-revenir" onclick="retourListe()">◀ Revenir aux aides</button>
            <div class="detail-header" id="detail-nom-aide">Nom de l'aide</div>
            <div class="detail-card">
                <p><strong>Démarche :</strong> <span id="detail-status" class="status">En cours</span></p>
                <div class="detail-description">
                    <p><strong>Description :</strong></p>
                    <div class="placeholder-lines"><div class="line"></div><div class="line short"></div></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function voirDetails(nom, status) {
            document.getElementById('section-liste').style.display = 'none';
            document.getElementById('section-detail').style.display = 'block';
            document.getElementById('detail-nom-aide').innerText = nom;
            document.getElementById('detail-status').innerText = status;
            
            const statusEl = document.getElementById('detail-status');
            let color = 'orange';
            if(status === 'Terminé') color = 'green';
            statusEl.className = 'status ' + color;
        }

        function retourListe() {
            document.getElementById('section-liste').style.display = 'block';
            document.getElementById('section-detail').style.display = 'none';
        }
    </script>
</body>
</html>
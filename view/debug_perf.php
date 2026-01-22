<style>
    #perf-widget {
        position: fixed;
        bottom: 10px;
        left: 10px;
        background: rgba(0, 0, 0, 0.85);
        color: #00ff9d;
        font-family: 'Courier New', monospace;
        font-size: 12px;
        padding: 10px 15px;
        border-radius: 5px;
        z-index: 9999;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        border: 1px solid #00ff9d;
        backdrop-filter: blur(4px);
        min-width: 200px;
    }
    #perf-widget strong { color: #fff; }
    #perf-widget .separator { border-top: 1px solid #555; margin: 5px 0; }
    #perf-widget .alert { color: #ff6b6b; font-weight: bold; }
</style>

<div id="perf-widget">
    <div style="text-align:center; margin-bottom:5px;">⚡ PERFORMANCE</div>
    
    <div><strong>PHP (Calcul):</strong> 
        <?php 
            // Si la variable $debut_script a été définie dans le contrôleur
            if(isset($debut_script)){
                $duree = round((microtime(true) - $debut_script) * 1000, 2);
                $color = ($duree > 200) ? 'red' : '#00ff9d'; // Rouge si > 200ms
                echo "<span style='color:$color'>{$duree} ms</span>";
            } else {
                echo "N/A";
            }
        ?>
    </div>

    <div><strong>RAM:</strong> 
        <?php 
            $mem = round(memory_get_usage() / 1024, 2);
            echo $mem . " ko";
        ?>
    </div>

    <div class="separator"></div>

    <div><strong>Clic ➔ Affichage:</strong> <span id="perf-nav">Calcul...</span></div>
    <div><strong>Chargement Page:</strong> <span id="perf-dom">Calcul...</span></div>
    
    <div class="separator"></div>
    <div id="ajax-perf" style="display:none;">
        <strong>Dernier Clic AJAX:</strong> <span id="perf-ajax">0 ms</span>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        // 1. Calcul du temps de chargement DOM (Navigateur)
        // Utilisation de l'API Performance moderne
        const perfEntry = performance.getEntriesByType("navigation")[0];
        const domLoadTime = Math.round(perfEntry.domContentLoadedEventEnd);
        document.getElementById('perf-dom').innerText = domLoadTime + " ms";

        // 2. Calcul du temps "Clic vers Page" (UX Réelle)
        // On récupère le timestamp stocké lors du clic précédent
        const startClick = localStorage.getItem('start_click_time');
        if (startClick) {
            const totalTime = Date.now() - parseInt(startClick);
            const el = document.getElementById('perf-nav');
            el.innerText = totalTime + " ms";
            if(totalTime > 1000) el.style.color = '#ff6b6b'; // Rouge si > 1s
            
            // Nettoyage pour ne pas fausser le prochain rechargement (F5)
            localStorage.removeItem('start_click_time');
        } else {
            document.getElementById('perf-nav').innerText = "--";
        }
    });

    // 3. Intercepteur de clics pour mesurer la navigation
    document.addEventListener('click', function(e) {
        // Si c'est un lien ou un bouton submit
        if (e.target.closest('a') || e.target.closest('button[type="submit"]')) {
            localStorage.setItem('start_click_time', Date.now());
        }
    });

    // 4. Intercepteur AJAX (Pour tes checkbox et boutons "Suivre")
    // On "espionne" la fonction fetch native
    const originalFetch = window.fetch;
    window.fetch = async function(...args) {
        const start = performance.now();
        const response = await originalFetch(...args);
        const duration = Math.round(performance.now() - start);
        
        // Affichage dans le widget
        const widget = document.getElementById('ajax-perf');
        const text = document.getElementById('perf-ajax');
        widget.style.display = 'block';
        text.innerText = duration + " ms";
        text.style.color = (duration > 500) ? '#ff6b6b' : '#00ff9d';
        
        return response;
    };
    // C'est dans result,simulator,question et aides
</script>
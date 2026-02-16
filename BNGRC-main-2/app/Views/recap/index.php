<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Récapitulation - BNGRC</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <style>
        .recap-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin: 30px 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .stat-label { font-size: 14px; opacity: 0.9; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-value { font-size: 2.5em; font-weight: bold; margin: 10px 0; }
        .stat-detail { font-size: 16px; opacity: 0.95; }
        .progress-bar { background: #e2e8f0; border-radius: 10px; height: 30px; margin: 20px 0; overflow: hidden; }
        .progress-fill { background: linear-gradient(90deg, #48bb78, #38a169); height: 100%; transition: width 0.5s ease; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .refresh-btn { background: #4299e1; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; margin: 20px 0; }
        .refresh-btn:hover { background: #3182ce; }
        .auto-refresh { background: #f7fafc; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .last-update { color: #718096; font-size: 14px; font-style: italic; }
        .detail-section { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="recap-container">
        <h1>📈 Récapitulation Générale</h1>
        
        <div class="auto-refresh">
            <label>
                <input type="checkbox" id="auto-refresh" onchange="toggleAutoRefresh()">
                Actualisation automatique (toutes les 5 secondes)
            </label>
            <span class="last-update" style="margin-left: 20px;">
                Dernière mise à jour: <span id="last-update-time">-</span>
            </span>
        </div>

        <button class="refresh-btn" onclick="loadStats()">🔄 Actualiser Maintenant</button>

        <!-- Statistiques principales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">💰 Besoins Totaux</div>
                <div class="stat-value" id="besoins-montant">0 Ar</div>
                <div class="stat-detail" id="besoins-quantite">0 unités</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">✅ Besoins Satisfaits</div>
                <div class="stat-value" id="satisfaits-montant">0 Ar</div>
                <div class="stat-detail" id="satisfaits-quantite">0 unités</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">⏳ Besoins Restants</div>
                <div class="stat-value" id="restants-montant">0 Ar</div>
                <div class="stat-detail" id="restants-pourcentage">0%</div>
            </div>
        </div>

        <!-- Barre de progression -->
        <div class="detail-section">
            <h2>Taux de Couverture</h2>
            <div class="progress-bar">
                <div class="progress-fill" id="progress-bar" style="width: 0%;">
                    <span id="progress-text">0%</span>
                </div>
            </div>
        </div>

        <!-- Détails supplémentaires -->
        <div class="detail-section" id="details-section" style="display: none;">
            <h2>📊 Détails</h2>
            <div id="details-content"></div>
        </div>
    </div>

    <script>
    let autoRefreshInterval = null;

    function loadStats() {
        fetch('/recap/stats')
            .then(r => r.json())
            .then(data => {
                // Besoins totaux
                document.getElementById('besoins-montant').textContent = 
                    formatMontant(data.besoins.montant_total);
                document.getElementById('besoins-quantite').textContent = 
                    formatQuantite(data.besoins.quantite_totale);
                
                // Satisfaits
                document.getElementById('satisfaits-montant').textContent = 
                    formatMontant(data.satisfaits.montant);
                document.getElementById('satisfaits-quantite').textContent = 
                    formatQuantite(data.satisfaits.quantite);
                
                // Restants
                document.getElementById('restants-montant').textContent = 
                    formatMontant(data.restants.montant);
                document.getElementById('restants-pourcentage').textContent = 
                    data.restants.pourcentage.toFixed(1) + '% non couvert';
                
                // Barre de progression
                const tauxCouverture = data.besoins.montant_total > 0 
                    ? ((data.satisfaits.montant / data.besoins.montant_total) * 100).toFixed(1)
                    : 0;
                    
                document.getElementById('progress-bar').style.width = tauxCouverture + '%';
                document.getElementById('progress-text').textContent = tauxCouverture + '% satisfait';
                
                // Dernière mise à jour
                document.getElementById('last-update-time').textContent = new Date().toLocaleTimeString('fr-FR');
            })
            .catch(err => {
                console.error('Erreur:', err);
            });
    }

    function formatMontant(montant) {
        return montant.toLocaleString('fr-FR', {maximumFractionDigits: 0}) + ' Ar';
    }

    function formatQuantite(quantite) {
        return quantite.toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' unités';
    }

    function toggleAutoRefresh() {
        const checkbox = document.getElementById('auto-refresh');
        
        if(checkbox.checked) {
            loadStats(); // Charger immédiatement
            autoRefreshInterval = setInterval(loadStats, 5000); // Puis toutes les 5 secondes
        } else {
            if(autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
            }
        }
    }

    // Charger les stats au démarrage
    loadStats();
    </script>
</body>
</html>

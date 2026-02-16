<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulation Distribution - BNGRC</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <style>
        .simulation-container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .actions { margin: 20px 0; display: flex; gap: 15px; }
        .btn-simuler { background: #4299e1; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .btn-simuler:hover { background: #3182ce; }
        .btn-valider { background: #48bb78; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .btn-valider:hover { background: #38a169; }
        .btn-valider:disabled { background: #cbd5e0; cursor: not-allowed; }
        .resultat-simulation { background: white; padding: 20px; border-radius: 8px; margin-top: 20px; display: none; }
        .distribution-item { padding: 12px; margin: 8px 0; background: #f7fafc; border-left: 4px solid #667eea; border-radius: 4px; }
        .don-traite { padding: 10px; margin: 8px 0; background: #e6fffa; border-radius: 4px; }
        .alert { padding: 15px; border-radius: 6px; margin: 15px 0; }
        .alert-warning { background: #fef3c7; border-left: 4px solid #f59e0b; }
        .alert-success { background: #d1fae5; border-left: 4px solid #10b981; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin: 20px 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-value { font-size: 2em; font-weight: bold; }
    </style>
</head>
<body>
    <div class="simulation-container">
        <h1>🚀 Simulation de Distribution</h1>
        
        <div class="alert alert-warning">
            <strong>ℹ️ Information:</strong> La simulation vous permet de voir le résultat avant de l'appliquer réellement. 
            Cliquez sur "Simuler" pour prévisualiser, puis sur "Valider" pour enregistrer les distributions.
        </div>

        <div class="actions">
            <button class="btn-simuler" onclick="simuler()">🔍 Simuler le Dispatch</button>
            <button class="btn-valider" id="btn-valider" onclick="valider()" disabled>✅ Valider et Enregistrer</button>
        </div>

        <div id="resultat-simulation" class="resultat-simulation">
            <h2>📊 Résultat de la Simulation</h2>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-value" id="nb-distributions">0</div>
                    <div>Distributions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="nb-dons">0</div>
                    <div>Dons Traités</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="total-valeur">0 Ar</div>
                    <div>Valeur Totale</div>
                </div>
            </div>

            <h3>📦 Distributions Prévues</h3>
            <div id="liste-distributions"></div>

            <h3>🎁 Dons Traités</h3>
            <div id="liste-dons"></div>
        </div>
    </div>

    <script>
    let simulationData = null;

    function simuler() {
        document.getElementById('btn-valider').disabled = true;
        document.getElementById('resultat-simulation').style.display = 'none';
        
        fetch('/distributions/preview', {
            method: 'POST'
        })
        .then(r => r.json())
        .then(data => {
            if(!data.success) {
                alert('❌ Erreur: ' + data.message);
                return;
            }
            
            simulationData = data;
            afficherResultat(data);
            document.getElementById('btn-valider').disabled = false;
        })
        .catch(err => {
            alert('Erreur de connexion: ' + err);
        });
    }

    function afficherResultat(data) {
        document.getElementById('resultat-simulation').style.display = 'block';
        
        // Stats
        document.getElementById('nb-distributions').textContent = data.nb_distributions;
        document.getElementById('nb-dons').textContent = data.dons_traites.length;
        
        let totalValeur = data.distributions.reduce((sum, d) => sum + (d.valeur || 0), 0);
        document.getElementById('total-valeur').textContent = totalValeur.toLocaleString('fr-FR') + ' Ar';
        
        // Liste distributions
        const distHtml = data.distributions.map(dist => `
            <div class="distribution-item">
                <div><strong>🏙️ ${dist.nom_ville}</strong> - ${dist.type_besoin}</div>
                <div style="margin-top: 5px;">
                    <span>Quantité: <strong>${dist.quantite_distribuee} ${dist.unite}</strong></span>
                    <span style="margin-left: 20px;">Valeur: <strong>${dist.valeur.toLocaleString('fr-FR')} Ar</strong></span>
                </div>
            </div>
        `).join('');
        document.getElementById('liste-distributions').innerHTML = distHtml || '<em>Aucune distribution</em>';
        
        // Liste dons
        const donsHtml = data.dons_traites.map(don => `
            <div class="don-traite">
                <div><strong>🎁 ${don.type}</strong> (Don #${don.id_don})</div>
                <div style="font-size: 14px; margin-top: 5px;">
                    <span>Initial: ${don.quantite_initiale}</span> →
                    <span>Distribué: <strong>${don.quantite_distribuee}</strong></span> →
                    <span>Restant: ${don.quantite_restante}</span>
                </div>
            </div>
        `).join('');
        document.getElementById('liste-dons').innerHTML = donsHtml || '<em>Aucun don traité</em>';
    }

    function valider() {
        if(!simulationData) {
            alert('Veuillez d\'abord simuler');
            return;
        }
        
        if(!confirm('⚠️ Confirmer l\'enregistrement de ' + simulationData.nb_distributions + ' distribution(s) ?')) {
            return;
        }
        
        fetch('/distributions/executer', {
            method: 'POST'
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                alert('✅ ' + data.message);
                window.location.href = '/distributions';
            } else {
                alert('❌ Erreur: ' + data.message);
            }
        });
    }
    </script>
</body>
</html>

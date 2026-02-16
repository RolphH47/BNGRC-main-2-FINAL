<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achat de Dons - BNGRC</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <style>
        .achat-container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .config-frais { background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .filtre-ville { margin-bottom: 20px; padding: 15px; background: white; border-radius: 8px; }
        .besoins-table { width: 100%; background: white; border-radius: 8px; overflow: hidden; }
        .besoins-table th { background: #667eea; color: white; padding: 12px; text-align: left; }
        .besoins-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .quantite-input { width: 100px; padding: 5px; border: 1px solid #ddd; border-radius: 4px; }
        .prix-total { font-weight: bold; color: #667eea; }
        .btn-acheter { background: #48bb78; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .btn-acheter:hover { background: #38a169; }
        .panier { position: fixed; right: 20px; top: 100px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 300px; }
        .badge-categorie { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-nature { background: #c6f6d5; color: #22543d; }
        .badge-materiau { background: #fed7d7; color: #742a2a; }
        .badge-argent { background: #feebc8; color: #7c2d12; }
    </style>
</head>
<body>
    <div class="achat-container">
        <h1>💰 Achat de Dons</h1>
        
        <!-- Configuration frais -->
        <div class="config-frais">
            <strong>💳 Frais d'achat :</strong>
            <input type="number" id="frais_achat" value="<?php echo $frais_achat; ?>" step="0.1" min="0" max="100" style="width: 80px;">%
            <button onclick="updateFrais()" class="btn btn-sm">Mettre à jour</button>
            <span style="margin-left: 15px;">
                <em>Ex: Pour 100 Ar avec <?php echo $frais_achat; ?>%, vous payez <?php echo 100 * (1 + $frais_achat/100); ?> Ar</em>
            </span>
        </div>

        <!-- Filtre par ville -->
        <div class="filtre-ville">
            <label><strong>🏙️ Filtrer par ville :</strong></label>
            <select id="ville_filtre" onchange="filtrerVille()">
                <option value="">Toutes les villes</option>
                <?php foreach($villes as $ville): ?>
                    <option value="<?php echo $ville['id_ville']; ?>" 
                            <?php echo $ville_selectionnee == $ville['id_ville'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($ville['nom_ville']); ?> (<?php echo htmlspecialchars($ville['region']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Tableau des besoins restants -->
        <table class="besoins-table">
            <thead>
                <tr>
                    <th>Ville</th>
                    <th>Région</th>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Besoin Restant</th>
                    <th>Prix Unitaire</th>
                    <th>Valeur</th>
                    <th>Quantité à acheter</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($besoins_restants)): ?>
                    <tr><td colspan="8" style="text-align:center;">Aucun besoin restant</td></tr>
                <?php else: ?>
                    <?php foreach($besoins_restants as $besoin): 
                        $besoin_restant = $besoin['besoin_total'] - $besoin['deja_recu'];
                        $valeur_restante = $besoin_restant * $besoin['prix_unitaire'];
                        $badge_class = $besoin['categorie'] == 'nature' ? 'badge-nature' : 
                                      ($besoin['categorie'] == 'materiau' ? 'badge-materiau' : 'badge-argent');
                    ?>
                    <tr data-ville="<?php echo $besoin['id_ville']; ?>" 
                        data-type="<?php echo $besoin['id_type']; ?>"
                        data-prix="<?php echo $besoin['prix_unitaire']; ?>"
                        data-max="<?php echo $besoin_restant; ?>">
                        <td><?php echo htmlspecialchars($besoin['nom_ville']); ?></td>
                        <td><?php echo htmlspecialchars($besoin['region']); ?></td>
                        <td><strong><?php echo htmlspecialchars($besoin['nom_type']); ?></strong></td>
                        <td><span class="badge-categorie <?php echo $badge_class; ?>"><?php echo $besoin['categorie']; ?></span></td>
                        <td><?php echo number_format($besoin_restant, 2); ?> <?php echo $besoin['unite']; ?></td>
                        <td><?php echo number_format($besoin['prix_unitaire'], 0); ?> Ar</td>
                        <td class="prix-total"><?php echo number_format($valeur_restante, 0); ?> Ar</td>
                        <td>
                            <input type="number" class="quantite-input" 
                                   min="0" max="<?php echo $besoin_restant; ?>" 
                                   step="0.01" value="0"
                                   onchange="updatePanier()">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Panier flottant -->
    <div class="panier">
        <h3>🛒 Panier d'Achat</h3>
        <div id="panier-items"></div>
        <hr>
        <div style="margin: 15px 0;">
            <div><strong>Montant de base:</strong> <span id="montant-base">0</span> Ar</div>
            <div><strong>Frais (<?php echo $frais_achat; ?>%):</strong> <span id="montant-frais">0</span> Ar</div>
            <div style="font-size: 18px; color: #667eea;"><strong>Total à payer:</strong> <span id="montant-total">0</span> Ar</div>
        </div>
        <button class="btn-acheter" onclick="validerAchat()">✅ Valider l'Achat</button>
    </div>

    <script>
    function filtrerVille() {
        const villeId = document.getElementById('ville_filtre').value;
        window.location.href = villeId ? '/achats?ville=' + villeId : '/achats';
    }

    function updateFrais() {
        const frais = document.getElementById('frais_achat').value;
        fetch('/achats/configurer-frais', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({frais: frais})
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                alert('Frais mis à jour: ' + data.frais + '%');
                location.reload();
            }
        });
    }

    function updatePanier() {
        const frais = <?php echo $frais_achat; ?>;
        let montantBase = 0;
        let items = [];
        
        document.querySelectorAll('.besoins-table tbody tr').forEach(row => {
            const input = row.querySelector('.quantite-input');
            if(!input || !input.value || parseFloat(input.value) <= 0) return;
            
            const quantite = parseFloat(input.value);
            const prix = parseFloat(row.dataset.prix);
            const max = parseFloat(row.dataset.max);
            
            if(quantite > max) {
                input.value = max;
                alert('Quantité limitée au besoin restant');
                return;
            }
            
            const montant = quantite * prix;
            montantBase += montant;
            
            items.push({
                ville: row.children[0].textContent,
                type: row.children[2].textContent,
                quantite: quantite,
                montant: montant,
                id_ville: row.dataset.ville,
                id_type: row.dataset.type
            });
        });
        
        const montantFrais = montantBase * (frais / 100);
        const montantTotal = montantBase + montantFrais;
        
        document.getElementById('montant-base').textContent = montantBase.toLocaleString('fr-FR');
        document.getElementById('montant-frais').textContent = montantFrais.toLocaleString('fr-FR');
        document.getElementById('montant-total').textContent = montantTotal.toLocaleString('fr-FR');
        
        const panierHtml = items.map(item => 
            `<div style="margin: 8px 0; padding: 8px; background: #f7fafc; border-radius: 4px;">
                <div><strong>${item.type}</strong></div>
                <div style="font-size: 12px;">${item.ville}</div>
                <div>Qté: ${item.quantite} - ${item.montant.toLocaleString('fr-FR')} Ar</div>
            </div>`
        ).join('');
        
        document.getElementById('panier-items').innerHTML = panierHtml || '<em>Panier vide</em>';
        
        window.currentAchats = items;
    }

    function validerAchat() {
        if(!window.currentAchats || window.currentAchats.length === 0) {
            alert('Votre panier est vide');
            return;
        }
        
        if(!confirm('Confirmer l\'achat de ' + window.currentAchats.length + ' article(s) ?')) {
            return;
        }
        
        fetch('/achats/acheter', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({achats_json: JSON.stringify(window.currentAchats)})
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                alert('✅ ' + data.message + '\nTotal: ' + data.total.toLocaleString('fr-FR') + ' Ar');
                location.reload();
            } else {
                alert('❌ Erreur: ' + data.message);
            }
        });
    }

    updatePanier();
    </script>
</body>
</html>

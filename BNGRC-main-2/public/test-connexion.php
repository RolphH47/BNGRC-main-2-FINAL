<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion MySQL - BNGRC</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .success {
            padding: 15px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            color: #155724;
            margin: 10px 0;
        }
        .error {
            padding: 15px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            color: #721c24;
            margin: 10px 0;
        }
        .info {
            padding: 15px;
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            color: #0c5460;
            margin: 10px 0;
        }
        .test-item {
            padding: 10px;
            margin: 5px 0;
            border-left: 4px solid #007bff;
            background: #f8f9fa;
        }
        pre {
            background: #282c34;
            color: #abb2bf;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Test de Connexion MySQL - BNGRC</h1>
        
        <?php
        $tests = [];
        $allSuccess = true;
        
        // Configuration
        $configs = [
            'Option 1 (127.0.0.1)' => [
                'host' => '127.0.0.1',
                'port' => '3306',
                'dbname' => 'bngrc_dons',
                'user' => 'root',
                'password' => '',
            ],
            'Option 2 (localhost)' => [
                'host' => 'localhost',
                'port' => '3306',
                'dbname' => 'bngrc_dons',
                'user' => 'root',
                'password' => '',
            ],
        ];
        
        echo '<h2>Tests de Connexion</h2>';
        
        foreach ($configs as $name => $config) {
            echo "<div class='test-item'>";
            echo "<h3>$name</h3>";
            
            try {
                $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";
                $pdo = new PDO($dsn, $config['user'], $config['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo "<div class='success'>";
                echo "✅ <strong>Connexion réussie !</strong><br>";
                echo "DSN: <code>$dsn</code><br>";
                echo "Utilisateur: <code>{$config['user']}</code>";
                echo "</div>";
                
                // Test de requête
                $stmt = $pdo->query("SELECT DATABASE() as db");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<div class='info'>Base de données active: <strong>{$result['db']}</strong></div>";
                
                // Lister les tables
                $stmt = $pdo->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                if (count($tables) > 0) {
                    echo "<div class='info'>";
                    echo "<strong>Tables trouvées (" . count($tables) . ") :</strong><br>";
                    echo implode(', ', $tables);
                    echo "</div>";
                } else {
                    echo "<div class='error'>";
                    echo "⚠️ La base de données existe mais ne contient aucune table.<br>";
                    echo "Vous devez importer le fichier <code>database.sql</code>";
                    echo "</div>";
                    $allSuccess = false;
                }
                
                $pdo = null;
                
            } catch (PDOException $e) {
                echo "<div class='error'>";
                echo "❌ <strong>Échec de la connexion</strong><br>";
                echo "Erreur: " . htmlspecialchars($e->getMessage());
                echo "</div>";
                $allSuccess = false;
            }
            
            echo "</div>";
        }
        
        // Recommandations
        echo '<h2>📋 Recommandations</h2>';
        
        if ($allSuccess) {
            echo "<div class='success'>";
            echo "<h3>✅ Tout fonctionne parfaitement !</h3>";
            echo "Vous pouvez maintenant accéder à l'application :<br>";
            echo "<a href='dashboard' class='btn'>Accéder au Dashboard</a>";
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "<h3>❌ Des problèmes ont été détectés</h3>";
            echo "<p><strong>Solutions à essayer :</strong></p>";
            echo "<ol>";
            echo "<li>Vérifiez que MySQL est démarré : <code>sudo /opt/lampp/lampp startmysql</code></li>";
            echo "<li>Vérifiez que la base de données existe : <code>CREATE DATABASE bngrc_dons;</code></li>";
            echo "<li>Importez les tables : <code>/opt/lampp/bin/mysql -u root -p bngrc_dons < database.sql</code></li>";
            echo "<li>Consultez le fichier <a href='../GUIDE_DEPANNAGE_MYSQL.md'>GUIDE_DEPANNAGE_MYSQL.md</a></li>";
            echo "</ol>";
            echo "</div>";
        }
        
        // Informations système
        echo '<h2>ℹ️ Informations Système</h2>';
        echo '<div class="test-item">';
        echo "<strong>Version PHP:</strong> " . phpversion() . "<br>";
        echo "<strong>Extensions PDO:</strong> ";
        if (extension_loaded('pdo_mysql')) {
            echo "✅ pdo_mysql activé";
        } else {
            echo "❌ pdo_mysql non disponible";
        }
        echo "</div>";
        
        // Configuration actuelle
        echo '<h2>⚙️ Configuration Actuelle</h2>';
        $configFile = file_get_contents('../app/config/config.php');
        
        if (strpos($configFile, "'host'     => '127.0.0.1'") !== false) {
            echo "<div class='info'>Votre configuration utilise actuellement : <strong>127.0.0.1</strong> ✅</div>";
        } elseif (strpos($configFile, "'host'     => 'localhost'") !== false) {
            echo "<div class='info'>Votre configuration utilise actuellement : <strong>localhost</strong></div>";
        }
        ?>
        
        <h2>🔄 Actions Rapides</h2>
        <div class="info">
            <p><strong>Pour créer la base de données (si elle n'existe pas) :</strong></p>
            <pre>sudo /opt/lampp/bin/mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bngrc_dons CHARACTER SET utf8mb4"</pre>
            
            <p><strong>Pour importer les tables :</strong></p>
            <pre>cd /opt/lampp/htdocs/BNGRC-main-2-CORRIGE/BNGRC-main-2
sudo /opt/lampp/bin/mysql -u root -p bngrc_dons < database.sql</pre>
            
            <p><strong>Pour vérifier que MySQL tourne :</strong></p>
            <pre>sudo /opt/lampp/lampp status</pre>
        </div>
        
        <a href="?" class="btn">🔄 Retester la connexion</a>
    </div>
</body>
</html>

# 🔧 Guide de Dépannage - Erreur de Connexion MySQL

## ❌ Erreur Rencontrée

```
Fatal error: Uncaught PDOException: SQLSTATE[HY000] [2002] No such file or directory
```

Cette erreur signifie que **PHP ne peut pas se connecter à MySQL**.

---

## ✅ Solutions (à essayer dans l'ordre)

### Solution 1 : Vérifier que MySQL est démarré

```bash
# Démarrer MySQL avec XAMPP/LAMPP
sudo /opt/lampp/lampp startmysql

# OU démarrer tous les services XAMPP
sudo /opt/lampp/lampp start

# Vérifier le statut
sudo /opt/lampp/lampp status
```

**Résultat attendu :**
```
MySQL is running.
```

---

### Solution 2 : Utiliser 127.0.0.1 au lieu de localhost

Le projet est **déjà configuré** pour utiliser `127.0.0.1`.

**Fichier : `app/config/config.php`**
```php
'database' => [
    'host'     => '127.0.0.1',  // ✓ Déjà configuré
    'port'     => '3306',
    'dbname'   => 'bngrc_dons',
    'user'     => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
],
```

---

### Solution 3 : Utiliser le Socket Unix (si Solution 2 ne fonctionne pas)

**Modifier `app/config/config.php` :**

Commentez l'OPTION 1 et décommentez l'OPTION 2 :

```php
// OPTION 1 : Commentez celle-ci
// 'database' => [
//     'host'     => '127.0.0.1',
//     ...
// ],

// OPTION 2 : Décommentez celle-ci
'database' => [
    'host'     => 'localhost',
    'port'     => '3306',
    'dbname'   => 'bngrc_dons',
    'user'     => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
    'unix_socket' => '/opt/lampp/var/mysql/mysql.sock',
],
```

---

### Solution 4 : Vérifier que la base de données existe

```bash
# Se connecter à MySQL
/opt/lampp/bin/mysql -u root -p

# Dans MySQL, vérifier les bases de données
SHOW DATABASES;

# Si 'bngrc_dons' n'existe pas, la créer
CREATE DATABASE bngrc_dons CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Importer le fichier SQL
USE bngrc_dons;
SOURCE /opt/lampp/htdocs/BNGRC-main-2-CORRIGE/BNGRC-main-2/database.sql;

# Vérifier que les tables existent
SHOW TABLES;

# Quitter
EXIT;
```

**OU en ligne de commande directe :**
```bash
cd /opt/lampp/htdocs/BNGRC-main-2-CORRIGE/BNGRC-main-2
/opt/lampp/bin/mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bngrc_dons CHARACTER SET utf8mb4"
/opt/lampp/bin/mysql -u root -p bngrc_dons < database.sql
```

---

### Solution 5 : Vérifier le port MySQL

```bash
# Vérifier sur quel port MySQL écoute
sudo /opt/lampp/bin/mysql -u root -p -e "SHOW VARIABLES LIKE 'port';"
```

Si le port n'est pas 3306, modifiez dans `config.php` :
```php
'port' => 'VOTRE_PORT',  // Ex: 3307
```

---

### Solution 6 : Vérifier les permissions utilisateur

```bash
# Se connecter à MySQL
/opt/lampp/bin/mysql -u root -p

# Vérifier/créer l'utilisateur root
GRANT ALL PRIVILEGES ON bngrc_dons.* TO 'root'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON bngrc_dons.* TO 'root'@'127.0.0.1' IDENTIFIED BY '';
FLUSH PRIVILEGES;
EXIT;
```

---

## 🔍 Diagnostic Rapide

### Test 1 : MySQL fonctionne-t-il ?
```bash
/opt/lampp/bin/mysql -u root -p -e "SELECT 1;"
```
✅ Si ça fonctionne → MySQL est OK
❌ Si erreur → Démarrez MySQL

### Test 2 : La base existe-t-elle ?
```bash
/opt/lampp/bin/mysql -u root -p -e "SHOW DATABASES LIKE 'bngrc_dons';"
```
✅ Si résultat → Base existe
❌ Si vide → Créez la base

### Test 3 : PHP peut-il se connecter ?
Créez un fichier `test-db.php` dans le dossier `public/` :

```php
<?php
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;port=3306;dbname=bngrc_dons;charset=utf8mb4',
        'root',
        ''
    );
    echo "✅ Connexion réussie !";
    $pdo = null;
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>
```

Accédez à : `http://localhost/BNGRC-main-2-CORRIGE/BNGRC-main-2/public/test-db.php`

---

## 📋 Checklist Complète

- [ ] MySQL est démarré (`sudo /opt/lampp/lampp startmysql`)
- [ ] La base `bngrc_dons` existe
- [ ] Les tables sont importées (`database.sql`)
- [ ] Le fichier `config.php` utilise `127.0.0.1`
- [ ] Le port est bien 3306
- [ ] L'utilisateur `root` a les permissions
- [ ] Mot de passe vide ou correct

---

## 🚀 Configuration Recommandée (LAMPP)

**Fichier : `app/config/config.php`**
```php
'database' => [
    'host'     => '127.0.0.1',      // ← Important pour LAMPP
    'port'     => '3306',
    'dbname'   => 'bngrc_dons',
    'user'     => 'root',
    'password' => '',               // Pas de mot de passe par défaut
    'charset'  => 'utf8mb4',
],
```

---

## 📞 Autres Erreurs Possibles

### "Access denied for user 'root'@'localhost'"
→ Mauvais mot de passe. Changez dans `config.php`

### "Unknown database 'bngrc_dons'"
→ La base n'existe pas. Créez-la avec `CREATE DATABASE`

### "Can't connect to MySQL server"
→ MySQL n'est pas démarré. Lancez `/opt/lampp/lampp startmysql`

---

**Après avoir appliqué les corrections, rechargez la page !**

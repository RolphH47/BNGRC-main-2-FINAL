# BNGRC - Instructions d'Installation Corrigée

## ⚠️ CORRECTIONS APPORTÉES

Ce projet a été corrigé pour résoudre l'erreur :
```
Fatal error: Uncaught Error: Class "App\Controllers\DashboardController" not found
```

### Changements effectués :

1. **Renommage des dossiers** (pour respecter PSR-4) :
   - `app/controllers/` → `app/Controllers/`
   - `app/models/` → `app/Models/`
   - `app/views/` → `app/Views/`

2. **Mise à jour de la configuration** :
   - Correction du chemin des vues dans `app/config/config.php`

## Installation

### 1. Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache avec mod_rewrite ou Nginx)
- Composer (optionnel, déjà configuré)

### 2. Configuration de la base de données

1. Créez une base de données MySQL :
```sql
CREATE DATABASE bngrc_dons CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importez le fichier `database.sql` :
```bash
mysql -u root -p bngrc_dons < database.sql
```

### 3. Configuration de l'application

Le fichier `app/config/config.php` est déjà configuré avec :
```php
'database' => [
    'host'     => 'localhost',
    'port'     => '3306',
    'dbname'   => 'bngrc_dons',
    'user'     => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
]
```

**Modifiez ces paramètres selon votre configuration MySQL !**

### 4. Configuration du serveur web

#### Option A : Apache (XAMPP/LAMPP)

1. Copiez le dossier dans `/opt/lampp/htdocs/`
2. Assurez-vous que mod_rewrite est activé
3. Accédez à : `http://localhost/BNGRC-main-2/public/`

**Configuration VirtualHost (recommandé) :**
```apache
<VirtualHost *:80>
    ServerName bngrc.local
    DocumentRoot "/opt/lampp/htdocs/BNGRC-main-2/public"
    <Directory "/opt/lampp/htdocs/BNGRC-main-2/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Ajoutez à `/etc/hosts` :
```
127.0.0.1   bngrc.local
```

#### Option B : Serveur PHP intégré (développement)

```bash
cd BNGRC-main-2/public
php -S localhost:8000
```

Puis accédez à : `http://localhost:8000/dashboard`

### 5. Premier accès

Ouvrez votre navigateur et accédez à :
```
http://localhost:8000/dashboard
```
ou
```
http://bngrc.local/dashboard
```

## Structure du projet (MISE À JOUR)

```
BNGRC-main-2/
├── app/
│   ├── config/          # Configuration
│   │   ├── bootstrap.php
│   │   ├── routes.php
│   │   ├── services.php
│   │   └── config.php
│   ├── Controllers/     # ✅ Renommé (majuscule)
│   │   ├── DashboardController.php
│   │   ├── VilleController.php
│   │   ├── BesoinController.php
│   │   ├── DonController.php
│   │   ├── DistributionController.php
│   │   ├── AchatController.php
│   │   └── RecapController.php
│   ├── Models/          # ✅ Renommé (majuscule)
│   └── Views/           # ✅ Renommé (majuscule)
│       ├── dashboard/
│       ├── ville/
│       ├── besoin/
│       ├── don/
│       ├── distribution/
│       ├── achat/
│       └── recap/
├── public/              # Point d'entrée web
│   ├── index.php
│   ├── .htaccess
│   └── assets/
├── vendor/              # Dépendances
├── database.sql
└── README.md
```

## Fonctionnalités

- **Dashboard** : Vue d'ensemble des statistiques
- **Gestion des villes** : CRUD des villes
- **Gestion des besoins** : Enregistrement des besoins par ville et type
- **Gestion des dons** : Enregistrement des dons reçus
- **Distribution** : Simulation et exécution du dispatch automatique
- **Achats** : Gestion des achats avec configuration des frais
- **Récapitulation** : Statistiques et récapitulatifs

## Dépannage

### Erreur "Class not found"
✅ **CORRIGÉ** : Les dossiers ont été renommés avec la bonne casse

### Erreur 404 sur les routes
- Vérifiez que mod_rewrite est activé (Apache)
- Vérifiez que le `.htaccess` est dans `public/`
- Vérifiez que le DocumentRoot pointe vers `public/`

### Erreur de connexion à la base de données
- Vérifiez que MySQL est démarré
- Vérifiez que la base `bngrc_dons` existe
- Vérifiez les identifiants dans `config.php`

### Page blanche
- Vérifiez les permissions des fichiers
- Consultez les logs Apache/PHP
- Activez `display_errors` dans `services.php`

## Technologies

- **Framework** : FlightPHP 3.x
- **Base de données** : MySQL/MariaDB
- **Debugger** : Tracy
- **Frontend** : HTML5, CSS3, JavaScript

## Notes importantes

1. **Autoload PSR-4** : Le projet utilise l'autoload Composer avec PSR-4
   - Namespace `App\` correspond au dossier `app/`
   - Les sous-dossiers DOIVENT respecter la casse (Controllers, Models, Views)

2. **Base de données** : Importez bien le fichier `database.sql` avant le premier lancement

3. **Configuration** : Modifiez `app/config/config.php` selon votre environnement

---

**Projet corrigé et prêt à l'emploi** ✅

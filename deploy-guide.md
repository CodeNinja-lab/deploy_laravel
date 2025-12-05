# 🚀 GUIDE DE DÉPLOIEMENT LARAVEL SUR AWS

## 📋 CHECKLIST AVANT DÉPLOIEMENT

### Sur votre machine locale (Windows)
- [x] Application Laravel fonctionnelle
- [ ] Git initialisé
- [ ] .env.production créé
- [ ] Tests passés

### Sur le serveur AWS (Linux)
- [x] Nginx installé
- [x] PHP installé (version ?)
- [x] Composer installé
- [ ] Base de données installée (MySQL/PostgreSQL)
- [ ] Certificat SSL (pour HTTPS)

---

## 🔧 ÉTAPE 1 : PRÉPARER LE SERVEUR

### 1.1 Vérifier les versions installées

Connectez-vous à votre serveur AWS avec MobaXterm et exécutez :

```bash
# Vérifier PHP
php -v

# Vérifier Nginx
nginx -v

# Vérifier Composer
composer --version

# Vérifier MySQL (si installé)
mysql --version
```

### 1.2 Installer MySQL si nécessaire

```bash
# Sur Ubuntu/Debian
sudo apt update
sudo apt install mysql-server -y

# Sécuriser MySQL
sudo mysql_secure_installation
```

### 1.3 Créer la base de données

```bash
# Se connecter à MySQL
sudo mysql

# Dans MySQL, créer la base et l'utilisateur
CREATE DATABASE laravel_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'laravel_user'@'localhost' IDENTIFIED BY 'VotreMotDePasseSecurise123!';
GRANT ALL PRIVILEGES ON laravel_prod.* TO 'laravel_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 1.4 Installer les extensions PHP nécessaires

```bash
sudo apt install php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip -y

# Redémarrer PHP-FPM
sudo systemctl restart php8.2-fpm
```

---

## 📦 ÉTAPE 2 : TRANSFÉRER L'APPLICATION

### Option A : Via Git (RECOMMANDÉ)

**Sur votre machine locale :**

```powershell
# Initialiser Git si pas déjà fait
cd c:\Mes_Dossiers\PIXPAY\mon-projet-laravel
git init
git add .
git commit -m "Initial commit"

# Ajouter votre dépôt distant (GitHub, GitLab, etc.)
git remote add origin https://github.com/votre-compte/votre-repo.git
git push -u origin main
```

**Sur le serveur AWS :**

```bash
# Aller dans le dossier web
cd /var/www

# Cloner le dépôt
sudo git clone https://github.com/votre-compte/votre-repo.git mon-appli
sudo chown -R www-data:www-data /var/www/mon-appli
```

### Option B : Via MobaXterm (SFTP)

1. Dans MobaXterm, utilisez l'explorateur de fichiers à gauche
2. Naviguez vers `/var/www/`
3. Créez un dossier `mon-appli`
4. Glissez-déposez tous vos fichiers SAUF :
   - `node_modules/`
   - `vendor/`
   - `.env`
   - `storage/` (copier que la structure)

---

## ⚙️ ÉTAPE 3 : CONFIGURER LARAVEL SUR LE SERVEUR

```bash
# Aller dans le dossier de l'application
cd /var/www/mon-appli

# Installer les dépendances PHP
sudo composer install --optimize-autoloader --no-dev

# Copier le fichier .env
sudo cp .env.production .env

# Éditer .env avec vos vraies valeurs
sudo nano .env

# Générer la clé d'application
sudo php artisan key:generate

# Créer les liens symboliques pour le storage
sudo php artisan storage:link

# Exécuter les migrations
sudo php artisan migrate --force

# Optimiser Laravel pour la production
sudo php artisan config:cache
sudo php artisan route:cache
sudo php artisan view:cache

# Configurer les permissions
sudo chown -R www-data:www-data /var/www/mon-appli
sudo chmod -R 775 /var/www/mon-appli/storage
sudo chmod -R 775 /var/www/mon-appli/bootstrap/cache
```

---

## 🌐 ÉTAPE 4 : CONFIGURER NGINX

```bash
# Créer le fichier de configuration
sudo nano /etc/nginx/sites-available/mon-appli
```

**Copiez cette configuration :**

```nginx
server {
    listen 80;
    server_name votre-domaine.com www.votre-domaine.com;
    root /var/www/mon-appli/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Activer le site :**

```bash
# Créer le lien symbolique
sudo ln -s /etc/nginx/sites-available/mon-appli /etc/nginx/sites-enabled/

# Tester la configuration
sudo nginx -t

# Redémarrer Nginx
sudo systemctl restart nginx
```

---

## 🔒 ÉTAPE 5 : ACTIVER HTTPS (SSL)

```bash
# Installer Certbot
sudo apt install certbot python3-certbot-nginx -y

# Obtenir le certificat SSL
sudo certbot --nginx -d votre-domaine.com -d www.votre-domaine.com

# Le renouvellement automatique est configuré automatiquement
```

---

## ✅ VÉRIFICATIONS FINALES

1. Visitez : `http://votre-domaine.com`
2. Vérifiez que la redirection HTTPS fonctionne
3. Testez les fonctionnalités de votre application

---

## 🔄 MISES À JOUR FUTURES

```bash
cd /var/www/mon-appli

# Récupérer les derniers changements
sudo git pull origin main

# Mettre à jour les dépendances
sudo composer install --optimize-autoloader --no-dev

# Migrer la base de données
sudo php artisan migrate --force

# Vider et reconstruire les caches
sudo php artisan config:clear
sudo php artisan cache:clear
sudo php artisan config:cache
sudo php artisan route:cache
sudo php artisan view:cache

# Redémarrer les services
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

---

## 🆘 DÉPANNAGE

### Erreur 500
```bash
# Vérifier les logs
sudo tail -f /var/www/mon-appli/storage/logs/laravel.log
sudo tail -f /var/log/nginx/error.log
```

### Problèmes de permissions
```bash
sudo chown -R www-data:www-data /var/www/mon-appli
sudo chmod -R 775 /var/www/mon-appli/storage
sudo chmod -R 775 /var/www/mon-appli/bootstrap/cache
```

### Vider tous les caches
```bash
sudo php artisan optimize:clear
```

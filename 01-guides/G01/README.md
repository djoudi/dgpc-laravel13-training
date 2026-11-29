# G01 — Préparation du poste

## Architecture du poste
Le navigateur dialogue avec Laravel et Livewire. PHP exécute le code serveur; PostgreSQL conserve les données. Composer gère les dépendances PHP; NPM et Vite préparent les ressources du navigateur. Git conserve l’historique du code, pas les secrets ni les données.
```bash
php -v
composer --version
git --version
node -v
npm -v
psql --version
```
Identifier le rôle de chaque outil avant de lancer une installation.

## Préparer Ubuntu / WSL2
Prévoir 8 Go de RAM et 25 Go libres comme cible pédagogique. Sur Windows, activer WSL2 dans PowerShell administrateur, puis ouvrir Ubuntu. Conserver le projet dans le système de fichiers Linux (~/projects). Sur Ubuntu natif, ignorer la commande WSL.
```bash
wsl --install -d Ubuntu-24.04
# Ensuite, dans Ubuntu :
sudo apt update
sudo apt install git curl unzip ca-certificates
mkdir -p ~/projects
```
Redémarrer Windows si demandé. Vérifier avec wsl -l -v depuis PowerShell.

## PHP et extensions
Ubuntu 24.04 fournit PHP 8.3 par défaut. Pour PHP 8.4, utiliser une source approuvée par le formateur; le PPA ci-dessous est tiers et nécessite validation institutionnelle. Ne pas mélanger les versions CLI et FPM.
```bash
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.4-cli php8.4-pgsql php8.4-mbstring \
  php8.4-xml php8.4-curl php8.4-zip php8.4-intl
php8.4 -v
php -v
php -m
```
Si php pointe vers une autre version, vérifier update-alternatives --config php. Contrôler pdo_pgsql.

## Composer
Installer Composer 2 depuis la procédure officielle avec vérification SHA-384 de l’installateur. Ne pas exécuter Composer avec sudo dans le projet. Le fichier lock rend les installations reproductibles.
```bash
composer --version
composer diagnose
composer validate
# Dans un projet existant :
composer install
composer check-platform-reqs
composer audit
```
composer install utilise le lock existant; composer update recalcule les versions. Documentation : https://getcomposer.org/download/

## Git et GitHub
Configurer son identité. Chaque équipe possède un dépôt privé indépendant. Utiliser SSH ou HTTPS avec un gestionnaire de credentials. Ne jamais partager la clé privée.
```bash
git config --global user.name "Your Name"
git config --global user.email "you@example.org"
ssh-keygen -t ed25519 -C "you@example.org"
cat ~/.ssh/id_ed25519.pub
ssh -T git@github.com
```
Ajouter uniquement la clé publique à GitHub. Vérifier l’empreinte du serveur SSH avant acceptation. Le test SSH GitHub peut retourner le code 1 même après authentification réussie.

## Node.js, NPM et Vite
Installer une version LTS de Node compatible avec les exigences du projet via la procédure officielle nodejs.org ou un gestionnaire approuvé. NPM installe les packages; Vite compile les assets.
```bash
node -v
npm -v
# Dans le projet Laravel :
npm ci
npm run dev
# Dans un autre terminal, pour la livraison :
npm run build
```
npm ci nécessite package-lock.json; pour une première installation sans lock, utiliser npm install. Ne pas versionner node_modules.

## PostgreSQL 18
Utiliser le dépôt PGDG officiel si PostgreSQL 18 n’est pas disponible dans les dépôts Ubuntu. Le script fourni par le paquet postgresql-common configure ce dépôt; faire valider la source. Créer une base et un rôle dédiés, sans privilège superutilisateur.
```bash
sudo apt install postgresql-common
sudo /usr/share/postgresql-common/pgdg/apt.postgresql.org.sh
sudo apt update
sudo apt install postgresql-18
pg_lsclusters
sudo -u postgres createuser --pwprompt gestock_app
sudo -u postgres createdb -O gestock_app gestock
psql -h 127.0.0.1 -U gestock_app -d gestock -c "SELECT version();"
```
Ne pas ouvrir le port 5432 sur Internet. Si WSL sans systemd, démarrer le cluster avec pg_ctlcluster 18 main start (adapter le nom).

## Laravel 13 et Livewire 4
Créer le projet de démonstration. Le starter kit Livewire officiel est préférable pour les équipes car il fournit une base d’authentification; le projet minimal ci-dessous sert uniquement à vérifier les dépendances.
```bash
cd ~/projects
composer create-project laravel/laravel gestock "^13.0"
cd gestock
composer require livewire/livewire:"^4.0"
php artisan about
composer show livewire/livewire
npm install
npm run build
```
Vérifier les exigences de plateforme avec Composer. Pour le projet de groupe, utiliser le starter kit validé par le formateur plutôt que recréer l’authentification.

## Connexion Laravel à PostgreSQL
Modifier le fichier .env local. Remplacer le mot de passe par celui choisi à la création du rôle. Si le port du cluster diffère, adapter DB_PORT. Le fichier .env.example ne doit contenir aucun secret.
```bash
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gestock
DB_USERNAME=gestock_app
DB_PASSWORD="REPLACE_LOCALLY"
# Puis dans le terminal :
php artisan config:clear
php artisan migrate
php artisan migrate:status
```
Ne jamais exécuter migrate:fresh sur une base contenant des données utiles. En cas de refus, vérifier le rôle, le port et pg_hba.conf.

## Démarrage et contrôle final
Démarrer le serveur de développement dans un terminal et Vite dans un autre si nécessaire. Ouvrir http://127.0.0.1:8000. Le serveur Artisan ne convient pas à la production.
```bash
php artisan serve --host=127.0.0.1
# Autre terminal :
npm run dev
# Contrôles :
php artisan route:list
php artisan test
git status
composer check-platform-reqs
```
Une page accessible, des migrations réussies et les tests de base constituent la recette du poste. Les erreurs sont à corriger avant J1.

## Diagnostic et dépannage
Procéder par couche : système, PHP, dépendances, base de données, application, navigateur. Lire le message exact avant de modifier la configuration.
```bash
which php
php --ini
composer diagnose
pg_isready -h 127.0.0.1
php artisan config:clear
tail -n 50 storage/logs/laravel.log
```
Could not find driver : extension pdo_pgsql absente. Connection refused : cluster arrêté ou port incorrect. Vite manifest not found : lancer npm run build. Permission denied : vérifier le propriétaire, ne pas utiliser chmod 777.

## Recette et références
Chaque participant remet les versions, le résultat des migrations et une capture de la page locale, sans secret. Le formateur vérifie le starter kit et les versions avant distribution.
```bash
git --version
php -v
composer --version
node -v
psql --version
php artisan about
```
Références : https://laravel.com/docs/13.x ; https://livewire.laravel.com/docs/4.x ; https://www.postgresql.org/download/linux/ubuntu/ ; https://git-scm.com/doc ; https://nodejs.org/ ; https://learn.microsoft.com/windows/wsl/install
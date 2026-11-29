# G17 — Laravel Deployment

Modèles de configuration à adapter en staging. Ne pas exécuter aveuglément en production.

## Préparation Ubuntu
Ubuntu 24.04 fournit PHP 8.3 par défaut. Prévoir PHP 8.4 ou une version compatible avec composer.lock via une source approuvée. PostgreSQL 18 nécessite également une source adaptée. Vérifier les versions avant installation.
```php
php -v
psql --version
composer check-platform-reqs
```
Inventorier les versions, la RAM, le disque et les ports.

## Comptes et permissions
Séparer le compte de déploiement du compte www-data. Seuls storage et bootstrap/cache doivent être accessibles en écriture au processus web. Ne jamais utiliser chmod 777.
```php
sudo install -d -o deploy -g www-data /srv/gestock
```
Créer le compte deploy au préalable et protéger .env.

## Nginx et PHP-FPM
Servir exclusivement public/. Transmettre uniquement index.php à PHP-FPM. Adapter le socket à la version installée.
```php
sudo nginx -t
sudo systemctl reload nginx
```
Installer le modèle nginx.conf après adaptation du domaine.

## PostgreSQL et Redis
Utiliser un rôle applicatif sans superuser ni droits DDL ; réserver les migrations à un compte distinct. Redis doit rester privé et authentifié selon la topologie.
```php
DB_CONNECTION=pgsql
CACHE_STORE=redis
QUEUE_CONNECTION=redis
```
Vérifier la connectivité et les privilèges sans publier les ports.

## Build et configuration
Installer depuis les lockfiles. Compiler les assets avec Node LTS. Conserver APP_KEY entre les releases et protéger les secrets.
```php
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan optimize
```
Construire dans un répertoire de release non exposé.

## HTTPS et HAProxy
Utiliser un certificat valide. Si TLS est terminé au proxy, limiter les proxies de confiance aux adresses réelles et transmettre le protocole original.
```php
sudo nginx -t
curl -I https://gestock.example.org/up
```
Configurer le certificat et vérifier les redirections sans boucle.

## Workers et Scheduler
Supervisor maintient les workers actifs. Le timeout doit être inférieur à retry_after. Le scheduler tourne une fois par minute ; éviter les doublons sur plusieurs nœuds.
```php
php artisan queue:restart
php artisan schedule:list
```
Adapter supervisor.conf et scheduler.cron au serveur.

## Sauvegarde et restauration
Sauvegarder la base, les fichiers privés et les secrets séparément. Chiffrer les sauvegardes, définir rétention et tester la restauration sur une base isolée.
```php
pg_dump -Fc -f gestock.dump gestock
pg_restore --list gestock.dump
```
Utiliser backup.sh avec un compte autorisé et .pgpass protégé.

## Releases et migrations
Préparer une release avant bascule du lien current. Les migrations doivent rester compatibles avec les deux versions pour limiter les interruptions. Sinon prévoir une fenêtre de maintenance.
```php
php artisan migrate --pretend
php artisan migrate --force
```
Valider les migrations en staging et sauvegarder avant exécution.

## CI/CD et rollback
CI exécute les tests et produit un artefact approuvé. CD déploie avec une identité dédiée. Le rollback du code ne restaure pas automatiquement la base.
```php
readlink -f /srv/gestock/current
php artisan queue:restart
```
Documenter la release précédente et la compatibilité du schéma.

## Observabilité et diagnostic
Contrôler les journaux Nginx, PHP-FPM, Laravel et workers. Le endpoint /up ne prouve pas à lui seul la disponibilité de la base.
```php
journalctl -u php8.4-fpm -n 50
sudo supervisorctl status
```
Tester une lecture autorisée et un job non destructif.

## Recette de production
Vérifier TLS, secrets, droits, migrations, sauvegarde restaurable et tests métier. Un déploiement sans interruption exige une architecture et des migrations adaptées.
```php
php artisan about
curl -fsS https://gestock.example.org/up
```
Remplir checklist.md et obtenir une validation avant ouverture.
# G18 — Laravel Troubleshooting & Maintenance

Exécuter les commandes sur une VM autorisée. Les exemples sont non destructifs.

## Méthode de diagnostic
Définir le symptôme, le périmètre, la dernière modification et une hypothèse vérifiable. Collecter les preuves avant de modifier le système.
```php
date -Is
curl -sS -o /dev/null -w "%{http_code} %{time_total}\n" https://gestock.example.org/up
```
Noter heure, version, impact et identifiant de requête.

## Journaux Laravel
Corréler les exceptions avec les requêtes et la release. Ne jamais publier les secrets, les données personnelles ou les traces complètes.
```php
tail -n 50 storage/logs/laravel.log
php artisan about
```
Adapter le chemin au canal de journalisation configuré.

## Erreurs HTTP
403 : autorisation ; 404 : route ou ressource ; 419 : session ou CSRF ; 422 : validation ; 500 : exception ; 502/504 : upstream ; 503 : indisponibilité.
```php
php artisan route:list
curl -I https://gestock.example.org/up
```
Identifier la couche qui produit le statut avant correction.

## Nginx, HAProxy et FPM
Vérifier les sockets, les processus et les journaux. Un 502 peut indiquer un socket absent ou inaccessible. Ne pas augmenter les timeouts sans mesure.
```php
sudo nginx -t
sudo haproxy -c -f /etc/haproxy/haproxy.cfg
systemctl status php8.4-fpm
```
Adapter le nom du service à la version réellement installée.

## PostgreSQL
Distinguer réseau, authentification, privilèges, saturation et verrouillage. pg_isready ne valide pas les droits applicatifs.
```php
pg_isready -h 127.0.0.1 -p 5432
psql -d gestock -c "SELECT current_user, now();"
```
Utiliser le compte applicatif autorisé, sans exposer son mot de passe.

## Redis et queues
Contrôler le backend, les workers et les jobs échoués. Une relance peut reproduire un effet métier si le job est non idempotent.
```php
redis-cli ping
php artisan queue:failed
sudo supervisorctl status
```
Vérifier le résultat métier avant toute relance ciblée.

## Livewire et sessions
Examiner le statut des requêtes dans Network. Vérifier cookies, CSRF, domaine, proxy de confiance et autorisations. Ne pas désactiver CSRF.
```php
php artisan route:list --path=livewire
```
Reproduire avec un compte de test et un navigateur propre.

## Composer et Vite
Comparer les versions et les lockfiles. Construire en staging ; ne pas lancer composer update en production pour corriger une panne.
```php
composer check-platform-reqs
node -v
test -r public/build/manifest.json
```
Recompiler avec npm ci puis npm run build dans une release isolée.

## Permissions et stockage
Vérifier le propriétaire, les droits de traversée et la capacité disque. Ne pas utiliser chmod 777.
```php
df -h
df -i
namei -l storage/logs
```
Limiter les droits en écriture aux répertoires nécessaires.

## TLS et HTTPS
Vérifier le nom DNS, la chaîne et la validité du certificat. Examiner les redirections et les en-têtes transmis par le proxy.
```php
openssl s_client -connect gestock.example.org:443 \
 -servername gestock.example.org -verify_hostname gestock.example.org \
 -verify_return_error </dev/null
```
Ne pas contourner la validation TLS avec curl -k.

## Incident et RCA
Prioriser la restauration sûre, préserver les preuves, communiquer et documenter les causes techniques et organisationnelles.
```php
Incident -> Containment -> Recovery -> RCA
```
Attribuer un responsable et une échéance à chaque action corrective.

## Maintenance préventive
Planifier les mises à jour en staging, les tests de restauration, la rotation des logs et la surveillance des certificats.
```php
php artisan schedule:list
composer audit
```
Valider la recette métier et documenter la fenêtre de maintenance.
# G16 — Laravel Performance & Optimization

Exécuter `php benchmark.php`. Les autres laboratoires nécessitent PostgreSQL ou k6.

## Mesurer avant d’optimiser
Fixer une charge, un jeu de données et un environnement identiques. Mesurer p50, p95, erreurs, débit, CPU et mémoire. Comparer plusieurs répétitions après échauffement.
```php
php artisan about
```
Relever le contexte et remplir benchmark.csv.

## Eloquent et N+1
Une relation chargée dans une boucle peut provoquer N requêtes supplémentaires. Charger les relations nécessaires avec with ; limiter les colonnes sans omettre les clés de jointure.
```php
Stock::with(["product", "warehouse"])->paginate(25);
```
Comparer le nombre de requêtes pour 25 lignes avec et sans eager loading.

## Pagination et traitements par lots
paginate calcule le total ; simplePaginate évite ce comptage. cursorPaginate exige un ordre stable et unique. chunkById est utile pour traiter des lots sans charger toute la table.
```php
Stock::orderBy("id")->cursorPaginate(25);
```
Comparer pagination profonde et curseur sur un jeu identique.

## PostgreSQL : plans et index
EXPLAIN ANALYZE exécute réellement la requête. Utiliser BUFFERS pour observer les accès. Un index coûte en stockage et en écritures ; ne pas dupliquer un index existant.
```php
EXPLAIN (ANALYZE, BUFFERS)
SELECT * FROM stocks WHERE warehouse_id = 1;
```
Exécuter le laboratoire SQL isolé avant et après index.

## Cache et Redis
Mettre en cache les agrégats tolérant un retard. Inclure le périmètre autorisé dans la clé. Invalider après commit ; ne jamais utiliser un cache pour autoriser une sortie de stock.
```php
Cache::remember($scopedKey, 30, fn () => $query->count());
```
Comparer cache froid et chaud ; vérifier isolation des dépôts.

## Queues et Jobs
Déporter les exports et notifications. Un job peut être rejoué : le rendre idempotent. Déclencher après commit et superviser les workers.
```php
ExportStock::dispatch($userId)->afterCommit();
```
Prévoir timeout, retry_after, erreurs et autorisation à l’exécution.

## Livewire : trafic et rendu
Limiter les propriétés publiques et les données transférées. Utiliser debounce pour la recherche et pagination côté serveur. Charger les widgets coûteux à la demande.
```php
wire:model.live.debounce.400ms="search"
```
Mesurer le nombre de requêtes réseau pour une saisie identique.

## PHP OPcache
OPcache conserve le bytecode compilé. Mesurer via le SAPI PHP-FPM, distinct du CLI. Prévoir le rechargement des workers lors des déploiements.
```php
opcache.enable=1
opcache.validate_timestamps=1
```
Vérifier la configuration effective de PHP-FPM sans exposer phpinfo.

## Vite et frontend
Compiler les assets de production. Limiter les dépendances, images et scripts ; vérifier le poids transféré et les temps navigateur.
```php
npm ci
npm run build
```
Comparer les assets en mode développement et production.

## Telescope et Pulse
Telescope aide au diagnostic détaillé ; Pulse agrège des indicateurs. Restreindre leur accès, filtrer les données sensibles et maîtriser la rétention.
```php
composer show laravel/telescope
composer show laravel/pulse
```
Vérifier les outils installés avant toute activation.

## Tests de charge
Tester uniquement une cible autorisée et isolée. Distinguer latence, débit et taux d’erreur. Augmenter la charge progressivement ; arrêter si saturation.
```php
k6 run load-test.js
```
Relever p95 et erreurs ; ne pas confondre simulation et mesure.

## Recette performance GESTOCK
Conserver les invariants métier, les contrôles d’accès et les transactions. Documenter les gains et régressions avec des preuves.
```php
php artisan test
php benchmark.php
```
Valider les tests fonctionnels après chaque optimisation.
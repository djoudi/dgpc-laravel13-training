# G05 — Artisan CLI

## Découvrir Artisan
Artisan est le point d’entrée CLI de Laravel. Exécuter les commandes depuis la racine du projet, où se trouve le fichier artisan. La liste locale fait foi pour les options disponibles.
```bash
php artisan list
php artisan help migrate
php artisan about
```
Validation : Identifier les commandes disponibles et la version du framework.

## Générer les composants
Les générateurs créent des squelettes, pas une application métier complète. Relire les fichiers générés avant de les intégrer.
```bash
php artisan make:model Product -mf
php artisan make:controller ProductController
php artisan make:policy ProductPolicy --model=Product
```
Validation : Repérer le modèle, la migration, la factory et la policy.

## Migrations PostgreSQL
Une migration versionne le schéma. Configurer DB_CONNECTION=pgsql et une base de laboratoire dédiée. Vérifier la cible avant toute modification.
```bash
php artisan migrate:status
php artisan migrate --pretend
php artisan migrate
```
Validation : La migration doit créer la table attendue. Le mode pretend ne garantit pas la réussite réelle.

## Factories et seeders
Une factory génère des données fictives; un seeder orchestre leur insertion. Ne jamais injecter des données de test dans la production.
```bash
php artisan make:seeder ProductSeeder
php artisan db:seed --class=ProductSeeder
```
Validation : Vérifier le nombre de produits et les contraintes de la base.

## Tinker et Eloquent
Tinker est une console interactive PHP avec le contexte Laravel. Préférer les lectures sur une base réelle; les écritures prennent effet immédiatement.
```bash
php artisan tinker
App\Models\Product::count();
App\Models\Product::query()->limit(5)->get();
```
Validation : Comparer les résultats avec une requête SQL.

## Routes et Livewire
Lister les routes permet de vérifier URI, méthode et middleware. Le générateur Livewire nécessite le package installé.
```bash
php artisan route:list
php artisan route:list --path=products
php artisan make:livewire Products/Index
```
Validation : Contrôler les fichiers générés selon la configuration Livewire 4.

## Configuration et caches
En développement, vider les caches si une configuration ancienne persiste. En production, optimiser lors du déploiement contrôlé. Ne pas appeler env() hors des fichiers de configuration.
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
```
Validation : Vérifier les routes et la configuration après optimisation.

## Tests automatisés
Créer un test Feature pour vérifier les règles métier. Configurer une base de test isolée avant RefreshDatabase.
```bash
php artisan make:test StockMovementTest
php artisan test --filter=StockMovementTest
```
Validation : Un test doit vérifier un résultat métier, pas seulement un statut HTTP.

## Commandes personnalisées
Une commande possède une signature, une description et une méthode handle. Utiliser des codes de sortie explicites. Le fichier fourni est une commande de lecture seule.
```bash
php artisan make:command CheckLowStock
php artisan stock:check --limit=20
```
Validation : Afficher les produits sous le seuil, sans modifier les quantités.

## Planification et files
Le scheduler déclenche des tâches périodiques; les workers traitent les jobs en file. Ils répondent à deux besoins différents.
```bash
php artisan schedule:list
php artisan schedule:run
php artisan queue:work --tries=3
```
Validation : En production, superviser le worker et configurer le cron du scheduler.

## Maintenance et livraison
Mettre en maintenance seulement pendant une fenêtre autorisée. Sauvegarder avant migration. --force contourne la confirmation, pas les risques.
```bash
php artisan down
php artisan migrate --force
php artisan optimize
php artisan up
```
Validation : Vérifier la santé de l’application; redémarrer les workers si utilisés.

## Diagnostic et sécurité
En cas d’erreur, vérifier PHP, dépendances, environnement et journaux. Ne jamais partager .env ni les secrets des logs. migrate:fresh supprime toutes les tables de la connexion ciblée.
```bash
php -v
composer check-platform-reqs
php artisan migrate:status
tail -n 50 storage/logs/laravel.log
```
Validation : Identifier la cause avant de relancer une commande destructive.

## Prérequis de la commande
Product avec sku, name, quantity, min_quantity; copier dans app/Console/Commands. Modèle de stock mono-entrepôt simplifié.

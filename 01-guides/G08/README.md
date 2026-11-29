# G08 — PostgreSQL 18 & Laravel 13

PostgreSQL 18 et Laravel 13. Utiliser une base de laboratoire dédiée.

## Connexion PostgreSQL
Utiliser une base dédiée par équipe et un rôle non superutilisateur. Le pilote PHP pdo_pgsql est nécessaire. Ne jamais versionner .env.
```php
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gestock
DB_USERNAME=gestock_app
```
Vérifier php -m puis php artisan db:show. Ajouter le mot de passe localement.

## Configuration et schémas
Le search_path détermine la résolution des noms non qualifiés. Utiliser public dans le laboratoire ; en production, limiter CREATE et séparer les rôles de migration et d’exécution.
```php
SELECT current_database(), current_user;
SHOW search_path;
```
Comparer les résultats dans psql et Laravel.

## Modèle relationnel
Un produit existe dans plusieurs dépôts. stocks représente le solde par couple produit/dépôt ; stock_movements conserve les mouvements. Le laboratoire utilise des quantités entières.
```php
products 1:N stocks N:1 warehouses
stocks 1:N stock_movements
```
Identifier les clés et les cardinalités. Les lots et séries seront ajoutés par équipe.

## Migrations
Une migration versionne la structure. Créer les tables parentes avant les tables enfants ; down() inverse cet ordre. Ne pas modifier une migration déjà partagée.
```php
php artisan make:migration create_stocks_table
php artisan migrate:status
php artisan migrate
```
Examiner le SQL généré avec migrate --pretend sur une base de test.

## Contraintes et index
La base doit refuser les quantités négatives, les références invalides et les doublons de couple. PostgreSQL ne crée pas automatiquement un index sur chaque clé étrangère.
```php
UNIQUE (product_id, warehouse_id)
CHECK (quantity >= 0)
CHECK (movement_qty > 0)
```
Tester les violations dans une transaction annulée.

## Query Builder et SQL
Les paramètres liés protègent les valeurs contre les injections. Les noms de colonnes dynamiques doivent être sélectionnés dans une liste autorisée.
```php
DB::table("stocks")->where("product_id", $id)->get();
DB::select("select * from stocks where id = ?", [$id]);
```
Afficher les soldes par dépôt sans concaténer les entrées utilisateur.

## Transactions
Le solde et le journal doivent être modifiés ensemble. Une exception dans DB::transaction déclenche le rollback. Ne pas envoyer de notification externe avant le commit.
```php
DB::transaction(function () {
    // verrouiller, vérifier, modifier, journaliser
});
```
Provoquer une exception après modification et vérifier le rollback.

## Verrouillage et concurrence
SELECT FOR UPDATE verrouille une ligne existante jusqu’à la fin de la transaction. Lire le solde après acquisition du verrou. Pour plusieurs lignes, imposer un ordre stable.
```php
DB::table("stocks")->where("id", $id)
    ->lockForUpdate()->first();
```
Deux sessions tentent de retirer 80 puis 30 sur un stock de 100.

## Idempotence et traçabilité
Une référence de requête unique empêche un double enregistrement. Un doublon doit annuler toute la transaction ; une nouvelle tentative ne doit pas être traitée comme un nouveau mouvement.
```php
UNIQUE (request_id)
-- conserver le mouvement et son auteur
```
Rejouer la même référence et vérifier que le solde ne change pas.

## Seeders et données de test
Les seeders alimentent une base de démonstration. Utiliser des données fictives. migrate:fresh détruit toutes les tables de la connexion ciblée : uniquement sur base jetable.
```php
php artisan make:seeder StockDemoSeeder
php artisan db:seed --class=StockDemoSeeder
```
Préparer un produit, un dépôt et un stock initial nul.

## Performance et sécurité
EXPLAIN analyse le plan ; EXPLAIN ANALYZE exécute réellement la requête. Indexer selon les filtres mesurés. Utiliser TLS si la connexion traverse un réseau non fiable.
```php
EXPLAIN SELECT * FROM stocks WHERE product_id = 1;
-- DB_SSLMODE=verify-full si CA configurée
```
Comparer le plan et contrôler les droits du rôle applicatif.

## Recette et exploitation
Tester sur PostgreSQL, pas uniquement SQLite. Prévoir sauvegarde et restauration sur base séparée. Les tests de concurrence exigent deux connexions indépendantes.
```php
pg_dump -Fc gestock > gestock.dump
pg_restore --list gestock.dump
```
Vérifier intégrité, rollback, concurrence et restauration avant livraison.
## Laboratoire de concurrence
Sur une base vide dédiée : `psql -v ON_ERROR_STOP=1 -d gestock_lab -f schema-lab.sql`. Le solde initial est 100.
Session A : `BEGIN; SELECT post_stock(1,-80,'out-a');`
Session B : `SELECT post_stock(1,-30,'out-b');` (attend).
Session A : `COMMIT;` B doit échouer. Vérifier `SELECT * FROM stocks;` (20) et `SELECT * FROM stock_movements;` (deux lignes). Rejouer `SELECT post_stock(1,-80,'out-a');` doit échouer sans modifier le solde. Pour isoler le test de doublon, rejouer `SELECT post_stock(1,100,'initial');`.
StockPosting.php est une alternative Laravel à la fonction SQL, pas une deuxième étape du même mouvement. Autoriser l'utilisateur avant l'appel. Le schéma pédagogique ne gère pas encore les auteurs, lots, documents multi-lignes ni annulations. Ne pas utiliser en production. Les exemples de contraintes du guide sont conceptuels : le laboratoire emploie delta signé plutôt que movement_qty.

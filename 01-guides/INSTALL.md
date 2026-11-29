# Installation du laboratoire
1. Utiliser un projet Laravel avec Action G13 et schéma G08. Créer une base jetable gestock_test, avec un utilisateur dédié sans accès production.
2. Configurer .env.testing et supprimer les overrides SQLite de phpunit.xml. Exécuter php artisan config:clear. Appliquer le SQL G08 à la base dédiée ou créer des migrations équivalentes (pas les deux).
3. Copier tests/Feature/StockPostingTest.php. Exécuter php artisan test --filter=StockPostingTest. Ce test utilise des transactions imbriquées, pas des connexions concurrentes.
4. Le workflow CI suppose que les migrations G08 existent déjà dans le projet. Adapter les versions PHP et Node au lockfile ; ajouter npm ci et npm run build si les tests de vues nécessitent Vite. Ne pas utiliser les identifiants CI en production.
5. Pour la concurrence, utiliser deux sessions PostgreSQL sur un stock de 100 déjà commité. Session A: BEGIN; SELECT post_stock(1,-80,'test-a'); Session B: SELECT post_stock(1,-30,'test-b'); A: COMMIT; B doit échouer. Vérifier le solde 20 et une seule nouvelle écriture. Utiliser une base fraîche et les identifiants réels. Ce scénario teste la fonction G08, pas l'Action G13.

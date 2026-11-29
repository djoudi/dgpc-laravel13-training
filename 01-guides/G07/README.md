# G07 — Laravel 13 Architecture

Projet Laravel 13 requis pour les fragments Laravel. Exécuter `php architecture-lab.php` pour le laboratoire autonome.

## Architecture MVC
MVC sépare la représentation des données, la présentation et la coordination HTTP. Livewire ajoute des composants interactifs côté serveur ; il ne remplace pas les règles métier.
```php
Route → Controller / Livewire → Action → Eloquent → PostgreSQL
```
Identifier les responsabilités de chaque couche dans une sortie de stock.

## Cycle de vie HTTP
public/index.php charge Composer et bootstrap/app.php. Laravel initialise le conteneur, traverse les middleware, résout la route puis produit une réponse. Les requêtes Livewire suivent également le pipeline HTTP.
```php
public/index.php → bootstrap/app.php
→ Middleware → Route → Handler → Response
```
Suivre une requête GET /products avec route:list.

## Routing et middleware
Une route associe méthode HTTP, URI et gestionnaire. Le middleware auth vérifie la session ; une policy vérifie le droit sur la ressource. Ne jamais confondre authentification et autorisation.
```php
Route::get("/products", ProductController::class)
    ->middleware("auth")->name("products.index");
```
Vérifier le refus pour un visiteur non authentifié.

## Configuration et environnement
Les secrets restent dans .env, jamais dans Git. Lire config() dans le code ; réserver env() aux fichiers de configuration. Après modification locale, vider le cache de configuration.
```php
config("database.default");
// Terminal : php artisan config:clear
```
Comparer .env.example et .env sans afficher les secrets.

## Service Container
Le conteneur résout les dépendances concrètes par réflexion. Un contrat interface exige une association explicite. Injecter les collaborateurs plutôt que les construire dans chaque méthode.
```php
public function __construct(
    private StockReader $reader
) {}
```
Remplacer StockReader par une implémentation mémoire.

## Service Providers
register() déclare les bindings ; boot() intervient après l’enregistrement des providers. Les providers applicatifs sont déclarés dans bootstrap/providers.php.
```php
public function register(): void {
    $this->app->bind(StockReader::class, DbStockReader::class);
}
```
Ajouter le binding dans AppServiceProvider ; tester sa résolution.

## Controllers et validation
Un contrôleur coordonne la requête. Un Form Request valide les entrées et peut autoriser l’action. La validation de format ne remplace pas les invariants métier.
```php
 $data = $request->validated();
 $action->execute($data["product_id"], $data["quantity"]);
```
Refuser une quantité nulle et une ressource non autorisée.

## Models et persistance
Eloquent mappe les tables et relations. Les contraintes PostgreSQL restent indispensables. Éviter les requêtes dans les vues ; charger les relations nécessaires.
```php
Product::query()->with("category")
    ->orderBy("name")->paginate(20);
```
Comparer le nombre de requêtes avec et sans eager loading.

## Actions et services métier
Une action représente un cas d’usage. Une sortie de stock doit verrouiller la ligne, vérifier le solde, enregistrer le mouvement et modifier le solde dans une transaction.
```php
DB::transaction(function () {
    // lockForUpdate → validate → movement → balance
});
```
Expliquer pourquoi la validation seule ne protège pas la concurrence.

## Livewire 4 et Blade
Le composant gère l’état de présentation et les interactions. Les propriétés publiques sont des entrées non fiables. Valider et autoriser chaque action sensible côté serveur.
```php
public function save(WithdrawStock $action): void {
    // validate + authorize + execute
}
```
Réutiliser la même action métier depuis HTTP et Livewire.

## Organisation modulaire
Commencer avec les conventions Laravel : Models, Actions, Policies, Livewire et Http. Ajouter des modules par domaine seulement si la complexité le justifie. Éviter un repository générique sans besoin réel.
```php
app/Actions/Stock/WithdrawStock.php
app/Models/Stock.php
app/Policies/StockPolicy.php
```
Définir les frontières Catalogue, Stock et Administration.

## Tests et diagnostic
Tester les invariants indépendamment de l’interface, puis les permissions et la persistance. Les tests de concurrence nécessitent PostgreSQL et des connexions distinctes.
```php
php artisan route:list
php artisan test
php artisan about
```
Vérifier refus de sortie excessive et absence de modification.
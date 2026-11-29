# G11 — Livewire 4

Laravel 13, Livewire 4, G08 et G09 requis. Voir INSTALL.md pour le laboratoire.

## Architecture et cycle de vie
Livewire hydrate les propriétés publiques lors des requêtes suivantes. mount initialise le composant ; render produit la vue. Ne pas effectuer des écritures dans render.
```php
public function mount(): void {}
public function render() {
    return view("livewire.stock-browser");
}
```
Tracer une requête initiale puis une recherche.

## Formats de composants
Livewire 4 propose des composants single-file, multi-file et class-based. Le laboratoire utilise une classe PHP et une vue Blade séparées.
```php
app/Livewire/StockBrowser.php
resources/views/livewire/stock-browser.blade.php
```
Insérer <livewire:stock-browser /> dans une page protégée.

## Properties et actions
Les propriétés publiques sont des entrées non fiables. Les actions publiques peuvent être invoquées par le client ; contrôler chaque opération.
```php
public string $search = "";
public function updatedSearch(): void {
    $this->resetPage();
}
```
Vérifier le retour à la première page après recherche.

## Data binding
wire:model synchronise la valeur lors d’une action ; live déclenche des mises à jour pendant la saisie. Limiter la fréquence des recherches.
```php
<input wire:model.live.debounce.300ms="search">
```
Observer les requêtes réseau pendant la saisie.

## Validation et Form Objects
Valider côté serveur avant toute écriture. Un Form Object regroupe les champs et règles ; une policy contrôle les droits.
```php
$data = $this->validate([
    "sku" => "required|string|max:64",
]);
```
Tester un SKU vide et un SKU trop long.

## CRUD et autorisation
Utiliser une policy et une contrainte unique en base. Le CRUD produit ne doit jamais modifier directement le solde de stock.
```php
Gate::authorize("create", Product::class);
Product::create($data);
```
Préparer un formulaire produit ; tester un utilisateur non autorisé.

## Recherche et pagination
WithPagination permet de paginer les résultats. Charger les relations nécessaires avec with et limiter la taille des pages.
```php
Stock::with(["product", "warehouse"])
    ->orderBy("id")->paginate(20);
```
Comparer les requêtes avec et sans eager loading.

## Events et communication
dispatch permet de notifier un autre composant. Un événement client ne constitue jamais une preuve d’autorisation.
```php
$this->dispatch("stock-updated");
```
Rafraîchir un KPI après une opération métier validée.

## Loading et formulaires modaux
Afficher un état de chargement et désactiver le bouton pendant la requête. Cela ne remplace pas une protection serveur contre les doublons.
```php
<button wire:loading.attr="disabled">
    Enregistrer
</button>
```
Tester clavier, focus et double clic.

## File upload
WithFileUploads permet les fichiers temporaires. Valider taille et type, autoriser et stocker les documents sensibles sur un disque privé.
```php
use WithFileUploads;
$this->validate(["photo" => "image|max:2048"]);
```
Tester un fichier trop volumineux sans le conserver.

## Sécurité et transactions
Vérifier les permissions sur chaque action et déléguer les mouvements à un service transactionnel. Ne jamais faire confiance aux identifiants transmis.
```php
Gate::authorize("withdraw", $stock);
// Appeler ensuite le service métier G08.
```
Tester un identifiant manipulé et une sortie excessive.

## Tests et performance
Tester les composants avec Livewire::test. Limiter les propriétés publiques, paginer et éviter les requêtes répétées.
```php
Livewire::test(StockBrowser::class)
    ->set("search", "P001")
    ->assertSee("P001");
```
Exécuter les tests avec des fixtures PostgreSQL dédiées.
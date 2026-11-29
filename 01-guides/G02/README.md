# G02 — PHP moderne & POO

PHP 8.4 recommandé. Exécuter `php stock.php`.

## Typage strict
Déclarer les types aux frontières du domaine. strict_types agit sur les appels scalaires effectués depuis le fichier appelant.
```php
declare(strict_types=1);
function available(int $qty): bool { return $qty > 0; }
```
Tester available(5) puis available("5") dans un fichier strict.

## Classes et objets
Une classe définit un comportement et un état. Un objet est une instance. Le constructeur initialise les invariants.
```php
final class Product {
    public function __construct(public readonly string $sku) {}
}
$product = new Product("P001");
```
Créer deux produits avec des SKU différents.

## Encapsulation
Protéger la quantité par une propriété privée. Toute modification passe par une méthode contrôlée.
```php
private int $quantity = 0;
public function quantity(): int { return $this->quantity; }
```
Interdire les sorties supérieures au stock disponible.

## Interfaces et polymorphisme
Une interface décrit un contrat. Plusieurs implémentations peuvent être substituées sans changer le consommateur.
```php
interface StockReader {
    public function quantity(string $sku): int;
}
```
Créer un lecteur mémoire puis un lecteur PostgreSQL.

## Héritage et composition
Une classe abstraite peut partager du comportement. Préférer la composition lorsque les objets ne partagent pas une relation de type.
```php
abstract class Movement {
    abstract public function delta(): int;
}
```
Comparer une entrée et une sortie sans dupliquer les validations.

## Enums et traits
Une enum limite les valeurs possibles. Un trait partage une implémentation, mais ne constitue pas un contrat.
```php
enum MovementType: string {
    case IN = "in";
    case OUT = "out";
}
```
Utiliser MovementType::OUT au lieu d’une chaîne libre.

## Namespaces et PSR-4
Les namespaces évitent les collisions. Composer associe les préfixes aux répertoires ; App\ correspond généralement à app/ dans Laravel.
```php
namespace App\Services;
use App\Models\Product;
```
Placer StockService dans app/Services/StockService.php.

## Exceptions
Une exception métier signale une opération impossible. Ne pas masquer les erreurs inattendues.
```php
if ($requested > $available) {
    throw new DomainException("Stock insuffisant");
}
```
Vérifier que la quantité reste inchangée après un refus.

## Injection de dépendances
Recevoir les collaborateurs dans le constructeur facilite les tests. Laravel peut résoudre les classes concrètes ; une interface nécessite un binding.
```php
public function __construct(
    private StockReader $reader
) {}
```
Remplacer le lecteur réel par un double de test.

## SOLID et architecture
Séparer validation, persistance et logique métier. Dépendre de contrats utiles, sans multiplier les abstractions inutiles.
```php
// Controller / Livewire -> StockService -> Repository
```
Identifier les responsabilités dans une sortie de stock.

## PHP et Laravel
Eloquent représente les données persistées. Un service métier orchestre les règles et les transactions. Une propriété privée PHP ne protège pas contre les accès concurrents.
```php
DB::transaction(function () {
    // Lire avec lockForUpdate(), valider, enregistrer.
});
```
Expliquer pourquoi deux sorties concurrentes exigent un verrou.

## Tests et diagnostic
Tester les invariants, les cas limites et les exceptions. Les assertions du laboratoire utilisent des vérifications explicites.
```php
php -l stock.php
php stock.php
```
Vérifier entrée 100, sortie 30, refus de sortie 71.
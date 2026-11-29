# G13 — Business Logic & Design Patterns

Exécuter `php tests/domain-test.php`. Intégrer l’action au projet G08 après autorisation et validation.

## Séparation des responsabilités
Livewire collecte les entrées et affiche le résultat. Une Action orchestre un cas d’utilisation. Le domaine protège les invariants ; PostgreSQL assure la cohérence concurrente.
```php
Livewire -> PostMovement -> DB transaction
```
Identifier les responsabilités d’une sortie.

## SOLID
SRP : une raison de changer. OCP : ajouter une stratégie sans modifier les autres. LSP : respecter les contrats. ISP : interfaces ciblées. DIP : dépendre des abstractions utiles.
```php
interface StockReader {
 public function quantity(int $id): int;
}
```
Éviter un service universel et les interfaces sans utilité.

## DTO et validation
Un DTO typé transporte les données validées. Il ne remplace ni la validation HTTP ni les autorisations. Les quantités du laboratoire sont entières.
```php
final readonly class MovementData {
 public function __construct(public int $quantity) {}
}
```
Refuser zéro et les quantités négatives.

## Action et Service Layer
Une Action représente un cas d’utilisation. Un service partage un comportement métier. Ne pas disperser les règles entre les composants.
```php
app(Actions\Stock\PostMovement::class)->execute($data);
```
Réutiliser le même cas depuis Livewire et une commande.

## Repository et injection
Eloquent suffit souvent. Introduire un repository si un contrat de persistance apporte une valeur réelle. Le conteneur résout les dépendances concrètes.
```php
public function __construct(private StockReader $reader) {}
```
Remplacer le lecteur par un double de test.

## Strategy et exceptions
Une stratégie encapsule une règle variable : FEFO pour lots médicaux, contrôle de série pour équipements. Une exception métier exprime un refus attendu.
```php
throw new DomainException("Stock insuffisant");
```
Distinguer erreur métier et panne SQL.

## State Machine
Brouillon -> validé ou annulé. Une écriture validée est immuable ; une correction crée un mouvement inverse. Le schéma G08 ne stocke que les mouvements validés.
```php
draft -> posted
draft -> cancelled
posted -> reversal (nouveau document)
```
Refuser la modification directe d’un mouvement validé.

## Transactions et concurrence
Verrouiller la ligne de stock existante avant de lire son solde. Pour plusieurs lignes, adopter un ordre de verrouillage stable. Toute écriture doit suivre le même protocole.
```php
DB::transaction(function () {
 // lockForUpdate(), contrôle, écriture, journal
}, 3);
```
Tester deux sorties concurrentes de 80 et 30 sur 100.

## Idempotence
Un identifiant de requête unique empêche un double enregistrement. Comparer aussi le contenu de la demande ; une clé réutilisée avec un autre contenu est un conflit.
```php
UNIQUE (request_id)
// Même clé + même contenu : rejouer le résultat.
```
Tester un double clic puis une clé avec quantité différente.

## Events et audit
Enregistrer le mouvement dans la transaction. Déclencher les notifications après commit ; pour livraison fiable utiliser une outbox. Le journal G08 ne constitue pas un audit complet des utilisateurs.
```php
DB::afterCommit(fn () => /* notification */ null);
```
Expliquer pourquoi un email avant commit est dangereux.

## Tests métier
Tester les invariants sans framework puis les transactions sur PostgreSQL réel. SQLite ne reproduit pas le verrouillage PostgreSQL.
```php
php tests/domain-test.php
```
Vérifier entrée, sortie et refus ; idempotence en intégration.

## Intégration GESTOCK
Les exemples ciblent le modèle simplifié G08 : stocks et stock_movements. Le futur modèle documentaire ajoutera acteur, lignes, états et contrepassation.
```php
Livewire -> Policy -> Action -> Eloquent/DB
```
Préparer une recette par groupe sans modifier les règles communes.
## Limites et intégration
Le test autonome vérifie une fonction de calcul, pas l’action Laravel. Copier l’action dans app/Actions/Stock, autoriser l’utilisateur et valider l’UUID avant appel. Le retour est l’identifiant du mouvement. Une collision concurrente de clé sur deux stocks différents peut produire SQLSTATE 23505 : la transaction est annulée ; traduire ce conflit à la frontière applicative. Le modèle suppose des quantités entières et des lignes de stock préexistantes. Les états documentaires, l’audit utilisateur et les notifications ne sont pas implémentés. Tester sur PostgreSQL avant usage.

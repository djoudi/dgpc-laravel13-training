# G20 — Gestion de projet Laravel

Utiliser les modèles CSV et Markdown joints.

## Cadrage et périmètre
Identifier les acteurs, les besoins et les contraintes. Le MVP commun prime sur les extensions. Les données sont fictives.
```php
Livrable : fiche projet + périmètre IN/OUT
```
Valider le périmètre avec le formateur avant de coder.

## Agile et organisation
Utiliser des cycles quotidiens courts, inspirés de Scrum, sans prétendre appliquer Scrum intégralement.
```php
Chaque jour : planifier, réaliser, démontrer, ajuster.
```
Limiter le travail en cours à deux tâches par équipe.

## User stories
Décrire le besoin du point de vue utilisateur et préciser des critères vérifiables.
```php
En tant que gestionnaire, je prépare une sortie.
Étant donné 10 unités, une sortie de 11 est refusée.
```
Ajouter un scénario autorisé et un scénario interdit.

## Product backlog
Prioriser Must, Should, Could. Estimer en heures de travail restantes et identifier les dépendances.
```php
P0 : articles, dépôts, mouvements, droits, tests.
P1 : inventaire, tableau de bord, extension.
```
Ne pas commencer FEFO avant le moteur de stock.

## Planification sur cinq jours
J1 environnement et cadrage ; J2 CRUD ; J3 moteur ; J4 sécurité et extension ; J5 recette et démonstration.
```php
30 h = 5 × 6 h ; théorie 6 h, pratique 24 h.
```
Réserver la dernière heure du J5 aux démonstrations.

## Rôles et responsabilités
Un référent métier, un référent technique et un référent qualité ; cumuler les rôles si nécessaire. Tous contribuent au code.
```php
Chaque issue : responsable, relecteur, critères.
```
Faire tourner les responsabilités chaque jour.

## GitHub Projects et Issues
Créer un tableau Todo, In progress, Review, Done. Relier chaque pull request à une issue.
```php
Issue #12 -> feature/12-stock-issue -> PR
```
Ne jamais déposer de secrets ni de données réelles.

## Git et revue de code
Branches courtes, commits ciblés, revue par un pair, tests CI avant fusion. Protéger main selon les options disponibles.
```php
git switch -c feature/12-stock-issue
git push -u origin feature/12-stock-issue
```
Vérifier transactions, droits et tests avant fusion.

## Definition of Done
Une fonctionnalité est terminée si les critères sont vérifiés, les tests passent, la revue est approuvée et la documentation est à jour.
```php
DoD : critères + tests + revue + documentation
```
Une interface seule ne constitue pas une fonctionnalité terminée.

## Gestion des risques
Suivre probabilité, impact, responsable, action et échéance. Réduire le périmètre avant de sacrifier la sécurité.
```php
R01 : retard moteur -> priorité au socle commun.
```
Prévoir une démonstration locale si le réseau est indisponible.

## Recette et documentation
Documenter installation, configuration, ERD, règles, comptes fictifs et limites. Tester les cas positifs et négatifs.
```php
BR-03 : sortie 11 sur stock 10 -> refus, solde 10.
```
Conserver preuve de test et résultat réel.

## Soutenance et évaluation
Évaluer fonctionnement, intégrité, sécurité, tests, collaboration et documentation. Chaque groupe démontre un scénario métier.
```php
20 points : 5 + 4 + 3 + 3 + 2 + 2 + 1.
```
Ne pas attribuer de points à une fonctionnalité non démontrée.
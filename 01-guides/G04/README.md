# G04 — Composer

## Comprendre Composer
Composer résout et installe les dépendances PHP. Packagist est le registre public par défaut ; Composer est le client. Une dépendance transitive est une bibliothèque requise par une autre bibliothèque.
```bash
composer --version
composer diagnose
```
Vérifier le poste avant de modifier un projet.

ما وظيفة Composer؟ إدارة مكتبات PHP وليس تشغيل التطبيق.

## Anatomie du projet
composer.json déclare les contraintes, scripts et règles de chargement. composer.lock enregistre les versions résolues. vendor/ contient les fichiers installés. Dans une application Laravel, versionner les deux fichiers Composer, mais pas vendor/.
```bash
composer validate --strict
composer show --direct
composer show --tree
```
Lire les dépendances directes puis leur arbre.

ملف القفل يضمن تثبيت نفس الإصدارات لدى أعضاء الفريق.

## Install ou update ?
Install utilise le verrou existant ; sans verrou, il résout les versions et crée le verrou. Update recalcule les versions autorisées et modifie le verrou. Require modifie les contraintes puis résout les dépendances concernées.
```bash
composer install
composer update livewire/livewire --with-all-dependencies --dry-run
```
Examiner le plan avant une mise à jour ciblée ; ne pas lancer une mise à jour globale en production.

عند استنساخ مشروع موجود نستعمل install وليس update.

## Semantic Versioning
Une version MAJOR.MINOR.PATCH indique normalement rupture, fonctionnalité compatible, correction. ^4.0 accepte >=4.0 et <5.0 ; ~4.1.2 accepte >=4.1.2 et <4.2.0. Pour les versions 0.x, le caret est plus restrictif.
```bash
composer show livewire/livewire
composer outdated --direct
```
Comparer version installée et version disponible sans modifier le projet.

قيود الإصدارات تحدد مجال التحديث المسموح.

## Créer le projet Laravel
Sur un poste préparé, créer un projet de laboratoire distinct. Vérifier les exigences PHP et extensions du projet réellement résolu. Configurer PostgreSQL dans .env et ne jamais publier les secrets.
```bash
composer create-project laravel/laravel gestock "^13.0"
cd gestock
composer require livewire/livewire:^4.0
composer check-platform-reqs
```
Vérifier les versions avec composer show et php artisan about.

إنشاء المشروع وتثبيت Livewire ثم التحقق من التوافق.

## Autoloading PSR-4
PSR-4 associe un préfixe de namespace à un répertoire. Dans Laravel, App\ correspond généralement à app/. La classe App\Services\StockService se trouve dans app/Services/StockService.php. Respecter la casse sous Linux.
```bash
composer dump-autoload
php artisan tinker
```
Dans Tinker, vérifier class_exists(App\Services\StockService::class) après création de la classe.

التحميل التلقائي يربط اسم الكلاس بمساره دون require يدوي.

## Dépendances de développement
require contient les bibliothèques nécessaires à l’exécution. require-dev contient les outils de développement et de test. Ne pas déplacer une bibliothèque utilisée en production vers require-dev.
```bash
composer show --direct
composer install --no-dev --dry-run
```
Comparer le plan de production avec celui du poste de développement.

أدوات الاختبار ليست بالضرورة مطلوبة في الإنتاج.

## Scripts et plugins
Les scripts Composer automatisent des tâches ; les plugins peuvent exécuter du code. Lire les scripts et allow-plugins avant installation d’un projet inconnu. Ne pas autoriser tous les plugins sans examen.
```bash
composer run-script --list
composer config --list
```
Examiner localement la configuration ; ne pas publier de sortie contenant des secrets.

راجع السكربتات والإضافات قبل تشغيل مشروع غير موثوق.

## Diagnostiquer les conflits
Un conflit peut provenir de PHP, d’une extension ou de contraintes incompatibles. Lire la chaîne de dépendances ; identifier le paquet bloquant avant de modifier une contrainte.
```bash
composer why livewire/livewire
composer prohibits livewire/livewire 4.0.0
composer check-platform-reqs
```
Ne pas contourner les exigences avec --ignore-platform-reqs.

حدد سبب التعارض قبل تغيير الإصدارات.

## Sécurité des dépendances
Audit signale les avis connus et, selon la version Composer, les paquets abandonnés. Examiner les résultats, préparer une correction ciblée et exécuter les tests. Un audit sans alerte ne garantit pas l’absence de vulnérabilité.
```bash
composer audit
composer outdated --direct
composer validate --strict
```
Consigner les résultats et traiter les alertes avant livraison.

التدقيق الأمني خطوة ضرورية لكنه ليس ضمانا مطلقا.

## Collaboration et livraison
Modifier les dépendances dans une branche dédiée. Examiner le diff des deux fichiers Composer, tester, puis soumettre une Pull Request. En production, installer depuis le verrou validé avec un compte non privilégié.
```bash
git diff -- composer.json composer.lock
php artisan test
composer install --no-dev --optimize-autoloader
composer check-platform-reqs --no-dev
```
Exécuter les tests avant le build sans dépendances de développement ; prévoir sauvegarde et rollback.

راجع ملف القفل مع الفريق قبل الدمج والنشر.

## Recette et dépannage
Si vendor manque, utiliser install. Si une extension manque, corriger le PHP CLI réellement utilisé. Si le verrou est incohérent, revenir au commit cohérent ou résoudre volontairement les dépendances sur une branche.
```bash
php --ini
php -m
composer diagnose
composer validate --strict
```
Références : https://getcomposer.org/doc/ ; https://packagist.org/ ; https://laravel.com/docs ; https://livewire.laravel.com/docs

لا تحذف ملف القفل عشوائيا عند حدوث مشكلة.
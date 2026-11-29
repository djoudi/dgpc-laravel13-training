# G06 — Node.js, NPM & Vite

## Architecture frontend
Node.js exécute les outils de compilation hors du navigateur. NPM installe les dépendances JavaScript. Vite transforme les sources CSS et JS en ressources servies au navigateur. PHP et PostgreSQL restent responsables du traitement métier et des données.
```text
node -v
npm -v
```
Node → NPM → Vite → navigateur. Le serveur Vite ne remplace pas Laravel.

## Versions et prérequis
Choisir une version LTS de Node compatible avec les contraintes engines du projet et de Vite. Utiliser la même version dans les trois équipes. Ne pas supposer que la version fournie par Ubuntu est suffisante.
```text
node -v
npm -v
npm pkg get engines
npm view vite engines
```
Documenter la version retenue dans README et .nvmrc. Avec nvm déjà installé : nvm install --lts puis nvm use --lts.

## Anatomie des dépendances
package.json décrit les scripts et contraintes de versions. package-lock.json fixe l’arbre résolu. node_modules contient les fichiers installés. Les devDependencies servent notamment à compiler et tester.
```text
npm pkg get scripts
npm ls --depth=0
```
Versionner les deux fichiers JSON, jamais node_modules. Ne pas confondre Composer et NPM.

## Installation reproductible
npm install peut modifier le fichier de verrouillage. npm ci exige un verrouillage cohérent, supprime node_modules et réinstalle les versions verrouillées. Pour un clone existant, préférer npm ci.
```text
npm ci
npm install -D prettier
git diff -- package.json package-lock.json
```
L’ajout de Prettier est un exemple facultatif. Examiner et valider les modifications avant commit.

## Vite en développement
Le plugin Laravel relie les points d’entrée aux templates Blade. Le serveur de développement fournit le rechargement rapide HMR. Lancer Laravel et Vite dans deux terminaux.
```text
php artisan serve
# Dans un second terminal :
npm run dev
```
Ne pas exposer le serveur de développement sur Internet. Vérifier les scripts réels avec npm run.

## Tailwind CSS 4
Dans un projet existant, vérifier la configuration avant toute installation. Pour une intégration Vite neuve, utiliser tailwindcss et @tailwindcss/vite, puis importer Tailwind dans app.css.
```text
npm install -D tailwindcss @tailwindcss/vite
# resources/css/app.css :
@import "tailwindcss";
```
Ajouter le plugin tailwindcss() à la configuration Vite existante. Utiliser des classes complètes et détectables, pas des noms construits dynamiquement.

## Blade et Livewire 4
Le layout charge les ressources avec @vite. Livewire gère les interactions serveur et fournit Alpine dans sa configuration standard. Éviter de démarrer une seconde instance Alpine.
```text
@vite(['resources/css/app.css', 'resources/js/app.js'])
```
Conserver les directives Livewire nécessaires selon le layout et le mode de chargement retenu. Vérifier la console navigateur.

## Build de production
Le build produit des fichiers optimisés et un manifeste dans public/build avec la configuration Laravel standard. Le serveur de production sert ces ressources sans serveur Vite actif.
```text
npm ci
npm run build
test -f public/build/manifest.json
```
Déployer le build avec la même révision du code. Ne pas laisser public/hot pointer vers un serveur de développement arrêté.

## Sécurité et secrets
Les scripts NPM peuvent exécuter du code. Examiner les dépendances et leur provenance. Les variables VITE_ sont exposables au navigateur : ne jamais y placer de secret.
```text
npm audit
npm outdated
npm audit fix --dry-run
```
Ne pas lancer audit fix --force sans revue et tests. Les alertes doivent être évaluées selon leur impact réel.

## Diagnostic
En cas de manifeste absent, compiler les ressources. En cas de HMR inaccessible, vérifier le processus, le port et la configuration réseau WSL. En cas de conflit de versions, lire les contraintes engines et peerDependencies.
```text
npm run
npm ls
npm cache verify
php artisan optimize:clear
```
Ne pas supprimer le lockfile comme premier réflexe. Reproduire le problème avec npm ci dans un clone propre.

## Workflow des équipes
Chaque équipe possède son dépôt. Toute modification de dépendances passe par une branche, une revue des deux fichiers JSON et un build réussi. Les données de stock restent côté serveur.
```text
git switch -c feature/frontend
npm ci
npm run build
git status
```
Ne jamais calculer le stock disponible uniquement en JavaScript : la validation métier appartient au serveur.

## Recette et références
Valider le chargement CSS, une interaction Livewire, le build sans erreur et le manifeste. Tester une installation depuis un clone propre.
```text
npm ci && npm run build
```
Références : https://nodejs.org/ ; https://docs.npmjs.com/ ; https://vite.dev/ ; https://laravel.com/docs/13.x/vite ; https://tailwindcss.com/docs/installation/using-vite ; https://livewire.laravel.com/docs/4.x/

# Ateliers
## TP01 — Installation reproductible (15 min)
Dans un clone de formation contenant package-lock.json, relever les versions, installer les dépendances et vérifier que le verrouillage ne change pas.
```text
node -v
npm -v
npm ci
git diff --exit-code -- package-lock.json
```
Installation réussie et code retour 0 pour git diff.

## TP02 — Interface stock (25 min)
Dans une vue Blade existante, ajouter une carte de stock avec Tailwind. Démarrer les deux serveurs et modifier la couleur.
```text
npm run dev
# Dans la vue Blade :
<div class="rounded-xl bg-slate-100 p-4">Stock : 25</div>
```
La carte est stylée et la modification apparaît sans reconstruire manuellement.

## TP03 — Livraison (20 min)
Arrêter Vite, compiler les ressources et vérifier le manifeste. Recharger la page Laravel.
```text
npm run build
test -f public/build/manifest.json
# Si public/hot est résiduel et Vite arrêté :
rm -f public/hot
```
La page fonctionne sans serveur Vite. Aucun échec de chargement CSS/JS.

## TP04 — Audit et collaboration (15 min)
Sur une branche dédiée, analyser les dépendances et préparer une revue sans appliquer de mise à jour forcée.
```text
git switch -c review/frontend
npm audit
npm outdated
git status
```
Rapport des alertes, décision motivée et aucune modification non revue.
# G03 — Git & GitHub

## Comprendre Git
Git conserve des instantanés du projet dans un dépôt local. GitHub héberge des dépôts distants et facilite la collaboration. Un commit ne publie rien sur GitHub tant que le push n’a pas été effectué.
```bash
git --version
git status
git log --oneline
```
Distinguer historique local et distant. Un dépôt Git ne remplace pas une sauvegarde de la base PostgreSQL.

## Configurer son identité
Configurer le nom et le courriel utilisés dans les commits. Ces paramètres ne constituent pas une authentification GitHub.
```bash
git config --global user.name "Votre Nom"
git config --global user.email "vous@example.org"
git config --global init.defaultBranch main
```
Sur un poste partagé, préférer une configuration locale sans --global.

## Créer un dépôt et enregistrer
Le répertoire de travail contient les fichiers modifiés. L’index prépare le prochain commit. Le dépôt conserve les commits.
```bash
mkdir gestock-lab
cd gestock-lab
git init -b main
printf "# GESTOCK\n" > README.md
git add README.md
git diff --cached
git commit -m "docs: initialize project"
```
Utiliser git diff avant git add et git diff --cached avant commit.

## Branches et fusion
Une branche est une référence mobile vers un commit. Créer une branche par fonctionnalité permet de travailler sans modifier directement main.
```bash
git switch -c feature/products
printf "Products module\n" > products.txt
git add products.txt
git commit -m "feat: describe products"
git switch main
git merge --no-ff feature/products
```
Fusionner uniquement après revue et tests. Supprimer une branche fusionnée avec git branch -d.

## GitHub et SSH
Créer un dépôt privé vide dans GitHub. Générer une clé SSH personnelle, ajouter uniquement la clé publique au compte, vérifier l’empreinte du serveur avant de confirmer la connexion.
```bash
ssh-keygen -t ed25519 -C "vous@example.org"
cat ~/.ssh/id_ed25519.pub
ssh -T git@github.com
git remote add origin git@github.com:OWNER/REPO.git
git push -u origin main
```
Remplacer OWNER/REPO. Ne jamais partager la clé privée. Le test SSH GitHub peut retourner le code 1 malgré une authentification réussie.

## Synchroniser le travail
Fetch récupère les références distantes sans fusionner. Pull récupère puis intègre. Une fusion fast-forward évite les commits de fusion involontaires sur main.
```bash
git switch main
git fetch origin
git pull --ff-only
git switch -c feature/warehouses
# Modifier les fichiers puis commit
git push -u origin feature/warehouses
```
Si pull --ff-only échoue, examiner la divergence avant de choisir une stratégie.

## Pull Request et revue
Sur GitHub, ouvrir une Pull Request de feature/warehouses vers main. Décrire le besoin, les changements, les tests et les migrations. Un collègue examine les règles métiers et la sécurité.
```bash
git diff main...HEAD
php artisan test
git status
```
Les commandes Artisan supposent un projet Laravel installé. Protéger main si le plan GitHub le permet; sinon appliquer une revue manuelle obligatoire.

## Résoudre un conflit
Un conflit survient lorsque Git ne peut pas intégrer automatiquement des modifications concurrentes. Lire les deux versions, décider du résultat métier, supprimer les marqueurs puis tester.
```bash
git fetch origin
git merge origin/main
git status
# Editer les fichiers en conflit
git add chemin/du/fichier
git commit
```
git merge --abort annule une fusion en cours. Ne pas choisir systématiquement ours ou theirs.

## Annuler sans perdre le travail
Restore annule des changements locaux; revert crée un commit inverse, adapté à un historique partagé. Reset déplace la référence de branche et peut détruire du travail local.
```bash
git restore --staged README.md
git log --oneline
git revert <commit-id>
git reflog
```
Remplacer commit-id par un identifiant réel. Éviter reset --hard et push --force sur les branches partagées.

## Secrets et fichiers Laravel
Versionner composer.lock, package-lock.json, migrations et .env.example sans secrets. Exclure .env, vendor et node_modules. Un fichier déjà suivi reste suivi malgré .gitignore.
```bash
git check-ignore -v .env
git ls-files .env
# Si .env est suivi :
git rm --cached .env
git commit -m "fix: stop tracking environment"
```
Si un secret a été publié, le révoquer et le remplacer immédiatement. Le retirer du dernier commit ne nettoie pas l’historique.

## Livraison et versions
Un tag annoté identifie une version validée. Une Release GitHub ajoute les notes de livraison. Vérifier la reproductibilité avant de publier.
```bash
git switch main
git pull --ff-only
composer install
npm ci
npm run build
php artisan test
git tag -a v1.0.0 -m "Training MVP"
git push origin v1.0.0
```
Ne jamais publier de données opérationnelles réelles. Tester sur une base dédiée.

## Organisation des trois équipes
Chaque groupe possède un dépôt privé indépendant. Le responsable coordonne les tickets, les développeurs créent des branches courtes et le relecteur valide les PR.
```bash
git switch -c feature/stock-entry
# Développer, tester, commit, push
git log --graph --oneline --all
```
Critères de livraison : README, migrations, tests, historique propre, tag et démonstration. Références : https://git-scm.com/doc ; https://docs.github.com/
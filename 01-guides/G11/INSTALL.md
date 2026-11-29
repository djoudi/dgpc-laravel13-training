# Installation du laboratoire
- Projet Laravel 13 avec Livewire 4 installé, modèles G09 et schéma G08.
- Copier examples/app et examples/resources dans les dossiers correspondants sans écraser les fichiers existants.
- Définir une StockPolicy avec viewAny selon les permissions réelles et vérifier sa découverte. Sans autorisation, le composant refuse l'accès.
- Ajouter `<livewire:stock-browser />` à une vue Blade servie par une route authentifiée. Conserver les assets Livewire du starter kit, ne pas charger Alpine deux fois.
- Préparer les fixtures P001/P002 avec stocks, puis tester recherche et pagination. ILIKE utilise les paramètres liés ; % et _ sont des jokers SQL intentionnels.
- Le composant est en lecture seule. Les exemples CRUD du guide sont des fragments à compléter ; aucun moteur de mouvement ou upload complet n'est fourni.
- Documentation : https://livewire.laravel.com/docs/4.x

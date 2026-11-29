# G12 — Alpine.js Essentials

Insérer le composant Blade fourni dans un projet Livewire 4 existant. Ne pas importer Alpine une seconde fois.

## État local et architecture
Alpine gère les interactions locales. Livewire fournit Alpine : ne pas démarrer une deuxième instance. Les données métier restent validées sur le serveur.
```html
<div x-data="{ open: false }">...</div>
```
Identifier trois interactions locales dans GESTOCK.

## Directives de visibilité
x-show conserve le DOM ; x-if crée ou retire le contenu dans un template. x-cloak évite un affichage initial intempestif.
```html
<div x-show="open" x-cloak>Menu</div>
```
Comparer les deux directives dans les outils du navigateur.

## Événements et bindings
x-on écoute les événements ; x-bind lie un attribut. Utiliser un bouton de type button dans un formulaire.
```html
<button type="button" @click="open = !open"
    :aria-expanded="open">Menu</button>
```
Vérifier la valeur aria-expanded.

## Saisie et état réactif
x-model synchronise une valeur locale. Ne pas utiliser un filtre local pour prétendre rechercher toute une base paginée.
```html
<input x-model="search" type="search">
<span x-text="search"></span>
```
Filtrer les lignes déjà chargées.

## Listes et clés
x-for utilise un template et une clé stable. Ne pas utiliser la position comme clé si la liste change.
```html
<template x-for="item in items" :key="item.id">
    <li x-text="item.name"></li>
</template>
```
Filtrer puis réafficher les articles.

## Dropdown et navigation
Fermer le menu avec Escape et click.outside. Utiliser des boutons accessibles au clavier.
```html
<div @click.outside="open = false"
     @keydown.escape="open = false">...</div>
```
Tester clavier et clic extérieur.

## Dialogue modal
Utiliser dialog natif avec showModal et close. Restaurer le focus et donner un nom accessible au dialogue.
```html
<button @click="$refs.dialog.showModal()">Ouvrir</button>
<dialog x-ref="dialog" aria-label="Détails">...</dialog>
```
Tester Escape et retour du focus.

## Notifications
Un événement peut déclencher une notification locale. Afficher le texte avec x-text et annoncer le statut.
```html
<div @stock-updated.window="message = $event.detail.message"
     role="status" x-text="message"></div>
```
Déclencher une notification de démonstration.

## Dark mode et stores
Un store partage un état local. Enregistrer une préférence non sensible uniquement ; utiliser une classe dark avec Tailwind configuré.
```html
Alpine.store("ui", { dark: false });
```
Basculer le thème et vérifier le contraste.

## Communication Livewire
Dans un composant Livewire, $wire permet de lire des propriétés et appeler des actions. Le serveur doit autoriser et valider chaque action.
```html
<button @click="$wire.refreshStock()">Actualiser</button>
```
Implémenter refreshStock côté PHP avant utilisation.

## Sécurité
Éviter x-html avec des données non fiables. Ne jamais stocker de secrets dans le navigateur. Masquer un bouton ne protège pas une action.
```html
<span x-text="item.name"></span>
```
Tester un nom contenant des balises HTML.

## Performance et diagnostic
Limiter les états dupliqués et les écouteurs globaux. Vérifier la console, le réseau et le chargement unique Alpine.
```html
// Console : vérifier les erreurs et les requêtes.
```
Ouvrir un menu : aucune requête métier attendue.
## Installation du laboratoire
Copier alpine-stock-demo.blade.php dans resources/views/components/. Insérer `<x-alpine-stock-demo />` dans une page Livewire existante avec Tailwind compilé. Ne pas ajouter de CDN Alpine. Les données sont fictives et aucune écriture serveur n'est effectuée. Tester la recherche, le dialogue et Escape dans le navigateur.

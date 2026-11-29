<div x-data="{ search: '', open: false, selected: null, items: [{id:1,sku:'P001',name:'Casque',qty:125},{id:2,sku:'P002',name:'Gants',qty:8},{id:3,sku:'P003',name:'Lampe',qty:0}] }" class="space-y-4">
    <button type="button" @click="open = !open" :aria-expanded="open" class="border rounded p-2">Filtres</button>
    <div x-show="open" @keydown.escape="open = false">
        <label>Recherche locale <input type="search" x-model="search" class="border rounded p-2"></label>
    </div>
    <ul class="divide-y">
        <template x-for="item in items.filter(i => (i.sku+' '+i.name).toLowerCase().includes(search.toLowerCase()))" :key="item.id">
            <li class="flex justify-between p-2">
                <span x-text="item.name"></span>
                <button type="button" @click="selected = item; $refs.dialog.showModal()" class="underline">Détails</button>
            </li>
        </template>
    </ul>
    <dialog x-ref="dialog" aria-label="Détails du stock" class="m-auto rounded p-6 backdrop:bg-black/50">
        <p x-text="selected?.name"></p>
        <p>Quantité : <span x-text="selected?.qty"></span></p>
        <button type="button" @click="$refs.dialog.close()" class="border rounded p-2">Fermer</button>
    </dialog>
</div>

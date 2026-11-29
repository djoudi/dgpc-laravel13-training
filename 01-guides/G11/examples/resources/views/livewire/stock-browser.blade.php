<div class="space-y-4">
    <label for="stock-search">Rechercher un SKU</label>
    <input id="stock-search" maxlength="64" wire:model.live.debounce.300ms="search" class="rounded border p-2" />
    <p wire:loading role="status">Chargement…</p>
    <div class="overflow-x-auto">
        <table class="w-full text-start">
            <thead><tr><th scope="col">SKU</th><th scope="col">Dépôt</th><th scope="col">Quantité</th></tr></thead>
            <tbody>
            @forelse ($stocks as $stock)
                <tr wire:key="stock-{{ $stock->id }}"><td>{{ $stock->product->sku }}</td><td>{{ $stock->warehouse->name }}</td><td>{{ $stock->quantity }}</td></tr>
            @empty
                <tr><td colspan="3">Aucun résultat</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $stocks->links() }}
</div>

<x-stock-layout :title="__('Inventaire')">
<h1 class="mb-6 text-2xl font-bold">{{ __('Inventaire') }}</h1>
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
<x-kpi-card :label="__('Positions de stock')" :value="$stocks->total()" />
<x-kpi-card :label="__('Stocks faibles (≤ 10)')" :value="$lowCount" />
</div>
<div class="mt-6 overflow-x-auto"><table class="w-full text-start"><caption class="sr-only">{{ __('Soldes par dépôt') }}</caption>
<thead><tr><th scope="col" class="p-3 text-start">SKU</th><th scope="col" class="p-3 text-start">{{ __('Dépôt') }}</th><th scope="col" class="p-3 text-start">{{ __('Quantité') }}</th></tr></thead>
<tbody>@forelse($stocks as $stock)<tr class="border-t border-slate-300 dark:border-slate-700"><td class="p-3">{{ $stock->product->sku }}</td><td class="p-3">{{ $stock->warehouse->name }}</td><td class="p-3">{{ $stock->quantity }} @if($stock->quantity <= 10)<span class="font-semibold">{{ __('Faible') }}</span>@endif</td></tr>@empty<tr><td colspan="3" class="p-3">{{ __('Aucun stock') }}</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $stocks->links() }}</div>
</x-stock-layout>

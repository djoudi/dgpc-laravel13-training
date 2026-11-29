<?php
namespace App\Livewire;
use App\Models\Stock;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;
class StockBrowser extends Component {
    use WithPagination;
    public string $search = '';
    public function updatedSearch(): void { $this->resetPage(); }
    public function render() {
        Gate::authorize('viewAny', Stock::class);
        $term = mb_substr(trim($this->search), 0, 64);
        $stocks = Stock::query()->with(['product','warehouse'])
            ->when($term !== '', fn ($q) => $q->whereHas('product',
                fn ($p) => $p->where('sku', 'ilike', '%'.$term.'%')))
            ->orderBy('id')->paginate(20);
        return view('livewire.stock-browser', compact('stocks'));
    }
}

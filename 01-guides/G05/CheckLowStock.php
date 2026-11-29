<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Product;
class CheckLowStock extends Command
{
    protected $signature = 'stock:check {--limit=20}';
    protected $description = 'List products at or below minimum stock';
    public function handle(): int
    {
        $limit = filter_var($this->option('limit'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
        if ($limit === false) {
            $this->error('Limit must be between 1 and 1000.');
            return self::FAILURE;
        }
        $rows = Product::query()->whereColumn('quantity', '<=', 'min_quantity')->orderBy('id')->limit($limit)->get(['sku', 'name', 'quantity', 'min_quantity']);
        $this->table(['SKU', 'Name', 'Quantity', 'Minimum'], $rows->map(fn ($p) => [$p->sku, $p->name, $p->quantity, $p->min_quantity])->all());
        return self::SUCCESS;
    }
}

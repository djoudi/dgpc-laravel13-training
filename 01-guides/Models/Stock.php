<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Stock extends Model {
    protected $guarded = ['*'];
    public $timestamps = false;
    protected function casts(): array { return ['quantity' => 'integer']; }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function warehouse(): BelongsTo { return $this->belongsTo(Warehouse::class); }
    public function movements(): HasMany { return $this->hasMany(StockMovement::class); }
    public function scopeLowStock(Builder $q, int $limit): Builder { return $q->where('quantity', '<=', $limit); }
}

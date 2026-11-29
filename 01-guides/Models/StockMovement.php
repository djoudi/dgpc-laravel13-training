<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class StockMovement extends Model {
    protected $guarded = ['*'];
    public $timestamps = false;
    protected function casts(): array { return ['delta' => 'integer', 'created_at' => 'datetime']; }
    public function stock(): BelongsTo { return $this->belongsTo(Stock::class); }
}

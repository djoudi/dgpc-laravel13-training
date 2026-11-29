<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Warehouse extends Model {
    protected $fillable = ['name'];
    public $timestamps = false;
    public function stocks(): HasMany { return $this->hasMany(Stock::class); }
}

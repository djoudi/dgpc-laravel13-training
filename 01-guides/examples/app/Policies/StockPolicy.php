<?php
declare(strict_types=1);
namespace App\Policies;
use App\Models\Stock;
use App\Models\User;
final class StockPolicy {
    public function view(User $user, Stock $stock): bool {
        if ($user->role === 'admin') return true;
        return in_array($user->role, ['gestionnaire','responsable','lecteur'], true)
            && $user->warehouses()->whereKey($stock->warehouse_id)->exists();
    }
    public function post(User $user, Stock $stock): bool {
        return in_array($user->role, ['admin','gestionnaire','responsable'], true)
            && $this->view($user, $stock);
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Coupon extends Model {
    protected $fillable = ['code','type','value','min_subtotal','max_discount','is_active','expires_at'];
    protected $casts = ['is_active'=>'boolean','expires_at'=>'datetime'];
    public function isValidFor(int $subtotal): bool {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        return $subtotal >= $this->min_subtotal;
    }
    public function discountFor(int $subtotal): int {
        if (!$this->isValidFor($subtotal)) return 0;
        $d = $this->type === 'percent' ? intdiv($subtotal * $this->value, 100) : $this->value;
        if ($this->max_discount) $d = min($d, $this->max_discount);
        return min($d, $subtotal);
    }
    public static function findValid(string $code, int $subtotal): ?self {
        $c = self::where('code', strtoupper(trim($code)))->first();
        return ($c && $c->isValidFor($subtotal)) ? $c : null;
    }
}

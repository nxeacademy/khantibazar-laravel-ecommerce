<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $fillable = ['order_number','user_id','customer_name','phone','address','district','payment_method','payment_status','status','subtotal','delivery_fee','total','notes','coupon_code','discount'];
    public const STATUSES = ['placed','approved','ready_to_ship','packed','in_transit','delivered','cancelled'];
    public function items(){ return $this->hasMany(OrderItem::class); }
    public function user(){ return $this->belongsTo(User::class); }
    public function statusLabel(){ return str_replace('_',' ', ucfirst($this->status)); }
    public function statusStep(){ $i = array_search($this->status, array_slice(self::STATUSES,0,6), true); return $i === false ? 0 : $i; }
}

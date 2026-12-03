<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $fillable = ['category_id','name','name_bn','slug','description','price','compare_price','badge','image','stock','is_featured','is_active','rating','sold_count'];
    protected $casts = ['is_featured'=>'boolean','is_active'=>'boolean'];
    public function category(){ return $this->belongsTo(Category::class); }
    public function variants(){ return $this->hasMany(ProductVariant::class); }
    public function getRouteKeyName(){ return 'slug'; }
    public function discountPercent(){ return $this->compare_price && $this->compare_price > $this->price ? (int) round((1 - $this->price/$this->compare_price)*100) : 0; }
}

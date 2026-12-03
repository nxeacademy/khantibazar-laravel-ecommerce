<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $fillable = ['name','name_bn','slug','icon','sort_order','is_active'];
    public function products(){ return $this->hasMany(Product::class); }
    public function getRouteKeyName(){ return 'slug'; }
}

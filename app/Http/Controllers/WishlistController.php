<?php
namespace App\Http\Controllers;
use App\Models\Product; use Illuminate\Http\Request;
class WishlistController extends Controller {
    public function toggle(Product $product) {
        $user = auth()->user();
        if ($user->wishlist()->where('products.id', $product->id)->exists()) { $user->wishlist()->detach($product->id); $msg = 'Wishlist থেকে সরানো হয়েছে।'; }
        else { $user->wishlist()->attach($product->id); $msg = 'Wishlist-এ যোগ হয়েছে ❤'; }
        return back()->with('success', $msg);
    }
}

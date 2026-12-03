<?php
namespace App\Http\Controllers;
use App\Models\Order; use Illuminate\Http\Request;
class AccountController extends Controller {
    public function index() { $orders = auth()->user()->orders()->latest()->take(5)->get(); return view('account.index', compact('orders')); }
    public function orders() { $orders = auth()->user()->orders()->with('items')->latest()->paginate(10); return view('account.orders', compact('orders')); }
    public function reorder(Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        $cart = session('cart', []);
        foreach ($order->items as $i) { if ($i->product_id) { $key = $i->product_id.'|'.($i->variant_label ?? ''); $cart[$key] = ['product_id'=>$i->product_id,'name'=>$i->product_name,'image'=>null,'variant_label'=>$i->variant_label,'unit_price'=>$i->unit_price,'quantity'=>$i->quantity]; } }
        session(['cart'=>$cart]); return redirect()->route('cart.index')->with('success','Previous order added to cart.');
    }
    public function wishlist() { $products = auth()->user()->wishlist()->with(['variants','category'])->latest('wishlists.created_at')->get(); return view('account.wishlist', ['products'=>$products, 'wishlistIds'=>auth()->user()->wishlist()->pluck('products.id')->all()]); }
    public function updateProfile(Request $request) {
        $data = $request->validate(['name'=>'required|string|max:120','address'=>'nullable|string|max:500','district'=>'nullable|string|max:80']);
        auth()->user()->update($data); return back()->with('success','Profile updated.');
    }
}

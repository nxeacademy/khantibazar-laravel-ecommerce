<?php
namespace App\Http\Controllers;
use App\Models\Product; use Illuminate\Http\Request;
class CartController extends Controller {
    public function index() { return view('cart', ['cart' => session('cart', []), 'subtotal' => $this->subtotal()]); }
    public function add(Request $request) {
        $data = $request->validate(['product_id'=>'required|exists:products,id','variant_label'=>'nullable|string|max:60','quantity'=>'nullable|integer|min:1|max:20']);
        $product = Product::with('variants')->findOrFail($data['product_id']);
        $price = $product->price; $label = null;
        if (!empty($data['variant_label'])) { $v = $product->variants->firstWhere('label', $data['variant_label']); if ($v) { $price = $v->price; $label = $v->label; } }
        $key = $product->id.'|'.($label ?? '');
        $cart = session('cart', []);
        $qty = ($cart[$key]['quantity'] ?? 0) + ($data['quantity'] ?? 1);
        $cart[$key] = ['product_id'=>$product->id,'name'=>$product->name,'image'=>$product->image,'variant_label'=>$label,'unit_price'=>$price,'quantity'=>min($qty,20)];
        session(['cart'=>$cart]);
        return redirect()->route('cart.index')->with('success','কার্টে যোগ হয়েছে — added to cart.');
    }
    public function update(Request $request) {
        $cart = session('cart', []);
        foreach ((array) $request->input('qty', []) as $key => $qty) { if (isset($cart[$key])) { $qty = (int) $qty; if ($qty <= 0) unset($cart[$key]); else $cart[$key]['quantity'] = min($qty,20); } }
        session(['cart'=>$cart]); return back()->with('success','Cart updated.');
    }
    public function remove(string $key) { $cart = session('cart', []); unset($cart[urldecode($key)]); session(['cart'=>$cart]); return back(); }
    public static function subtotal(): int { return collect(session('cart', []))->sum(fn($i) => $i['unit_price'] * $i['quantity']); }
}

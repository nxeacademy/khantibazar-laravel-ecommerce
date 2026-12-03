<?php
namespace App\Http\Controllers;
use App\Models\Product; use Illuminate\Http\Request;
class CartController extends Controller {
    public function index() { return view('cart', ['cart' => session('cart', []), 'subtotal' => $this->subtotal()]); }
    public function add(Request $request) {
        $data = $request->validate(['product_id'=>'required|exists:products,id','variant_label'=>'nullable|string|max:60','quantity'=>'nullable|integer|min:1|max:20']);
        $product = Product::with('variants')->findOrFail($data['product_id']);
        abort_unless($product->is_active, 404);
        $price = $product->price; $label = null; $stock = $product->stock; $variant = null;
        if (!empty($data['variant_label'])) { $variant = $product->variants->firstWhere('label', $data['variant_label']); if ($variant) { $price = $variant->price; $label = $variant->label; $stock = $variant->stock; } }
        if ($stock <= 0) return back()->with('error', 'দুঃখিত, এই পণ্যটি এখন স্টকে নেই — Out of stock.');
        $key = $product->id.'|'.($label ?? '');
        $cart = session('cart', []);
        $qty = ($cart[$key]['quantity'] ?? 0) + ($data['quantity'] ?? 1);
        $cart[$key] = ['product_id'=>$product->id,'name'=>$product->name,'image'=>$product->image,'variant_label'=>$label,'unit_price'=>$price,'quantity'=>min($qty, min(20, $stock))];
        session(['cart'=>$cart]);
        if ($request->boolean('buy_now')) return redirect()->route('checkout')->with('success','কার্টে যোগ হয়েছে — এখন চেকআউট করুন।');
        return redirect()->route('cart.index')->with('success','কার্টে যোগ হয়েছে — added to cart.');
    }
    public function update(Request $request) {
        $cart = session('cart', []);
        foreach ((array) $request->input('qty', []) as $key => $qty) { if (isset($cart[$key])) { $qty = (int) $qty; if ($qty <= 0) unset($cart[$key]); else $cart[$key]['quantity'] = min($qty,20); } }
        session(['cart'=>$cart]); return back()->with('success','Cart updated.');
    }
    public function remove(string $key) { $cart = session('cart', []); unset($cart[urldecode($key)]); session(['cart'=>$cart]); return back(); }
    public static function subtotal(): int { return collect(session('cart', []))->sum(fn($i) => $i['unit_price'] * $i['quantity']); }
    public static function appliedCoupon(): ?\App\Models\Coupon {
        $code = session('coupon_code'); if (!$code) return null;
        return \App\Models\Coupon::findValid($code, self::subtotal());
    }
    public static function discount(): int { $c = self::appliedCoupon(); return $c ? $c->discountFor(self::subtotal()) : 0; }
}

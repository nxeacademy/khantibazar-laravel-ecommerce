<?php
namespace App\Http\Controllers;
use App\Models\Coupon; use App\Models\Order; use App\Models\Product; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class CheckoutController extends Controller {
    public function index() {
        $cart = session('cart', []); if (!$cart) return redirect()->route('shop')->with('error','Your cart is empty.');
        return view('checkout', ['cart'=>$cart,'subtotal'=>CartController::subtotal(),'coupon'=>CartController::appliedCoupon(),'discount'=>CartController::discount()]);
    }
    public function applyCoupon(Request $request) {
        $data = $request->validate(['code'=>'required|string|max:40']);
        $subtotal = CartController::subtotal();
        $coupon = Coupon::findValid($data['code'], $subtotal);
        if (!$coupon) return back()->with('error','কুপনটি সঠিক নয় বা এই অর্ডারে প্রযোজ্য নয় — invalid or inapplicable coupon.');
        session(['coupon_code'=>$coupon->code]);
        return back()->with('success','কুপন প্রয়োগ হয়েছে: '.$coupon->code.' — আপনি সাশ্রয় করছেন ৳'.number_format($coupon->discountFor($subtotal)));
    }
    public function removeCoupon() { session()->forget('coupon_code'); return back()->with('success','Coupon removed.'); }
    public function place(Request $request) {
        $cart = session('cart', []); if (!$cart) return redirect()->route('shop');
        $data = $request->validate(['customer_name'=>'required|string|max:120','phone'=>'required|string|max:20','address'=>'required|string|max:500','district'=>'required|string|max:80','payment_method'=>'required|in:cod,bkash,sslcommerz','notes'=>'nullable|string|max:500']);
        $subtotal = CartController::subtotal();
        $coupon = CartController::appliedCoupon();
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0;
        $fee = ($subtotal - $discount) >= 2000 ? 0 : (strtolower($data['district']) === 'dhaka' ? 70 : 130);
        try {
            $order = DB::transaction(function () use ($data, $cart, $subtotal, $fee, $coupon, $discount) {
                // Re-validate stock at order time and decrement atomically.
                foreach ($cart as $i) {
                    $p = Product::with('variants')->lockForUpdate()->find($i['product_id']);
                    if (!$p) continue;
                    $v = $i['variant_label'] ? $p->variants->firstWhere('label', $i['variant_label']) : null;
                    $available = $v ? $v->stock : $p->stock;
                    if ($available < $i['quantity']) throw new \RuntimeException('stock');
                    if ($v) $v->decrement('stock', $i['quantity']);
                    $p->decrement('stock', $i['quantity']); $p->increment('sold_count', $i['quantity']);
                }
                $o = Order::create([...$data, 'user_id'=>auth()->id(), 'order_number'=>'KB-PENDING', 'subtotal'=>$subtotal, 'discount'=>$discount, 'coupon_code'=>$coupon?->code, 'delivery_fee'=>$fee, 'total'=>$subtotal-$discount+$fee, 'status'=>'placed', 'payment_status'=>'unpaid']);
                $o->update(['order_number' => 'KB-'.now()->format('ymd').str_pad($o->id, 5, '0', STR_PAD_LEFT)]);
                foreach ($cart as $i) $o->items()->create(['product_id'=>$i['product_id'],'product_name'=>$i['name'],'variant_label'=>$i['variant_label'],'unit_price'=>$i['unit_price'],'quantity'=>$i['quantity']]);
                return $o;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error','দুঃখিত, একটি পণ্য স্টকে শেষ হয়ে গেছে — your cart was not charged. Please review your cart.');
        }
        session()->forget('cart'); session()->forget('coupon_code');
        return redirect()->route('checkout.success', $order->order_number);
    }
    public function success(string $orderNumber) { $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail(); return view('checkout-success', compact('order')); }
}

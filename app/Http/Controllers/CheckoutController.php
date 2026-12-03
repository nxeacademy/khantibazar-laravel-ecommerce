<?php
namespace App\Http\Controllers;
use App\Models\Order; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class CheckoutController extends Controller {
    public function index() {
        $cart = session('cart', []); if (!$cart) return redirect()->route('shop')->with('error','Your cart is empty.');
        return view('checkout', ['cart'=>$cart,'subtotal'=>CartController::subtotal()]);
    }
    public function place(Request $request) {
        $cart = session('cart', []); if (!$cart) return redirect()->route('shop');
        $data = $request->validate(['customer_name'=>'required|string|max:120','phone'=>'required|string|max:20','address'=>'required|string|max:500','district'=>'required|string|max:80','payment_method'=>'required|in:cod,bkash,sslcommerz','notes'=>'nullable|string|max:500']);
        $subtotal = CartController::subtotal();
        $fee = $subtotal >= 2000 ? 0 : (strtolower($data['district']) === 'dhaka' ? 70 : 130);
        $order = DB::transaction(function () use ($data, $cart, $subtotal, $fee) {
            $o = Order::create([...$data, 'user_id'=>auth()->id(), 'order_number'=>'KB-PENDING', 'subtotal'=>$subtotal, 'delivery_fee'=>$fee, 'total'=>$subtotal+$fee, 'status'=>'placed', 'payment_status'=>'unpaid']);
            $o->update(['order_number' => 'KB-'.now()->format('ymd').str_pad($o->id, 5, '0', STR_PAD_LEFT)]);
            foreach ($cart as $i) $o->items()->create(['product_id'=>$i['product_id'],'product_name'=>$i['name'],'variant_label'=>$i['variant_label'],'unit_price'=>$i['unit_price'],'quantity'=>$i['quantity']]);
            return $o;
        });
        session()->forget('cart');
        return redirect()->route('checkout.success', $order->order_number);
    }
    public function success(string $orderNumber) { $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail(); return view('checkout-success', compact('order')); }
}

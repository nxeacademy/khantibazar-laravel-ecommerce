<?php
namespace App\Http\Controllers;
use App\Models\Order; use Illuminate\Http\Request;
class TrackController extends Controller {
    public function form() { return view('track'); }
    public function show(Request $request, ?string $orderNumber = null) {
        $num = $orderNumber ?? $request->input('order_number');
        $order = $num ? Order::with('items')->where('order_number', strtoupper(trim($num)))->first() : null;
        if ($request->filled('phone') && $order && $order->phone !== trim($request->phone)) $order = null;
        return view('track', ['order'=>$order, 'searched'=> (bool) $num, 'num'=>$num]);
    }
}

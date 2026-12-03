@extends('layouts.app')
@section('title','লাইভ অর্ডার ট্র্যাকিং — Track Your Order | খাঁটিবাজার')
@section('meta_description','Track your Khantibazar order live with your order number — placed, approved, packed, in transit and delivered status.')
@section('content')
<section class="section narrow"><h1>📦 Track Your Order · লাইভ ট্র্যাকিং</h1>
<form method="POST" action="{{ route('track.search') }}" class="form-card">@csrf
  <label>Order Number *<input name="order_number" required placeholder="KB-XXXXXX00001" value="{{ $num ?? '' }}"></label>
  <label>Phone (optional, for verification)<input name="phone" placeholder="01XXXXXXXXX"></label>
  <button class="btn btn-primary btn-block" type="submit">Track</button>
</form>
@if(!empty($searched) && empty($order))<p class="flash flash-error">কোনো অর্ডার পাওয়া যায়নি। Check the order number (and phone, if given).</p>@endif
@if(!empty($order))
<div class="track-card">
  <h2>Order {{ $order->order_number }} — {{ $order->statusLabel() }}</h2>
  <ol class="timeline">
    @foreach(['placed'=>'Order Placed','approved'=>'Approved','ready_to_ship'=>'Ready to Ship','packed'=>'Packed','in_transit'=>'In Transit','delivered'=>'Delivered'] as $k=>$label)
    <li class="{{ $order->status === 'cancelled' ? '' : ($loop->index <= $order->statusStep() ? 'done' : '') }}"><span></span>{{ $label }}</li>
    @endforeach
  </ol>
  @if($order->status==='cancelled')<p class="flash flash-error">This order was cancelled.</p>@endif
  <table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead><tbody>
  @foreach($order->items as $i)<tr><td>{{ $i->product_name }} @if($i->variant_label)<small>({{ $i->variant_label }})</small>@endif</td><td>{{ $i->quantity }}</td><td>৳{{ number_format($i->unit_price*$i->quantity) }}</td></tr>@endforeach
  </tbody></table>
  <p>Subtotal ৳{{ number_format($order->subtotal) }} · Delivery ৳{{ number_format($order->delivery_fee) }} · <strong>Total ৳{{ number_format($order->total) }}</strong> · Payment: {{ strtoupper($order->payment_method) }} ({{ $order->payment_status }})</p>
  <p><small>Delivery district: {{ $order->district }} · Courier: SteadFast (config stub) · Full address is visible only in the customer's account for privacy.</small></p>
</div>@endif
</section>
@endsection

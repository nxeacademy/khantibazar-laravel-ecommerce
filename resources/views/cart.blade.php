@extends('layouts.app')
@section('title','আপনার কার্ট — Cart | খাঁটিবাজার')
@section('content')
<section class="section"><h1>আপনার কার্ট · Your Cart</h1>
@if($cart)
<form method="POST" action="{{ route('cart.update') }}">@csrf
<table class="table"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody>
@foreach($cart as $key => $i)
<tr><td><img class="thumb" src="{{ $i['image'] }}" alt=""> {{ $i['name'] }} @if($i['variant_label'])<small>({{ $i['variant_label'] }})</small>@endif</td>
<td>৳{{ number_format($i['unit_price']) }}</td>
<td><input type="number" name="qty[{{ $key }}]" value="{{ $i['quantity'] }}" min="0" max="20" class="qty-input"></td>
<td>৳{{ number_format($i['unit_price']*$i['quantity']) }}</td>
<td><button class="link-btn danger" type="submit" formaction="{{ route('cart.remove', urlencode($key)) }}" formmethod="POST">Remove</button></td></tr>
@endforeach</tbody></table>
@php $remaining = 2000 - $subtotal; $pct = min(100, intdiv($subtotal * 100, 2000)); @endphp
<div class="ship-progress">
  @if($remaining > 0)<p>🚚 আর <strong>৳{{ number_format($remaining) }}</strong> কিনলেই <strong>FREE delivery</strong> পাবেন!</p>@else<p>🎉 অভিনন্দন! আপনি <strong>FREE delivery</strong> পেয়েছেন।</p>@endif
  <div class="ship-bar"><span style="width:{{ $pct }}%"></span></div>
</div>
<p class="subtotal">Subtotal: <strong>৳{{ number_format($subtotal) }}</strong> <small>(delivery fee at checkout)</small></p>
<div class="row-actions"><button class="btn btn-ghost" type="submit">Update Cart</button><a class="btn btn-accent" href="{{ route('checkout') }}">Checkout · অর্ডার করুন</a></div>
</form>
@else<p class="empty">আপনার কার্ট খালি। <a href="{{ route('shop') }}">Shop now</a></p>@endif
</section>
@endsection

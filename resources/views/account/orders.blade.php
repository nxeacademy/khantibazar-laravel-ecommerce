@extends('layouts.app')
@section('title','আমার অর্ডারসমূহ — Order History | খাঁটিবাজার')
@section('content')
<section class="section"><h1>আমার অর্ডারসমূহ · Order History</h1>
@forelse($orders as $o)
<div class="track-card"><h3><a href="{{ route('track.order', $o->order_number) }}">{{ $o->order_number }}</a> — {{ $o->statusLabel() }} · ৳{{ number_format($o->total) }} <small>{{ $o->created_at->format('d M Y, h:i A') }}</small></h3>
<p>@foreach($o->items as $i){{ $i->product_name }} × {{ $i->quantity }}@if(!$loop->last), @endif @endforeach</p>
<form method="POST" action="{{ route('account.reorder', $o) }}">@csrf<button class="btn btn-primary" type="submit">↻ Re-order these items</button></form></div>
@empty<p class="empty">কোনো অর্ডার নেই।</p>@endforelse
<div class="pagination">{{ $orders->links() }}</div></section>
@endsection

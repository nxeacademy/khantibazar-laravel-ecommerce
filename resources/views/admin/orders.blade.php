@extends('layouts.admin')
@section('title','Orders')
@section('content')
<section class="section"><h1>Orders</h1>
@foreach($orders as $o)
<div class="track-card"><h3>{{ $o->order_number }} — {{ $o->customer_name }} ({{ $o->phone }}) · ৳{{ number_format($o->total) }}</h3>
<p><small>{{ $o->address }}, {{ $o->district }} · {{ strtoupper($o->payment_method) }} · {{ $o->created_at->format('d M Y h:i A') }}</small></p>
<p>@foreach($o->items as $i){{ $i->product_name }} @if($i->variant_label)({{ $i->variant_label }})@endif × {{ $i->quantity }}@if(!$loop->last), @endif @endforeach</p>
<form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline-form">@csrf
<select name="status">@foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($o->status===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select>
<select name="payment_status">@foreach(['unpaid','paid','refunded'] as $s)<option value="{{ $s }}" @selected($o->payment_status===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
<button class="btn btn-primary" type="submit">Update</button></form></div>
@endforeach
<div class="pagination">{{ $orders->links() }}</div></section>
@endsection

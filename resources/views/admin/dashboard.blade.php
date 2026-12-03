@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<section class="section"><h1>Dashboard</h1>
<div class="stats"><div><strong>{{ $orders }}</strong><span>Orders</span></div><div><strong>৳{{ number_format($revenue) }}</strong><span>Revenue</span></div><div><strong>৳{{ number_format($weekRevenue) }}</strong><span>Revenue (7 days) · {{ $weekOrders }} orders</span></div><div><strong>{{ $products }}</strong><span>Products</span></div><div><strong>{{ $customers }}</strong><span>Customers</span></div></div>
<h2>⚠️ Low Stock — restock soon</h2>
@if($lowStock->count())<table class="table"><thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Price</th></tr></thead><tbody>
@foreach($lowStock as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->category->name ?? '' }}</td><td><strong class="{{ $p->stock==0 ? 'danger' : '' }}">{{ $p->stock }}{{ $p->stock==0 ? ' — OUT' : '' }}</strong></td><td>৳{{ number_format($p->price) }}</td></tr>@endforeach
</tbody></table>@else<p>No low-stock products. 🎉</p>@endif
<h2>Recent Orders</h2><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead><tbody>
@foreach($recent as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer_name }}<br><small>{{ $o->phone }}</small></td><td>{{ $o->statusLabel() }}</td><td>৳{{ number_format($o->total) }}</td></tr>@endforeach
</tbody></table></section>
@endsection

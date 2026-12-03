@extends('layouts.admin')
@section('title','Customers')
@section('content')
<section class="section"><h1>Customers</h1>
<table class="table"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Orders</th><th>Joined</th></tr></thead><tbody>
@foreach($customers as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->phone }}</td><td>{{ $c->email }}</td><td>{{ $c->orders_count }}</td><td>{{ $c->created_at->format('d M Y') }}</td></tr>@endforeach
</tbody></table><div class="pagination">{{ $customers->links() }}</div></section>
@endsection

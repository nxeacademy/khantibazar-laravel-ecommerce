@extends('layouts.admin')
@section('title','Products')
@section('content')
<section class="section"><h1>Products</h1>
<form method="POST" action="{{ route('admin.products.store') }}" class="form-card">@csrf
<label>Name<input name="name" required></label>
<label>Category<select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
<label>Price (BDT)<input type="number" name="price" required min="1"></label>
<label>Compare Price<input type="number" name="compare_price"></label>
<label>Stock<input type="number" name="stock" value="50"></label>
<label>Badge<input name="badge" placeholder="Best Selling / Offer / New Arrival"></label>
<label>Description<textarea name="description" rows="2"></textarea></label>
<button class="btn btn-primary" type="submit">Add Product</button></form>
<table class="table"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead><tbody>
@foreach($products as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>৳{{ number_format($p->price) }}</td><td>{{ $p->stock }}</td>
<td><form method="POST" action="{{ route('admin.products.delete', $p) }}">@csrf @method('DELETE')<button class="link-btn danger" onclick="return confirm('Delete this product?')">Delete</button></form></td></tr>@endforeach
</tbody></table><div class="pagination">{{ $products->links() }}</div></section>
@endsection

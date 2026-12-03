@extends('layouts.app')
@section('title','আজকের অফার — Offers & Discounts | খাঁটিবাজার')
@section('content')
<section class="section"><h1>🔥 আজকের অফার · Today's Offers</h1>
@if($products->count())<div class="grid">@foreach($products as $p)<x-product-card :product="$p"/>@endforeach</div><div class="pagination">{{ $products->links() }}</div>
@else<p class="empty">এখন কোনো অফার চলছে না।</p>@endif</section>
@endsection

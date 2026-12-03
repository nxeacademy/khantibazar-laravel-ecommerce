@extends('layouts.app')
@section('title','আজকের অফার — Offers & Discounts | খাঁটিবাজার')
@section('content')
<section class="section"><h1>🔥 আজকের অফার · Today's Offers</h1>
<div class="countdown" role="timer">⏳ এই সপ্তাহের অফার শেষ হতে বাকি: <strong id="cd">—</strong> <small>· Demo coupons: <code>WELCOME10</code> (10% off) · <code>KHANTI150</code> (৳150 off on ৳1,500+)</small></div>
@push('scripts')<script>
var end = {{ $campaignEnds }}; function tick(){ var d = Math.max(0, end - Date.now()); var days = Math.floor(d/86400000), h = Math.floor(d%86400000/3600000), m = Math.floor(d%3600000/60000), s = Math.floor(d%60000/1000); document.getElementById('cd').textContent = days + 'd ' + h + 'h ' + m + 'm ' + s + 's'; } tick(); setInterval(tick, 1000);
</script>@endpush
@if($products->count())<div class="grid">@foreach($products as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div><div class="pagination">{{ $products->links() }}</div>
@else<p class="empty">এখন কোনো অফার চলছে না।</p>@endif</section>
@endsection

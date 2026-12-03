@extends('layouts.app')
@section('title', $product->name_bn.' — '.$product->name.' কিনুন | খাঁটিবাজার')
@section('meta_description', 'Buy '.$product->name.' online at ৳'.number_format($product->price).' with cash on delivery across Bangladesh. Quality-checked by Khantibazar.')
@section('og_type','product')@section('og_image', asset(ltrim($product->image,'/')))
@push('schema')
<script type="application/ld+json">
{"@@context":"https://schema.org","@type":"Product","name":"{{ $product->name }}","image":"{{ asset(ltrim($product->image,'/')) }}","description":"{{ \Illuminate\Support\Str::limit(strip_tags($product->description),150) }}","brand":{"@type":"Brand","name":"Khantibazar"},"aggregateRating":{"@type":"AggregateRating","ratingValue":"{{ $product->rating }}","reviewCount":"{{ max($product->sold_count,1) }}"},"offers":{"@type":"Offer","priceCurrency":"BDT","price":"{{ $product->price }}","availability":"https://schema.org/{{ $product->stock>0 ? 'InStock':'OutOfStock' }}","url":"{{ route('product',$product) }}"}}
</script>
<script type="application/ld+json">
{"@@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"{{ url('/') }}"},{"@type":"ListItem","position":2,"name":"{{ $product->category->name }}","item":"{{ route('category',$product->category) }}"},{"@type":"ListItem","position":3,"name":"{{ $product->name }}"}]}
</script>
<script type="application/ld+json">
{"@@context":"https://schema.org","@type":"FAQPage","mainEntity":[@foreach($faqs as $f){"@type":"Question","name":"{{ $f['q'] }}","acceptedAnswer":{"@type":"Answer","text":"{{ $f['a'] }}"}}{{ !$loop->last ? ',' : '' }}@endforeach]}
</script>
@endpush
@section('content')
<nav class="crumbs"><a href="{{ route('home') }}">Home</a> › <a href="{{ route('category', $product->category) }}">{{ $product->category->name_bn }}</a> › {{ $product->name }}</nav>
<section class="product-detail">
  <div class="pd-media"><img src="{{ $product->image }}" alt="{{ $product->name }}" width="600" height="600">@if($product->badge)<span class="badge">{{ $product->badge }}</span>@endif</div>
  <div class="pd-info">
    <h1>{{ $product->name_bn }} · {{ $product->name }}</h1>
    <p class="rating">★ {{ $product->rating }} · {{ number_format($product->sold_count) }}+ sold · {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</p>
    @if($product->stock > 0 && $product->stock <= 15)<p class="low-stock">🔥 Hurry — only {{ $product->stock }} left in stock!</p>@endif
    <form method="POST" action="{{ route('cart.add') }}" id="buy-form">@csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      @if($product->variants->count())
      <fieldset class="variants"><legend>সাইজ / ওজন বেছে নিন</legend>
        @foreach($product->variants as $i => $v)
        <label class="variant"><input type="radio" name="variant_label" value="{{ $v->label }}" data-price="{{ $v->price }}" @checked($i===0)> {{ $v->label }} — ৳{{ number_format($v->price) }}</label>
        @endforeach
      </fieldset>@endif
      <p class="pd-price">৳<span id="pd-price">{{ number_format($product->price) }}</span> @if($product->compare_price)<del>৳{{ number_format($product->compare_price) }}</del> <span class="save">Save {{ $product->discountPercent() }}%</span>@endif</p>
      <label class="qty">পরিমাণ <input type="number" name="quantity" value="1" min="1" max="20"></label>
      <div class="pd-actions"><button class="btn btn-primary" type="submit" @disabled($product->stock<=0)>কার্টে যোগ করুন</button><button class="btn btn-accent" type="submit" name="buy_now" value="1" @disabled($product->stock<=0)>এখনই কিনুন · Buy Now</button></div>
    </form>
    <div class="pd-desc">{!! nl2br(e($product->description)) !!}</div>
    <ul class="trust"><li>🚚 ঢাকায় ৳৭০ · বাইরে ৳১৩০ · ৳২,০০০+ ফ্রি</li><li>💵 Cash on Delivery available</li><li>🛡️ ১০০% খাঁটি গ্যারান্টি — ভেজাল প্রমাণিত হলে টাকা ফেরত</li></ul>
    @auth<form method="POST" action="{{ route('wishlist.toggle', $product) }}">@csrf<button class="btn btn-ghost" type="submit">{{ in_array($product->id, $wishlistIds ?? []) ? '❤️ Wishlist-এ আছে' : '🤍 Wishlist-এ রাখুন' }}</button></form>@endauth
  </div>
</section>
<section class="section"><h2>সাধারণ জিজ্ঞাসা · FAQ</h2>
  <div class="faq">@foreach($faqs as $f)<details><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>@endforeach</div>
</section>
<section class="section"><h2>Related Products · আরও দেখুন</h2><div class="grid">@foreach($related as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div></section>
@if($recentProducts->count())<section class="section"><h2>Recently Viewed · সম্প্রতি দেখেছেন</h2><div class="grid">@foreach($recentProducts as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div></section>@endif
<div class="sticky-buy"><span class="sticky-price">৳<span id="sticky-price">{{ number_format($product->price) }}</span></span><button class="btn btn-accent" type="button" onclick="document.getElementById('buy-form').requestSubmit()">এখনই কিনুন · Buy Now</button></div>
<script>document.querySelectorAll('input[name=variant_label]').forEach(r=>r.addEventListener('change',()=>{document.getElementById('pd-price').textContent=Number(r.dataset.price).toLocaleString('en-IN');var sp=document.getElementById('sticky-price');if(sp)sp.textContent=Number(r.dataset.price).toLocaleString('en-IN')}))</script>
@endsection

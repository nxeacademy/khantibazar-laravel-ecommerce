<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'খাঁটিবাজার — Khantibazar | খাঁটি অর্গানিক গ্রোসারি অনলাইনে')</title>
<meta name="description" content="@yield('meta_description', 'Khantibazar (খাঁটিবাজার) — Bangladesh\'s trusted online shop for pure honey, cold-pressed oils, ghee, spices, dates and organic groceries. Cash on delivery nationwide.')">
<meta name="theme-color" content="#3730A3">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="@yield('og_type','website')">
<meta property="og:site_name" content="Khantibazar">
<meta property="og:title" content="@yield('title', 'খাঁটিবাজার — Khantibazar')">
<meta property="og:description" content="@yield('meta_description', 'Pure & organic groceries delivered to your door across Bangladesh.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('images/og-khantibazar.svg'))">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script type="application/ld+json">
{"@@context":"https://schema.org","@graph":[{"@type":"Organization","name":"Khantibazar","url":"{{ url('/') }}","logo":"{{ asset('images/placeholder.svg') }}"},{"@type":"WebSite","name":"Khantibazar","url":"{{ url('/') }}","potentialAction":{"@type":"SearchAction","target":"{{ url('/shop') }}?q={query}","query-input":"required name=query"}},{"@type":"Store","name":"Khantibazar","address":{"@type":"PostalAddress","addressLocality":"Dhaka","addressCountry":"BD"},"currenciesAccepted":"BDT","paymentAccepted":"Cash on Delivery, bKash, Cards"}]}
</script>
@stack('schema')
</head>
<body>
<header class="site-header">
  <div class="topbar"><span>🚚 সারা দেশে ডেলিভারি · ৳২,০০০+ অর্ডারে ডেলিভারি ফ্রি</span><a href="{{ route('track') }}">Track Order</a></div>
  <div class="header-main container">
    <a class="logo" href="{{ route('home') }}"><span class="logo-mark">খাঁ</span> খাঁটিবাজার <small>KHANTIBAZAR</small></a>
    <form class="search" action="{{ route('shop') }}" method="GET" role="search">
      <input type="search" name="q" value="{{ request('q') }}" placeholder="মধু, সরিষার তেল, খেজুর খুঁজুন…" aria-label="Search products">
      <button type="submit" aria-label="Search">🔍</button>
    </form>
    <nav class="header-actions">
      <a href="{{ route('offers') }}">অফার</a>
      <a href="{{ route('cart.index') }}">কার্ট @if(session('cart'))<span class="count">{{ collect(session('cart'))->sum('quantity') }}</span>@endif</a>
      @auth <a href="{{ route('account.wishlist') }}">❤️ Wishlist</a> <a href="{{ route('account.index') }}">আমার অ্যাকাউন্ট</a>
      <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button class="link-btn" type="submit">Logout</button></form>
      @else <a href="{{ route('login') }}">লগইন</a> @endauth
    </nav>
  </div>
  <nav class="catnav container" aria-label="Categories">
    <a href="{{ route('shop') }}">সব পণ্য</a>
    @foreach($navCategories ?? [] as $c)<a href="{{ route('category', $c) }}">{{ $c->name_bn }}</a>@endforeach
  </nav>
</header>
@if(session('success'))<div class="flash container">{{ session('success') }}</div>@endif
@if(session('error'))<div class="flash flash-error container">{{ session('error') }}</div>@endif
<main class="container">@yield('content')</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div><h4>খাঁটিবাজার</h4><p>খাঁটি, ভেজালমুক্ত ও অর্গানিক খাবার — সরাসরি উৎস থেকে আপনার দরজায়।</p><p>ঢাকা, বাংলাদেশ · হটলাইন: 09600-000000 (demo) · support@khantibazar.example</p></div>
    <div><h4>কাস্টমার কেয়ার</h4><a href="{{ route('track') }}">Track Your Order</a><a href="{{ route('account.orders') }}">My Orders</a><a href="{{ route('offers') }}">Offers</a></div>
    <div><h4>পেমেন্ট</h4><p>Cash on Delivery · bKash · SSLCommerz (cards)</p><p>ডেলিভারি: ঢাকায় ৳৭০ · ঢাকার বাইরে ৳১৩০ · ৳২,০০০+ ফ্রি</p></div>
  </div>
  <p class="copyright">© {{ date('Y') }} Khantibazar — Demo store. Product data is sample content.</p>
</footer>
<nav class="bottom-nav" aria-label="Mobile">
  <a href="{{ route('home') }}">🏠<span>Home</span></a>
  <a href="{{ route('shop') }}">🛍️<span>Shop</span></a>
  <a href="{{ route('cart.index') }}">🛒<span>Cart</span></a>
  <a href="{{ route('track') }}">📦<span>Track</span></a>
  <a href="{{ route('account.index') }}">👤<span>Account</span></a>
</nav>
<div class="qv-modal" id="qv-modal" hidden role="dialog" aria-modal="true" aria-label="Quick view">
  <div class="qv-backdrop" data-qv-close></div>
  <div class="qv-box">
    <button class="qv-close" data-qv-close aria-label="Close">✕</button>
    <img id="qv-img" src="" alt="" width="400" height="400">
    <h3 id="qv-name"></h3><p class="rating" id="qv-rating"></p><p class="price" id="qv-price"></p>
    <p class="qv-stock" id="qv-stock"></p>
    <a class="btn btn-primary btn-block" id="qv-link" href="#">সম্পূর্ণ বিবরণ দেখুন · View Product</a>
  </div>
</div>
<script>
document.querySelectorAll('[data-qv]').forEach(function(b){ b.addEventListener('click', function(){
  var m = document.getElementById('qv-modal');
  document.getElementById('qv-img').src = b.dataset.img;
  document.getElementById('qv-name').textContent = b.dataset.name;
  document.getElementById('qv-price').textContent = b.dataset.price;
  document.getElementById('qv-rating').textContent = b.dataset.rating;
  document.getElementById('qv-stock').textContent = Number(b.dataset.stock) > 0 ? (Number(b.dataset.stock) <= 15 ? 'Hurry — only ' + b.dataset.stock + ' left in stock' : 'In stock') : 'Out of stock';
  document.getElementById('qv-link').href = b.dataset.url;
  m.hidden = false;
});});
document.querySelectorAll('[data-qv-close]').forEach(function(el){ el.addEventListener('click', function(){ document.getElementById('qv-modal').hidden = true; }); });
document.addEventListener('keydown', function(e){ if (e.key === 'Escape') document.getElementById('qv-modal').hidden = true; });
</script>
@stack('scripts')
</body>
</html>

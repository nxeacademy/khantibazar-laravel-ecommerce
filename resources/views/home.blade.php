@extends('layouts.app')
@section('title','খাঁটিবাজার — Khantibazar | খাঁটি মধু, তেল, ঘি, মসলা ও অর্গানিক গ্রোসারি')
@section('content')
<section class="hero">
  <div class="hero-text">
    <p class="eyebrow">১০০% খাঁটি · ভেজালমুক্ত</p>
    <h1>ঘরের জন্য খাঁটি বাজার,<br>এবার <span class="hl">খাঁটিবাজারে</span></h1>
    <p>সরাসরি চাষি ও বিশ্বস্ত উৎস থেকে সংগ্রহ করা মধু, সরিষার তেল, গাওয়া ঘি, মসলা আর খেজুর — প্রতিটি ব্যাচ কোয়ালিটি চেক করে পাঠানো হয়।</p>
    <div class="hero-cta"><a class="btn btn-accent" href="{{ route('shop') }}">এখনই কিনুন</a><a class="btn btn-ghost" href="{{ route('offers') }}">আজকের অফার</a></div>
    <ul class="trust"><li>✅ Cash on Delivery</li><li>✅ Quality Checked</li><li>✅ Easy Replacement</li></ul>
  </div>
  <div class="hero-art" aria-hidden="true"><div class="hero-circle">খাঁ</div><p>খাঁটি · Pure · Trusted</p></div>
</section>
<section class="section"><h2>Featured Categories · জনপ্রিয় ক্যাটাগরি</h2>
  <div class="cat-grid">@foreach($categories as $c)
    <a class="cat-card" href="{{ route('category', $c) }}"><span class="cat-initial">{{ mb_substr($c->name_bn, 0, 1) }}</span><strong>{{ $c->name_bn }}</strong><small>{{ $c->name }} · {{ $c->products_count }}টি পণ্য</small></a>
  @endforeach</div>
</section>
<section class="section"><h2>Featured Products · নির্বাচিত পণ্য</h2>
  <div class="grid">@foreach($featured as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
</section>
<section class="section"><h2>Top Selling Products · সবচেয়ে বেশি বিক্রিত</h2>
  <div class="grid">@foreach($topSelling as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
</section>
<section class="section band"><h2>Why Khantibazar? কেন আমরাই সেরা</h2>
  <div class="why"><div><h3>🔬 Batch-wise Quality Check</h3><p>প্রতিটি লট ডিসপ্যাচের আগে পরীক্ষা করা হয়।</p></div><div><h3>💵 COD + bKash + Card</h3><p>পণ্য হাতে পেয়ে টাকা দিন, অথবা অনলাইনে পে করুন।</p></div><div><h3>📦 Live Order Tracking</h3><p>অর্ডার নম্বর দিয়েই দেখুন আপনার পার্সেল কোথায় আছে।</p></div><div><h3>↩️ Damaged? Instant Replacement</h3><p>ভাঙা বা নষ্ট পণ্যে দ্রুত রিপ্লেসমেন্ট গ্যারান্টি।</p></div></div>
</section>
<section class="section"><h2>New Arrivals · নতুন এসেছে</h2>
  <div class="grid">@foreach($newArrivals as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
</section>
@if($recentlyViewed->count())
<section class="section"><h2>Recently Viewed · সম্প্রতি দেখেছেন</h2>
  <div class="grid">@foreach($recentlyViewed as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
</section>
@endif
<section class="section"><h2>Customer Love · কাস্টমারদের কথা</h2>
  <div class="reviews">
    <blockquote>"ঘি টা একদম গ্রামের বাড়ির মতো খাঁটি। বাবা খুব খুশি হয়েছেন।" <footer>— রুমানা আক্তার, গৃহিণী, ঢাকা</footer></blockquote>
    <blockquote>"দ্বিতীয়বার অর্ডার করলাম — কোয়ালিটি আর ডেলিভারি দুটোই দারুণ।" <footer>— তানভীর হাসান, চাকরিজীবী, চট্টগ্রাম</footer></blockquote>
    <blockquote>"খেজুরগুলো ছিল একদম ফ্রেশ। ট্র্যাকিং সিস্টেমটা খুবই সুবিধাজনক।" <footer>— শারমিন সুলতানা, উদ্যোক্তা, সিলেট</footer></blockquote>
  </div>
  <p class="demo-note">* Demo testimonials written for this sample store.</p>
</section>
@endsection

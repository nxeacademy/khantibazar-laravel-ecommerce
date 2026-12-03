@extends('layouts.app')
@section('title','আমার Wishlist | খাঁটিবাজার')
@section('content')
<section class="section"><h1>❤️ আমার Wishlist</h1>
@if($products->count())<div class="grid">@foreach($products as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
@else<p class="empty">Wishlist এখনো খালি। পণ্যের ❤ বাটনে ক্লিক করে পছন্দের পণ্য যোগ করুন। <a href="{{ route('shop') }}">Shop now</a></p>@endif
</section>
@endsection

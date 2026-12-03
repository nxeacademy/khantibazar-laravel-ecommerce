@extends('layouts.app')
@section('title', ($activeCategory ? $activeCategory->name_bn.' — '.$activeCategory->name : 'সব পণ্য — Shop').' | খাঁটিবাজার')
@section('meta_description','Buy '.($activeCategory ? $activeCategory->name : 'pure organic groceries').' online in Bangladesh from Khantibazar with cash on delivery.')
@section('content')
<section class="section">
  <h1>{{ $activeCategory ? $activeCategory->name_bn.' · '.$activeCategory->name : 'সব পণ্য · Shop All' }}</h1>
  <form class="filters" method="GET" action="{{ $activeCategory ? route('category', $activeCategory) : route('shop') }}">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products…" aria-label="Search">
    <label>সর্বোচ্চ দাম <input type="number" name="max_price" value="{{ request('max_price') }}" min="50" step="50" placeholder="10000"></label>
    <label>Sort <select name="sort_by">
      <option value="1" @selected(request('sort_by')==1)>Newest</option>
      <option value="2" @selected(request('sort_by')==2)>Price: Low → High</option>
      <option value="3" @selected(request('sort_by')==3)>Price: High → Low</option>
      <option value="4" @selected(request('sort_by')==4)>Best Selling</option>
    </select></label>
    <button class="btn btn-primary" type="submit">Filter</button>
  </form>
  <div class="chip-row">@foreach($categories as $c)<a class="chip {{ $activeCategory && $activeCategory->id===$c->id ? 'active' : '' }}" href="{{ route('category', $c) }}">{{ $c->name_bn }}</a>@endforeach</div>
  @if($products->count())<div class="grid">@foreach($products as $p)<x-product-card :product="$p" :wishlistIds="$wishlistIds"/>@endforeach</div>
  <div class="pagination">{{ $products->links() }}</div>
  @else<p class="empty">কোনো পণ্য পাওয়া যায়নি। Try a different search or filter.</p>@endif
</section>
@endsection

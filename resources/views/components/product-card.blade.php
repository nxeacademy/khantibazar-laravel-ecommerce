@props(['product'])
<article class="card">
  <a href="{{ route('product', $product) }}" class="card-media">
    <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy" width="400" height="400">
    @if($product->badge)<span class="badge">{{ $product->badge }}</span>@endif
    @if($product->discountPercent())<span class="badge badge-off">Save {{ $product->discountPercent() }}%</span>@endif
  </a>
  <div class="card-body">
    <p class="card-cat">{{ $product->category->name_bn ?? $product->category->name }}</p>
    <h3><a href="{{ route('product', $product) }}">{{ $product->name_bn }} · {{ $product->name }}</a></h3>
    <p class="rating">★ {{ $product->rating }} · {{ number_format($product->sold_count) }} sold</p>
    <p class="price">৳{{ number_format($product->price) }} @if($product->compare_price)<del>৳{{ number_format($product->compare_price) }}</del>@endif</p>
    <form method="POST" action="{{ route('cart.add') }}">@csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      @if($product->variants->count())<input type="hidden" name="variant_label" value="{{ $product->variants->first()->label }}">@endif
      <button class="btn btn-primary btn-block" type="submit">কার্টে যোগ করুন · Add to Cart</button>
    </form>
  </div>
</article>

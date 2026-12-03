@props(['product', 'wishlistIds' => []])
<article class="card">
  <a href="{{ route('product', $product) }}" class="card-media">
    <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="400" height="400">
    @if($product->badge)<span class="badge">{{ $product->badge }}</span>@endif
    @if($product->discountPercent())<span class="badge badge-off">Save {{ $product->discountPercent() }}%</span>@endif
    @if($product->stock > 0 && $product->stock <= 15)<span class="badge badge-stock">Only {{ $product->stock }} left</span>@endif
    @if($product->stock <= 0)<span class="badge badge-out">Out of Stock</span>@endif
  </a>
  @auth
  <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="wish-form">@csrf
    <button type="submit" class="wish-btn {{ in_array($product->id, $wishlistIds ?? []) ? 'active' : '' }}" aria-label="Toggle wishlist for {{ $product->name }}" title="Wishlist">{{ in_array($product->id, $wishlistIds ?? []) ? '❤️' : '🤍' }}</button>
  </form>
  @endauth
  <div class="card-body">
    <p class="card-cat">{{ $product->category->name_bn ?? $product->category->name }}</p>
    <h3><a href="{{ route('product', $product) }}">{{ $product->name_bn }} · {{ $product->name }}</a></h3>
    <p class="rating">★ {{ $product->rating }} · {{ number_format($product->sold_count) }} sold</p>
    <p class="price">৳{{ number_format($product->price) }} @if($product->compare_price)<del>৳{{ number_format($product->compare_price) }}</del>@endif</p>
    <div class="card-actions">
      <button type="button" class="btn btn-ghost qv-btn" data-qv data-name="{{ $product->name_bn }} · {{ $product->name }}" data-price="৳{{ number_format($product->price) }}" data-img="{{ $product->image }}" data-rating="★ {{ $product->rating }} · {{ number_format($product->sold_count) }} sold" data-url="{{ route('product', $product) }}" data-stock="{{ $product->stock }}">Quick View</button>
      <form method="POST" action="{{ route('cart.add') }}">@csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        @if($product->variants->count())<input type="hidden" name="variant_label" value="{{ $product->variants->first()->label }}">@endif
        <button class="btn btn-primary btn-block" type="submit" @disabled($product->stock <= 0)>{{ $product->stock <= 0 ? 'স্টকে নেই' : 'কার্টে যোগ করুন' }}</button>
      </form>
    </div>
  </div>
</article>

{!! '<'.'?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url><loc>{{ url('/') }}</loc><priority>1.0</priority></url>
<url><loc>{{ route('shop') }}</loc><priority>0.9</priority></url>
<url><loc>{{ route('offers') }}</loc><priority>0.8</priority></url>
<url><loc>{{ route('track') }}</loc><priority>0.6</priority></url>
@foreach($categories as $c)<url><loc>{{ route('category', $c) }}</loc><lastmod>{{ $c->updated_at->toDateString() }}</lastmod><priority>0.8</priority></url>@endforeach
@foreach($products as $p)<url><loc>{{ route('product', $p) }}</loc><lastmod>{{ $p->updated_at->toDateString() }}</lastmod><priority>0.7</priority></url>@endforeach
</urlset>

<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Product;
class HomeController extends Controller {
    public function index() {
        $recentIds = session('recently_viewed', []);
        $recentlyViewed = $recentIds ? Product::where('is_active', true)->whereIn('id', $recentIds)->with(['variants','category'])->get()->sortBy(fn($p) => array_search($p->id, $recentIds))->take(4)->values() : collect();
        return view('home', [
            'categories' => Category::where('is_active', true)->withCount(['products' => fn($q) => $q->where('is_active', true)])->orderBy('sort_order')->get(),
            'featured' => Product::where('is_active', true)->where('is_featured', true)->with(['variants','category'])->take(8)->get(),
            'topSelling' => Product::where('is_active', true)->orderByDesc('sold_count')->with(['variants','category'])->take(8)->get(),
            'newArrivals' => Product::where('is_active', true)->latest()->with(['variants','category'])->take(4)->get(),
            'recentlyViewed' => $recentlyViewed,
            'wishlistIds' => auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->all() : [],
        ]);
    }
    public function offers() {
        $products = Product::where('is_active', true)->whereNotNull('compare_price')->with(['variants','category'])->paginate(12);
        return view('offers', ['products'=>$products, 'campaignEnds'=>now()->endOfWeek()->endOfDay()->timestamp * 1000, 'wishlistIds'=>auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->all() : []]);
    }
    public function sitemap() {
        $products = Product::where('is_active', true)->get(); $categories = Category::where('is_active', true)->get();
        return response()->view('sitemap', compact('products','categories'))->header('Content-Type','text/xml');
    }
}

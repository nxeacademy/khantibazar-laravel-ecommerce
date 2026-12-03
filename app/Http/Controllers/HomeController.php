<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Product;
class HomeController extends Controller {
    public function index() {
        return view('home', [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'featured' => Product::where('is_active', true)->where('is_featured', true)->with('variants')->take(8)->get(),
            'topSelling' => Product::where('is_active', true)->orderByDesc('sold_count')->with('variants')->take(8)->get(),
            'newArrivals' => Product::where('is_active', true)->latest()->with('variants')->take(4)->get(),
        ]);
    }
    public function offers() {
        $products = Product::where('is_active', true)->whereNotNull('compare_price')->with('variants')->paginate(12);
        return view('offers', compact('products'));
    }
    public function sitemap() {
        $products = Product::where('is_active', true)->get(); $categories = Category::where('is_active', true)->get();
        return response()->view('sitemap', compact('products','categories'))->header('Content-Type','text/xml');
    }
}

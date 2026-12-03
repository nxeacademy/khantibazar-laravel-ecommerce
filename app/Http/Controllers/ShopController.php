<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Product; use Illuminate\Http\Request;
class ShopController extends Controller {
    public function index(Request $request, ?Category $category = null) {
        $q = Product::where('is_active', true)->with('variants');
        if ($category) $q->where('category_id', $category->id);
        if ($request->filled('q')) $q->where(fn($x) => $x->where('name','like','%'.$request->q.'%')->orWhere('name_bn','like','%'.$request->q.'%'));
        if ($request->filled('max_price')) $q->where('price','<=',(int)$request->max_price);
        match ((int) $request->input('sort_by', 1)) {
            2 => $q->orderBy('price'),
            3 => $q->orderByDesc('price'),
            4 => $q->orderByDesc('sold_count'),
            default => $q->latest(),
        };
        return view('shop', ['products' => $q->paginate(12)->withQueryString(), 'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(), 'activeCategory' => $category]);
    }
    public function show(Product $product) {
        abort_unless($product->is_active, 404);
        $related = Product::where('is_active', true)->where('category_id', $product->category_id)->where('id','!=',$product->id)->with('variants')->take(4)->get();
        return view('product', ['product' => $product->load('variants','category'), 'related' => $related]);
    }
}

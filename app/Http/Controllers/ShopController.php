<?php
namespace App\Http\Controllers;
use App\Models\Category; use App\Models\Product; use Illuminate\Http\Request;
class ShopController extends Controller {
    private function wishlistIds(): array { return auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->all() : []; }
    public function index(Request $request, ?Category $category = null) {
        $q = Product::where('is_active', true)->with(['variants','category']);
        if ($category) $q->where('category_id', $category->id);
        if ($request->filled('q')) $q->where(fn($x) => $x->where('name','like','%'.$request->q.'%')->orWhere('name_bn','like','%'.$request->q.'%'));
        if ($request->filled('max_price')) $q->where('price','<=',(int)$request->max_price);
        match ((int) $request->input('sort_by', 1)) {
            2 => $q->orderBy('price'),
            3 => $q->orderByDesc('price'),
            4 => $q->orderByDesc('sold_count'),
            default => $q->latest(),
        };
        return view('shop', ['products' => $q->paginate(12)->withQueryString(), 'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(), 'activeCategory' => $category, 'wishlistIds' => $this->wishlistIds()]);
    }
    public function show(Product $product) {
        abort_unless($product->is_active, 404);
        $recent = collect(session('recently_viewed', []))->prepend($product->id)->unique()->take(8)->values()->all();
        session(['recently_viewed' => $recent]);
        $related = Product::where('is_active', true)->where('category_id', $product->category_id)->where('id','!=',$product->id)->with(['variants','category'])->take(4)->get();
        $recentProducts = Product::where('is_active', true)->whereIn('id', array_diff($recent, [$product->id]))->with(['variants','category'])->take(4)->get();
        $faqs = [
            ['q'=>'ডেলিভারি পেতে কতদিন লাগবে?', 'a'=>'ঢাকার ভিতরে সাধারণত ২৪–৪৮ ঘণ্টা এবং ঢাকার বাইরে ২–৪ কর্মদিবসের মধ্যে ডেলিভারি দেওয়া হয়। অর্ডারের পর ট্র্যাকিং নম্বর দিয়ে লাইভ স্ট্যাটাস দেখা যায়।'],
            ['q'=>'Cash on Delivery আছে কি?', 'a'=>'হ্যাঁ। পণ্য হাতে পেয়ে যাচাই করে তারপর টাকা পরিশোধ করতে পারবেন। bKash ও কার্ড পেমেন্টও গ্রহণ করা হয়।'],
            ['q'=>'পণ্য নষ্ট বা ভুল এলে কী হবে?', 'a'=>'ডেলিভারির সময় ক্ষতিগ্রস্ত বা ভুল পণ্য এলে আমাদের হটলাইনে জানালেই দ্রুত রিপ্লেসমেন্ট পাঠানো হয় — অতিরিক্ত খরচ ছাড়াই।'],
        ];
        return view('product', ['product' => $product->load('variants','category'), 'related' => $related, 'recentProducts' => $recentProducts, 'faqs' => $faqs, 'wishlistIds' => $this->wishlistIds()]);
    }
}

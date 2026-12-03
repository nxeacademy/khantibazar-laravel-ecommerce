<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Category; use App\Models\Order; use App\Models\Product; use App\Models\User;
class DashboardController extends Controller {
    public function index() {
        return view('admin.dashboard', ['orders'=>Order::count(),'revenue'=>Order::where('status','!=','cancelled')->sum('total'),'products'=>Product::count(),'customers'=>User::where('is_admin', false)->count(),'recent'=>Order::latest()->take(8)->get()]);
    }
    public function products() { return view('admin.products', ['products'=>Product::with('category')->latest()->paginate(15), 'categories'=>Category::all()]); }
    public function storeProduct(\Illuminate\Http\Request $r) {
        $d = $r->validate(['name'=>'required|string|max:160','category_id'=>'required|exists:categories,id','price'=>'required|integer|min:1','compare_price'=>'nullable|integer|gt:price','stock'=>'nullable|integer|min:0','badge'=>'nullable|string|max:40','description'=>'nullable|string']);
        $d['slug'] = \Illuminate\Support\Str::slug($d['name']).'-'.uniqid(); $d['image'] = '/images/placeholder.svg';
        Product::create($d); return back()->with('success','Product added.');
    }
    public function deleteProduct(Product $product) { $product->delete(); return back()->with('success','Product deleted.'); }
    public function categories() { return view('admin.categories', ['categories'=>Category::withCount('products')->orderBy('sort_order')->get()]); }
    public function storeCategory(\Illuminate\Http\Request $r) {
        $d = $r->validate(['name'=>'required|string|max:120','name_bn'=>'nullable|string|max:120']);
        $d['slug'] = \Illuminate\Support\Str::slug($d['name']).'-'.uniqid(); Category::create($d); return back()->with('success','Category added.');
    }
    public function orders() { return view('admin.orders', ['orders'=>Order::with('items')->latest()->paginate(15)]); }
    public function updateOrder(\Illuminate\Http\Request $r, Order $order) {
        $d = $r->validate(['status'=>'required|in:'.implode(',', Order::STATUSES),'payment_status'=>'required|in:unpaid,paid,refunded']);
        $order->update($d); return back()->with('success','Order '.$order->order_number.' updated.');
    }
    public function customers() { return view('admin.customers', ['customers'=>User::where('is_admin', false)->withCount('orders')->latest()->paginate(15)]); }
}

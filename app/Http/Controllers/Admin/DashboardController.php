<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Category; use App\Models\Order; use App\Models\Product; use App\Models\User; use Illuminate\Support\Facades\Cache;
class DashboardController extends Controller {
    public function index() {
        return view('admin.dashboard', [
            'orders'=>Order::count(),
            'revenue'=>Order::where('status','!=','cancelled')->sum('total'),
            'weekRevenue'=>Order::where('status','!=','cancelled')->where('created_at','>=',now()->subDays(7))->sum('total'),
            'weekOrders'=>Order::where('created_at','>=',now()->subDays(7))->count(),
            'products'=>Product::count(),'customers'=>User::where('is_admin', false)->count(),
            'recent'=>Order::latest()->take(8)->get(),
            'lowStock'=>Product::where('is_active', true)->where('stock','<=',15)->with('category')->orderBy('stock')->take(8)->get(),
        ]);
    }
    public function products() { return view('admin.products', ['products'=>Product::with('category')->latest()->paginate(15), 'categories'=>Category::all()]); }
    public function storeProduct(\Illuminate\Http\Request $r) {
        $d = $r->validate(['name'=>'required|string|max:160','category_id'=>'required|exists:categories,id','price'=>'required|integer|min:1','compare_price'=>'nullable|integer|gt:price','stock'=>'nullable|integer|min:0','badge'=>'nullable|string|max:40','description'=>'nullable|string']);
        $d['slug'] = \Illuminate\Support\Str::slug($d['name']).'-'.uniqid(); $d['image'] = '/images/placeholder.svg';
        Product::create($d); Cache::forget('nav_categories'); return back()->with('success','Product added.');
    }
    public function deleteProduct(Product $product) { $product->delete(); return back()->with('success','Product deleted.'); }
    public function categories() { return view('admin.categories', ['categories'=>Category::withCount('products')->orderBy('sort_order')->get()]); }
    public function storeCategory(\Illuminate\Http\Request $r) {
        $d = $r->validate(['name'=>'required|string|max:120','name_bn'=>'nullable|string|max:120']);
        $d['slug'] = \Illuminate\Support\Str::slug($d['name']).'-'.uniqid(); Category::create($d); Cache::forget('nav_categories'); return back()->with('success','Category added.');
    }
    public function orders(\Illuminate\Http\Request $r) {
        $q = Order::with('items')->latest();
        if ($r->filled('q')) $q->where(fn($x) => $x->where('order_number','like','%'.$r->q.'%')->orWhere('phone','like','%'.$r->q.'%')->orWhere('customer_name','like','%'.$r->q.'%'));
        if ($r->filled('status')) $q->where('status', $r->status);
        return view('admin.orders', ['orders'=>$q->paginate(15)->withQueryString()]);
    }
    public function updateOrder(\Illuminate\Http\Request $r, Order $order) {
        $d = $r->validate(['status'=>'required|in:'.implode(',', Order::STATUSES),'payment_status'=>'required|in:unpaid,paid,refunded']);
        $order->update($d); return back()->with('success','Order '.$order->order_number.' updated.');
    }
    public function customers() { return view('admin.customers', ['customers'=>User::where('is_admin', false)->withCount('orders')->latest()->paginate(15)]); }
}

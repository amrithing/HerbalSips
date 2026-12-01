<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, Order, Product, User};
use Illuminate\Http\Request;
class AdminController extends Controller {
    public function dashboard() {
        return view('admin.dashboard', [
            'revenue' => Order::where('payment_status', 'paid')->sum('total'), 'orders' => Order::count(), 'users' => User::where('is_admin', false)->count(),
            'products' => Product::count(), 'low' => Product::where('stock', '<=', 5)->get(),
            'daily' => Order::where('payment_status', 'paid')->selectRaw('date(created_at) d, sum(total) t')->groupBy('d')->orderByDesc('d')->limit(7)->get()->reverse()]);
    }
    public function products() { return view('admin.products', ['products' => Product::with('category')->latest()->paginate(15)]); }
    public function productForm(?Product $product = null) { return view('admin.product_form', ['product' => $product ?? new Product, 'categories' => Category::all()]); }
    public function productSave(Request $r, ?Product $product = null) {
        $d = $r->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'blend_notes' => 'nullable|string|max:255',
            'benefit' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);
        $d['is_new'] = $r->boolean('is_new');
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('products', 'public');
        $product ? $product->update($d) : Product::create($d);
        return redirect('/admin/products')->with('ok', 'Saved.');
    }
    public function productDelete(Product $product) { $product->delete(); return back()->with('ok', 'Deleted.'); }
    public function categories() { return view('admin.categories', ['categories' => Category::withCount('products')->get()]); }
    public function categorySave(Request $r) { Category::create($r->validate(['name' => 'required'])); return back(); }
    public function categoryDelete(Category $category) { $category->delete(); return back(); }
    public function orders() { return view('admin.orders', ['orders' => Order::with('user')->latest()->paginate(20)]); }
    public function orderUpdate(Request $r, Order $order) { $order->update($r->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled'])); return back(); }
    public function users() { return view('admin.users', ['users' => User::latest()->paginate(20)]); }
}

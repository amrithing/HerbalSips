<?php
namespace App\Http\Controllers;
use App\Models\{CartItem, Product, Wishlist};
use Illuminate\Http\Request;
class CartController extends Controller {
    public function index() { return view('cart', ['items' => auth()->user()->cartItems()->with('product')->get()]); }
    public function add(Request $r, Product $product) {
        $item = auth()->user()->cartItems()->firstOrCreate(['product_id' => $product->id], ['quantity' => 0]);
        $item->update(['quantity' => min($product->stock, $item->quantity + max(1, (int) $r->quantity))]);
        return back()->with('ok', 'Added to cart.');
    }
    public function update(Request $r, CartItem $item) { abort_unless($item->user_id == auth()->id(), 403); $item->update(['quantity' => max(1, min($item->product->stock, (int) $r->quantity))]); return back(); }
    public function remove(CartItem $item) { abort_unless($item->user_id == auth()->id(), 403); $item->delete(); return back(); }
    public function wishlist() { return view('wishlist', ['items' => auth()->user()->wishlist()->with('product')->get()]); }
    public function toggleWish(Product $product) {
        $w = Wishlist::where(['user_id' => auth()->id(), 'product_id' => $product->id]);
        $w->exists() ? $w->delete() : Wishlist::create(['user_id' => auth()->id(), 'product_id' => $product->id]);
        return back();
    }
}

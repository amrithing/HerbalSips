<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'featured' => Product::with('category')->orderByDesc('is_new')->orderBy('id')->take(8)->get(),
            'categories' => Category::with(['products' => fn ($query) => $query
                ->whereNotNull('image')
                ->orderBy('id')])
                ->take(4)
                ->get(),
            'wishlistedIds' => $this->wishlistedIds(),
        ]);
    }

    public function products(Request $r)
    {
        $query = Product::with('category')
            ->when($r->q, function ($x, $v) {
                $x->where(function ($sub) use ($v) {
                    $sub->where('name', 'like', "%$v%")
                        ->orWhere('blend_notes', 'like', "%$v%")
                        ->orWhere('description', 'like', "%$v%");
                });
            })
            ->when($r->category, fn ($x, $v) => $x->where('category_id', $v))
            ->when($r->benefit, fn ($x, $v) => $x->where('benefit', $v))
            ->when($r->price, function ($x, $v) {
                match ($v) {
                    'under-250' => $x->where('price', '<', 250),
                    '250-500' => $x->whereBetween('price', [250, 500]),
                    '500-plus' => $x->where('price', '>', 500),
                    default => null,
                };
            })
            ->when($r->min, fn ($x, $v) => $x->where('price', '>=', $v))
            ->when($r->max, fn ($x, $v) => $x->where('price', '<=', $v));

        match ($r->sort) {
            'low' => $query->orderBy('price'),
            'high' => $query->orderByDesc('price'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_new')->orderBy('id'),
        };

        $benefits = Product::whereNotNull('benefit')
            ->where('benefit', '!=', '')
            ->distinct()
            ->orderBy('benefit')
            ->pluck('benefit');

        return view('products', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::all(),
            'benefits' => $benefits,
            'wishlistedIds' => $this->wishlistedIds(),
        ]);
    }

    public function show(Product $product)
    {
        $product->load('category');
        $related = Product::with('category')
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_new')
            ->take(4)
            ->get();

        return view('show', [
            'product' => $product,
            'related' => $related,
            'wishlistedIds' => $this->wishlistedIds(),
        ]);
    }

    private function wishlistedIds(): array
    {
        if (! auth()->check()) {
            return [];
        }

        return auth()->user()->wishlist()->pluck('product_id')->all();
    }
}

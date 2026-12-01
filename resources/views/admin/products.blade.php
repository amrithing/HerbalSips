@extends('layouts.app')

@section('title', 'Admin Products — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px]">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h1 class="text-[32px] font-normal text-ink">Products</h1>
            <a href="/admin/products/create" class="bg-forest hover:bg-forest-dark text-white px-5 py-2.5 rounded-[4px] text-[13px] font-medium transition-colors">+ Add Product</a>
        </div>
        @include('admin.nav')

        <div class="bg-white border border-sage-border rounded-[4px] overflow-x-auto">
            <table class="w-full text-[14px]">
                <tr class="text-left border-b border-sage-border bg-sage/40 text-[11px] uppercase tracking-[0.7px] text-muted">
                    <th class="p-4">Name</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
                @foreach($products as $p)
                    <tr class="border-b border-sage-border last:border-b-0">
                        <td class="p-4">
                            <div class="font-medium text-ink">{{ $p->name }}</div>
                            @if($p->blend_notes)
                                <div class="text-[12px] text-muted">{{ $p->blend_notes }}</div>
                            @endif
                        </td>
                        <td class="p-4 text-muted">{{ $p->category->name }}</td>
                        <td class="p-4 text-ink">Rs.{{ number_format($p->price, 0) }}</td>
                        <td class="p-4 text-ink">{{ $p->stock }}</td>
                        <td class="p-4 flex justify-end gap-4">
                            <a href="/admin/products/{{ $p->id }}/edit" class="text-forest hover:underline">Edit</a>
                            <form method="POST" action="/admin/products/{{ $p->id }}" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </section>
@endsection

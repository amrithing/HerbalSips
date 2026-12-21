@extends('layouts.app')

@section('title', ($product->exists ? 'Edit' : 'Add').' Product — Herbal Sips')

@section('content')
    <section class="max-w-360 mx-auto px-6 lg:px-20 py-11">
        <h1 class="text-[32px] font-normal text-ink mb-6">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h1>
        @include('admin.nav')

        <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? '/admin/products/'.$product->id : '/admin/products' }}"
              class="bg-white border border-sage-border rounded-sm p-8 max-w-xl flex flex-col gap-4">
            @csrf
            @if($product->exists) @method('PUT') @endif

            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Name</label>
                <input name="name" value="{{ old('name', $product->name) }}" required placeholder="Moon Garden"
                       class="h-11 border border-sage-input rounded-sm px-3 text-[14px]">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Category</label>
                    <select name="category_id" class="h-11 border border-sage-input rounded-sm px-3 text-[14px] bg-white">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Wellness Benefit</label>
                    <input name="benefit" value="{{ old('benefit', $product->benefit) }}" placeholder="Sleep & Unwind"
                           class="h-11 border border-sage-input rounded-sm px-3 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Blend Notes</label>
                <input name="blend_notes" value="{{ old('blend_notes', $product->blend_notes) }}" placeholder="Chamomile · Lavender"
                       class="h-11 border border-sage-input rounded-sm px-3 text-[14px]">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Price (Rs.)</label>
                    <input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" required
                           class="h-11 border border-sage-input rounded-sm px-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Stock</label>
                    <input name="stock" type="number" value="{{ old('stock', $product->stock) }}" required
                           class="h-11 border border-sage-input rounded-sm px-3 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Description</label>
                <textarea name="description" rows="3" placeholder="Short tasting notes and blend description"
                          class="border border-sage-input rounded-sm p-3 text-[14px]">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Product Image</label>
                @if($product->hasUploadedImage())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name ?: 'Current product' }}"
                         class="w-full max-w-70 aspect-square object-cover rounded-sm border border-sage-border">
                @endif
                <input type="file" name="image" class="text-[13px] text-muted">
            </div>

            <label class="inline-flex items-center gap-2 text-[14px] text-ink">
                <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->exists ? $product->is_new : true)) class="accent-forest">
                <span>Mark with NEW badge</span>
            </label>

            <button type="submit" class="mt-2 h-12 bg-forest hover:bg-forest-dark text-white text-[13px] font-medium rounded-sm transition-colors">
                Save Product
            </button>
        </form>
    </section>
@endsection

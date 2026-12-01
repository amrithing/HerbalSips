@extends('layouts.app')

@section('title', 'Admin Categories — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px]">
        <h1 class="text-[32px] font-normal text-ink mb-6">Categories</h1>
        @include('admin.nav')

        <form method="POST" action="/admin/categories" class="flex gap-3 mb-6 max-w-md">
            @csrf
            <input name="name" required placeholder="New category name" class="flex-1 h-[44px] border border-sage-input bg-white rounded-[4px] px-3.5 text-[14px]">
            <button type="submit" class="h-[44px] bg-forest hover:bg-forest-dark text-white px-5 rounded-[4px] text-[13px] font-medium transition-colors">Add</button>
        </form>

        <div class="flex flex-col gap-2 max-w-2xl">
            @foreach($categories as $c)
                <div class="bg-white border border-sage-border rounded-[4px] p-4 flex items-center justify-between">
                    <div>
                        <span class="font-medium text-ink">{{ $c->name }}</span>
                        <span class="text-[12px] text-muted ml-2">({{ $c->products_count }} products)</span>
                    </div>
                    <form method="POST" action="/admin/categories/{{ $c->id }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 text-[13px] hover:underline">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
@endsection

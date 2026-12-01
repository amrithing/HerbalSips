@extends('layouts.app')

@section('title', 'Wishlist — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px] flex flex-col gap-8">
        <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
            <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
            <span class="text-subtle">/</span>
            <span class="font-semibold text-ink">Wishlist</span>
        </nav>

        <h1 class="text-[36px] lg:text-[44px] font-normal tracking-[-1px] text-ink">Saved Blends</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]">
            @forelse($items as $w)
                @php
                    $p = $w->product;
                    $wishlistedIds = $items->pluck('product_id')->all();
                @endphp
                @include('partials.card', ['p' => $p, 'wishlistedIds' => $wishlistedIds])
            @empty
                <div class="col-span-full bg-white border border-sage-border rounded-[4px] p-12 text-center flex flex-col items-center gap-4">
                    <p class="text-[16px] text-muted">Nothing saved yet.</p>
                    <a href="/products" class="bg-forest hover:bg-forest-dark text-white text-[13px] px-6 py-3 rounded-[4px] transition-colors">Explore Teas</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection

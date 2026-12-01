@extends('layouts.app')

@section('title', $product->name.' — Herbal Sips')

@section('content')
    @php
        $isWishlisted = in_array($product->id, $wishlistedIds ?? []);
    @endphp

    <section class="bg-ivory pt-[44px] pb-12">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] flex flex-col gap-[36px]">
            <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
                <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
                <span class="text-subtle">/</span>
                <a href="/products" class="text-muted hover:text-ink transition-colors">Shop</a>
                <span class="text-subtle">/</span>
                <span class="font-semibold text-ink">{{ $product->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-[64px] items-start">
                {{-- Left Product Visual --}}
                <div class="lg:col-span-7 relative h-[420px] lg:h-[488px] rounded-[4px] border border-sage-border overflow-hidden flex items-center justify-center"
                     style="background-color: {{ $product->cardTone() }};">
                    @if($product->hasUploadedImage())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center gap-[12px]">
                            <div class="bg-sage-tint w-[82px] h-[110px] rounded-[4px] pt-[20px] pb-[12px] px-[12px] flex flex-col items-center justify-between">
                                <img src="{{ asset('images/icons/wheat-off.svg') }}" width="28" height="28" alt="" class="shrink-0">
                                <div class="bg-ivory w-[44px] h-[20px] rounded-[2px]"></div>
                            </div>
                            <span class="text-[11px] text-subtle">Product image placeholder</span>
                        </div>
                    @endif

                    @if($product->is_new)
                        <span class="absolute top-[13px] left-[13px] bg-forest text-white text-[10px] font-bold tracking-[0.8px] uppercase px-[10px] py-[7px] rounded-[4px] leading-none">
                            New
                        </span>
                    @endif

                    <form method="POST" action="/wishlist/{{ $product->id }}" class="absolute top-[13px] right-[13px]">
                        @csrf
                        <button type="submit" title="{{ $isWishlisted ? 'Remove from wishlist' : 'Save to wishlist' }}"
                            class="size-[36px] rounded-full bg-white shadow-wishlist flex items-center justify-center hover:scale-105 transition-transform {{ $isWishlisted ? 'ring-1 ring-forest' : '' }}">
                            <img src="{{ asset('images/icons/heart.svg') }}" width="18" height="18" alt="Wishlist" class="block">
                        </button>
                    </form>
                </div>

                {{-- Right Product Details --}}
                <div class="lg:col-span-5 flex flex-col gap-6 pt-2">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-baseline justify-between gap-4">
                            <h1 class="text-[28px] lg:text-[32px] font-bold text-ink">{{ $product->name }}</h1>
                            <span class="text-[20px] font-semibold text-ink shrink-0">Rs.{{ number_format($product->price, 0) }}</span>
                        </div>
                        <p class="text-[13px] tracking-[0.2px] text-muted">
                            {{ $product->blend_notes ?: $product->category->name }}
                        </p>
                    </div>

                    @if($product->description)
                        <p class="text-[15px] leading-[1.6] text-muted">
                            {{ $product->description }}
                        </p>
                    @endif

                    <div class="border-t border-b border-sage-border py-4 flex flex-col gap-2 text-[13px]">
                        <div class="flex justify-between">
                            <span class="text-muted">Category</span>
                            <a href="/products?category={{ $product->category_id }}" class="text-ink font-medium hover:text-forest">{{ $product->category->name }}</a>
                        </div>
                        @if($product->benefit)
                            <div class="flex justify-between">
                                <span class="text-muted">Wellness benefit</span>
                                <span class="text-ink font-medium">{{ $product->benefit }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-muted">Availability</span>
                            <span class="font-medium {{ $product->stock > 0 ? 'text-forest' : 'text-red-600' }}">
                                {{ $product->stock > 0 ? $product->stock.' tins in stock' : 'Out of stock' }}
                            </span>
                        </div>
                    </div>

                    @if($product->stock > 0)
                        <form method="POST" action="/cart/add/{{ $product->id }}" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <div class="flex items-center border border-sage-input bg-white rounded-[4px] h-[49px] px-3 w-full sm:w-28 justify-between">
                                <label for="qty" class="text-[11px] uppercase tracking-[0.6px] text-subtle">Qty</label>
                                <input id="qty" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-12 text-right text-[14px] font-medium text-ink focus:outline-none">
                            </div>
                            <button type="submit" class="flex-1 h-[49px] bg-forest hover:bg-forest-dark transition-colors text-white text-[13px] font-medium rounded-[4px]">
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <div class="h-[49px] border border-sage-border bg-white text-muted text-[13px] rounded-[4px] flex items-center justify-center">
                            Currently Out of Stock
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if($related->count())
        <section class="bg-ivory border-t border-sage-border/60 py-14">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] flex flex-col gap-8">
                <div class="flex items-end justify-between">
                    <h2 class="text-[24px] font-bold text-ink">More Botanical Blends</h2>
                    <a href="/products" class="text-[14px] font-semibold text-ink hover:text-forest">View all teas →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]">
                    @foreach($related as $p)
                        @include('partials.card', ['p' => $p])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

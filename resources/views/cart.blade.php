@extends('layouts.app')

@section('title', 'Cart — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px] flex flex-col gap-8">
        <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
            <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
            <span class="text-subtle">/</span>
            <span class="font-semibold text-ink">Cart</span>
        </nav>

        <h1 class="text-[36px] lg:text-[44px] font-normal tracking-[-1px] text-ink">Your Cart</h1>

        @if($items->count())
            <div class="grid lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 flex flex-col gap-4">
                    @foreach($items as $i)
                        <div class="bg-white border border-sage-border rounded-[4px] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                            <a href="/products/{{ $i->product->id }}" class="w-20 h-24 rounded-[4px] border border-sage-border shrink-0 flex items-center justify-center overflow-hidden" style="background-color: {{ $i->product->cardTone() }};">
                                @if($i->product->hasUploadedImage())
                                    <img src="{{ $i->product->imageUrl() }}" alt="{{ $i->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset('images/icons/wheat-off.svg') }}" width="24" height="24" alt="">
                                @endif
                            </a>

                            <div class="flex-1 min-w-0">
                                <a href="/products/{{ $i->product->id }}" class="text-[16px] font-medium text-ink hover:text-forest transition-colors">{{ $i->product->name }}</a>
                                <p class="text-[12px] text-muted mt-0.5">{{ $i->product->blend_notes ?: $i->product->category->name }}</p>
                                <p class="text-[13px] text-ink mt-1">Rs.{{ number_format($i->product->price, 0) }} each</p>
                            </div>

                            <form method="POST" action="/cart/{{ $i->id }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $i->quantity }}" min="1" max="{{ max(1, $i->product->stock) }}"
                                       class="w-16 h-[40px] border border-sage-input rounded-[4px] px-2 text-center text-[13px] text-ink">
                                <button type="submit" class="h-[40px] px-3 border border-sage-border rounded-[4px] text-[12px] text-ink hover:border-forest transition-colors">
                                    Update
                                </button>
                            </form>

                            <div class="w-24 sm:text-right text-[15px] font-semibold text-ink">
                                Rs.{{ number_format($i->quantity * $i->product->price, 0) }}
                            </div>

                            <form method="POST" action="/cart/{{ $i->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-muted hover:text-red-600 text-[14px] px-2 py-1" aria-label="Remove item">✕</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4 bg-white border border-sage-border rounded-[4px] p-6 flex flex-col gap-5">
                    <h2 class="text-[18px] font-semibold text-ink">Order Summary</h2>
                    <div class="flex justify-between text-[14px] text-muted border-b border-sage-border pb-4">
                        <span>Subtotal</span>
                        <span class="text-ink font-semibold">Rs.{{ number_format($items->sum(fn ($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>
                    <div class="flex justify-between text-[16px] font-semibold text-ink">
                        <span>Total</span>
                        <span>Rs.{{ number_format($items->sum(fn ($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>
                    <a href="/checkout" class="w-full h-[48px] bg-forest hover:bg-forest-dark transition-colors text-white text-[13px] font-medium rounded-[4px] flex items-center justify-center">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white border border-sage-border rounded-[4px] p-12 text-center flex flex-col items-center gap-4">
                <p class="text-[16px] text-muted">Your cart is currently empty.</p>
                <a href="/products" class="bg-forest hover:bg-forest-dark text-white text-[13px] px-6 py-3 rounded-[4px] transition-colors">Browse All Teas</a>
            </div>
        @endif
    </section>
@endsection

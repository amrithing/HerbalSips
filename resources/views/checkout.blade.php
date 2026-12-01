@extends('layouts.app')

@section('title', 'Checkout — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px] flex flex-col gap-8">
        <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
            <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
            <span class="text-subtle">/</span>
            <a href="/cart" class="text-muted hover:text-ink transition-colors">Cart</a>
            <span class="text-subtle">/</span>
            <span class="font-semibold text-ink">Checkout</span>
        </nav>

        <h1 class="text-[36px] lg:text-[44px] font-normal tracking-[-1px] text-ink">Checkout</h1>

        <form method="POST" action="/checkout" class="grid lg:grid-cols-12 gap-8 items-start">
            @csrf
            <div class="lg:col-span-7 bg-white border border-sage-border rounded-[4px] p-6 lg:p-8 flex flex-col gap-5">
                <h2 class="text-[18px] font-semibold text-ink">Delivery Details</h2>
                <div class="flex flex-col gap-1.5">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Phone Number</label>
                    <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" required placeholder="98XXXXXXXX"
                           class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Delivery Address</label>
                    <textarea name="address" rows="3" required placeholder="Street, city, landmark"
                              class="border border-sage-input rounded-[4px] p-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">{{ old('address', auth()->user()->address) }}</textarea>
                </div>

                <h2 class="text-[18px] font-semibold text-ink pt-2">Payment Method</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="border border-sage-border rounded-[4px] p-4 flex items-center gap-3 cursor-pointer hover:border-forest">
                        <input type="radio" name="payment_method" value="esewa" checked class="accent-[#36513f]">
                        <div>
                            <div class="text-[14px] font-medium text-ink">eSewa Wallet</div>
                            <div class="text-[12px] text-muted">Instant online payment</div>
                        </div>
                    </label>
                    <label class="border border-sage-border rounded-[4px] p-4 flex items-center gap-3 cursor-pointer hover:border-forest">
                        <input type="radio" name="payment_method" value="cod" class="accent-[#36513f]">
                        <div>
                            <div class="text-[14px] font-medium text-ink">Cash on Delivery</div>
                            <div class="text-[12px] text-muted">Pay when tea arrives</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white border border-sage-border rounded-[4px] p-6 lg:p-8 flex flex-col gap-4">
                <h2 class="text-[18px] font-semibold text-ink">Order Summary</h2>
                <div class="flex flex-col gap-2.5 border-b border-sage-border pb-4">
                    @foreach($items as $i)
                        <div class="flex justify-between text-[14px]">
                            <span class="text-muted">{{ $i->product->name }} × {{ $i->quantity }}</span>
                            <span class="text-ink">Rs.{{ number_format($i->quantity * $i->product->price, 0) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between text-[16px] font-semibold text-ink">
                    <span>Total</span>
                    <span>Rs.{{ number_format($items->sum(fn ($i) => $i->quantity * $i->product->price), 0) }}</span>
                </div>
                <button type="submit" class="mt-2 w-full h-[48px] bg-forest hover:bg-forest-dark transition-colors text-white text-[13px] font-medium rounded-[4px]">
                    Place Order
                </button>
            </div>
        </form>
    </section>
@endsection

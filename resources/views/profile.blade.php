@extends('layouts.app')

@section('title', 'Account & Orders — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px] flex flex-col gap-8">
        <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
            <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
            <span class="text-subtle">/</span>
            <span class="font-semibold text-ink">Account</span>
        </nav>

        <h1 class="text-[36px] lg:text-[44px] font-normal tracking-[-1px] text-ink">My Account</h1>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <form method="POST" action="/profile" class="lg:col-span-4 bg-white border border-sage-border rounded-[4px] p-6 flex flex-col gap-4">
                @csrf
                @method('PUT')
                <h2 class="text-[18px] font-semibold text-ink">Profile Details</h2>
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Name</label>
                    <input name="name" value="{{ auth()->user()->name }}" required class="h-[44px] border border-sage-input rounded-[4px] px-3 text-[14px] text-ink focus:outline-none focus:border-forest">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Phone</label>
                    <input name="phone" value="{{ auth()->user()->phone }}" placeholder="Phone" class="h-[44px] border border-sage-input rounded-[4px] px-3 text-[14px] text-ink focus:outline-none focus:border-forest">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Address</label>
                    <textarea name="address" rows="3" placeholder="Address" class="border border-sage-input rounded-[4px] p-3 text-[14px] text-ink focus:outline-none focus:border-forest">{{ auth()->user()->address }}</textarea>
                </div>
                <button type="submit" class="h-[46px] bg-forest hover:bg-forest-dark text-white text-[13px] font-medium rounded-[4px] transition-colors">
                    Save Changes
                </button>
            </form>

            <div class="lg:col-span-8 flex flex-col gap-4">
                <h2 class="text-[18px] font-semibold text-ink">Order History</h2>
                @forelse($orders as $o)
                    <div class="bg-white border border-sage-border rounded-[4px] p-5 flex flex-col gap-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[15px] font-semibold text-ink">Order #{{ $o->id }}</span>
                            <span class="text-[12px] px-2.5 py-1 rounded-[4px] bg-sage text-ink">
                                {{ ucfirst($o->status) }} · {{ ucfirst($o->payment_status) }} ({{ strtoupper($o->payment_method) }})
                            </span>
                        </div>
                        <p class="text-[13px] text-muted">
                            {{ $o->items->map(fn ($i) => $i->product->name.' × '.$i->quantity)->implode(', ') }}
                        </p>
                        <div class="flex items-center justify-between pt-2 border-t border-sage-border text-[14px]">
                            <span class="text-subtle">{{ $o->created_at->format('M d, Y') }}</span>
                            <span class="font-semibold text-ink">Rs.{{ number_format($o->total, 0) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-sage-border rounded-[4px] p-8 text-center text-muted text-[14px]">
                        No orders placed yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

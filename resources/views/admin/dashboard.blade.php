@extends('layouts.app')

@section('title', 'Admin Dashboard — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px]">
        <h1 class="text-[32px] font-normal text-ink mb-6">Admin Dashboard</h1>
        @include('admin.nav')

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach([['Revenue','Rs. '.number_format($revenue)],['Orders',$orders],['Customers',$users],['Products',$products]] as [$l,$v])
                <div class="bg-white border border-sage-border rounded-[4px] p-5">
                    <div class="text-[11px] uppercase tracking-[0.7px] text-subtle">{{ $l }}</div>
                    <div class="text-[26px] font-semibold text-ink mt-1">{{ $v }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white border border-sage-border rounded-[4px] p-6">
                <h2 class="text-[16px] font-semibold text-ink mb-4">Revenue, Last 7 Days</h2>
                @php($max = max(1, $daily->max('t')))
                @forelse($daily as $d)
                    <div class="flex items-center gap-3 text-[13px] mb-2">
                        <span class="w-24 text-muted">{{ $d->d }}</span>
                        <div class="flex-1 bg-ivory rounded-[2px] h-4 overflow-hidden">
                            <div class="bg-forest h-4 rounded-[2px]" style="width:{{ $d->t / $max * 100 }}%"></div>
                        </div>
                        <span class="w-20 text-right font-medium text-ink">Rs.{{ number_format($d->t) }}</span>
                    </div>
                @empty
                    <p class="text-[14px] text-muted">No paid orders yet.</p>
                @endforelse
            </div>

            <div class="bg-white border border-sage-border rounded-[4px] p-6">
                <h2 class="text-[16px] font-semibold text-ink mb-4">Low Stock Alerts (≤ 5)</h2>
                @forelse($low as $p)
                    <div class="flex justify-between items-center text-[14px] py-2 border-b border-sage-border last:border-b-0">
                        <span class="text-ink">{{ $p->name }}</span>
                        <span class="font-semibold text-forest">{{ $p->stock }} left</span>
                    </div>
                @empty
                    <p class="text-[14px] text-muted">All blends are well stocked.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

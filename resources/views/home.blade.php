@extends('layouts.app')

@section('title', 'Herbal Sips — A calmer cup, thoughtfully blended')

@section('content')
    {{-- Hero --}}
    <section class="bg-ivory">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-12 lg:py-[72px] grid lg:grid-cols-12 gap-10 lg:gap-[64px] items-center">
            <div class="lg:col-span-6 flex flex-col gap-[24px] items-start">
                <p class="text-[14px] font-semibold tracking-[1px] uppercase text-forest">
                    Botanical blends for everyday rituals
                </p>
                <h1 class="text-[40px] lg:text-[52px] font-bold leading-[1.1] tracking-[-1px] text-ink">
                    A calmer cup, thoughtfully blended.
                </h1>
                <p class="text-[16px] leading-[1.5] text-muted max-w-[500px]">
                    Explore caffeine-free herbal teas made for slow mornings, focused afternoons, and restful evenings.
                </p>
                <div class="flex flex-wrap gap-[16px] pt-1">
                    <a href="/products" class="bg-forest hover:bg-forest-dark transition-colors text-white text-[14px] font-semibold px-[24px] py-[16px] rounded-[4px]">
                        Shop all teas
                    </a>
                    <a href="#new-in" class="border border-sage-input hover:border-forest text-ink text-[14px] font-semibold px-[24px] py-[16px] rounded-[4px] transition-colors">
                        Find your blend
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 flex justify-end">
                <div class="w-full max-w-[600px] aspect-square bg-[#e7e7e1] border border-sage-border rounded-[4px] flex flex-col items-center justify-center gap-4 p-8 relative overflow-hidden">
                    @php
                        $heroProduct = $featured->first();
                    @endphp
                    @if($heroProduct && $heroProduct->hasUploadedImage())
                        <img src="{{ $heroProduct->imageUrl() }}" alt="{{ $heroProduct->name }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="bg-sage-tint w-[132px] h-[176px] rounded-[6px] pt-[30px] pb-[18px] px-[18px] flex flex-col items-center justify-between shadow-sm">
                            <img src="{{ asset('images/icons/wheat-off.svg') }}" width="36" height="36" alt="" class="shrink-0">
                            <div class="bg-ivory w-[72px] h-[30px] rounded-[2px] flex items-center justify-center">
                                <span class="text-[10px] tracking-[0.8px] uppercase text-forest font-semibold">Herbal</span>
                            </div>
                        </div>
                        <p class="text-[14px] text-muted">Small-batch botanical apothecary</p>
                        @if($heroProduct)
                            <a href="/products/{{ $heroProduct->id }}" class="text-[12px] text-forest font-medium underline underline-offset-4">
                                Featured: {{ $heroProduct->name }} · Rs.{{ number_format($heroProduct->price, 0) }}
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Shop by Category --}}
    <section id="categories" class="bg-sage/60 border-y border-sage-border/60">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[64px] flex flex-col gap-[32px]">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="flex flex-col gap-[8px]">
                    <h2 class="text-[32px] font-bold leading-tight text-ink">Shop by Category</h2>
                    <p class="text-[16px] text-muted">Start with how you want to feel.</p>
                </div>
                <a href="/products" class="text-[14px] font-semibold text-ink hover:text-forest transition-colors whitespace-nowrap">
                    View all categories →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]">
                @php
                    $categoryTones = ['#f8f7f3', '#e2e9e2', '#ece8da', '#e2e7dd'];
                @endphp
                @foreach($categories as $index => $c)
                    <a href="/products?category={{ $c->id }}" class="group flex flex-col gap-[16px]">
                        <div class="h-[330px] w-full rounded-[4px] border border-sage-border flex flex-col items-center justify-center gap-3 transition-colors group-hover:border-forest/50"
                             style="background-color: {{ $categoryTones[$index % count($categoryTones)] }};">
                            <div class="bg-sage-tint w-[72px] h-[94px] rounded-[4px] pt-[16px] pb-[10px] px-[10px] flex flex-col items-center justify-between group-hover:-translate-y-1 transition-transform">
                                <img src="{{ asset('images/icons/wheat-off.svg') }}" width="28" height="28" alt="" class="shrink-0">
                                <div class="bg-ivory w-[38px] h-[16px] rounded-[2px]"></div>
                            </div>
                            <span class="text-[12px] text-subtle">Category collection</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[16px] font-semibold text-ink group-hover:text-forest transition-colors">{{ $c->name }}</span>
                            @if($c->tagline)
                                <span class="text-[13px] text-muted">{{ $c->tagline }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- New In --}}
    <section id="new-in" class="bg-ivory">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[72px] flex flex-col gap-[32px]">
            <div class="flex items-end justify-between gap-4">
                <div class="flex flex-col gap-[8px]">
                    <h2 class="text-[32px] font-bold leading-tight text-ink">New In</h2>
                    <p class="text-[16px] text-muted">Fresh additions to the tea shelf.</p>
                </div>
                <div class="flex items-center gap-[8px]">
                    <button type="button" id="carousel-prev" class="size-[44px] rounded-[4px] border border-sage-input bg-white text-ink hover:border-forest flex items-center justify-center transition-colors disabled:opacity-40" aria-label="Previous products">
                        ←
                    </button>
                    <button type="button" id="carousel-next" class="size-[44px] rounded-[4px] bg-sage-pill hover:bg-[#ced9cb] text-ink flex items-center justify-center transition-colors disabled:opacity-40" aria-label="Next products">
                        →
                    </button>
                </div>
            </div>

            <div id="new-in-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]">
                @foreach($featured as $idx => $p)
                    <div class="new-in-item {{ $idx >= 4 ? 'hidden' : '' }}" data-index="{{ $idx }}">
                        @include('partials.card', ['p' => $p])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        (function () {
            const items = Array.from(document.querySelectorAll('.new-in-item'));
            const prevBtn = document.getElementById('carousel-prev');
            const nextBtn = document.getElementById('carousel-next');
            if (!items.length || !prevBtn || !nextBtn) return;

            let page = 0;
            const pageSize = 4;
            const totalPages = Math.max(1, Math.ceil(items.length / pageSize));

            function render() {
                const start = page * pageSize;
                const end = start + pageSize;
                items.forEach((el, idx) => {
                    el.classList.toggle('hidden', idx < start || idx >= end);
                });
                prevBtn.disabled = page === 0;
                nextBtn.disabled = page >= totalPages - 1;
            }

            prevBtn.addEventListener('click', () => {
                if (page > 0) { page--; render(); }
            });
            nextBtn.addEventListener('click', () => {
                if (page < totalPages - 1) { page++; render(); }
            });
            render();
        })();
    </script>
@endsection

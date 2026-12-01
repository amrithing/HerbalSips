@extends('layouts.app')

@section('title', 'All Teas — Herbal Sips')

@section('content')
    {{-- Shop Introduction --}}
    <section class="bg-ivory pt-[44px] pb-[32px]">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] flex flex-col gap-[24px]">
            <nav class="flex items-center gap-[8px] text-[13px]" aria-label="Breadcrumb">
                <a href="/" class="text-muted hover:text-ink transition-colors">Home</a>
                <span class="text-subtle">/</span>
                <span class="font-semibold text-ink">Shop</span>
            </nav>

            <div class="flex flex-col gap-[14px]">
                <h1 class="text-[40px] lg:text-[54px] font-normal leading-[1.06] tracking-[-1.6px] text-ink">
                    All Teas
                </h1>
                <p class="text-[16px] leading-[1.6] text-muted max-w-[660px]">
                    Thoughtful botanical blends for calmer evenings, clearer mornings, and everyday well-being made to meet you where you are.
                </p>
            </div>
        </div>
    </section>

    {{-- Search & Filters --}}
    @php
        $categoryOptions = ['' => 'All categories'] + $categories->pluck('name', 'id')->all();
        $benefitOptions = ['' => 'All benefits'] + collect($benefits)->mapWithKeys(fn ($b) => [$b => $b])->all();
        $priceOptions = [
            '' => 'Any price',
            'under-250' => 'Under Rs.250',
            '250-500' => 'Rs.250 – Rs.500',
            '500-plus' => 'Rs.500+',
        ];
        $sortOptions = [
            '' => 'Featured',
            'newest' => 'Newest',
            'low' => 'Price: Low to High',
            'high' => 'Price: High to Low',
        ];
        $filters = [
            ['name' => 'category', 'label' => 'Category', 'options' => $categoryOptions, 'current' => (string) request('category', '')],
            ['name' => 'benefit', 'label' => 'Wellness benefit', 'options' => $benefitOptions, 'current' => (string) request('benefit', '')],
            ['name' => 'price', 'label' => 'Price', 'options' => $priceOptions, 'current' => (string) request('price', '')],
            ['name' => 'sort', 'label' => 'Sort by', 'options' => $sortOptions, 'current' => (string) request('sort', '')],
        ];
        $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('benefit') || request()->filled('price') || request()->filled('sort');
    @endphp

    <section class="bg-ivory pb-[40px]">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] flex flex-col gap-[14px]">
            <form id="filter-form" method="GET" action="/products" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-[12px]">
                <div class="lg:col-span-4 bg-white border border-sage-input rounded-[4px] h-[52px] px-[16px] flex items-center gap-[10px]">
                    <img src="{{ asset('images/icons/search-muted.svg') }}" width="18" height="18" alt="" class="shrink-0">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search teas or ingredients"
                           class="w-full text-[14px] text-ink placeholder:text-subtle focus:outline-none bg-transparent">
                </div>

                @foreach($filters as $filter)
                    @php
                        $displayLabel = $filter['options'][$filter['current']] ?? reset($filter['options']);
                    @endphp
                    <div class="lg:col-span-2 bg-white border border-sage-border hover:border-sage-input transition-colors rounded-[4px] h-[52px] px-[16px] flex items-center justify-between gap-2 relative">
                        <div class="flex flex-col gap-[2px] min-w-0 flex-1 pointer-events-none">
                            <span class="text-[10px] tracking-[0.7px] uppercase text-subtle leading-none">{{ $filter['label'] }}</span>
                            <span class="text-[13px] font-medium text-ink truncate leading-[16px]">{{ $displayLabel }}</span>
                        </div>
                        <img src="{{ asset('images/icons/chevron-down.svg') }}" width="16" height="16" alt="" class="shrink-0 pointer-events-none">
                        <select name="{{ $filter['name'] }}" aria-label="{{ $filter['label'] }}" onchange="this.form.submit()"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            @foreach($filter['options'] as $value => $text)
                                <option value="{{ $value }}" @selected($filter['current'] === (string) $value)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </form>

            <div class="flex items-center justify-between text-[13px] text-muted">
                <span>{{ $products->total() }} {{ Str::plural('botanical blend', $products->total()) }}</span>
                @if($hasFilters)
                    <a href="/products" class="text-forest hover:underline">Clear filters</a>
                @else
                    <span>Showing all teas</span>
                @endif
            </div>
        </div>
    </section>

    {{-- Product Grid --}}
    <section class="bg-ivory pb-8">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px]">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-[24px] gap-y-[48px]">
                @forelse($products as $p)
                    @include('partials.card', ['p' => $p])
                @empty
                    <div class="col-span-full bg-white border border-sage-border rounded-[4px] p-10 text-center text-muted">
                        <p class="text-[16px] text-ink mb-2">No teas matched those filters.</p>
                        <a href="/products" class="text-[14px] text-forest underline">Reset all filters</a>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

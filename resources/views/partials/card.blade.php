@php
    $isWishlisted = in_array($p->id, $wishlistedIds ?? []);
@endphp

<div class="flex flex-col gap-[16px] group">
    <div class="relative h-[384px] w-full rounded-[4px] border border-sage-border overflow-hidden flex items-center justify-center" style="background-color: {{ $p->cardTone() }};">
        <a href="/products/{{ $p->id }}" class="absolute inset-0 flex items-center justify-center">
            @if($p->hasUploadedImage())
                <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
            @else
                <div class="flex flex-col items-center gap-[12px]">
                    <div class="bg-sage-tint w-[82px] h-[110px] rounded-[4px] pt-[20px] pb-[12px] px-[12px] flex flex-col items-center justify-between">
                        <img src="{{ asset('images/icons/wheat-off.svg') }}" width="28" height="28" alt="" class="shrink-0">
                        <div class="bg-ivory w-[44px] h-[20px] rounded-[2px]"></div>
                    </div>
                    <span class="text-[11px] text-subtle">Product image placeholder</span>
                </div>
            @endif
        </a>

        @if($p->is_new)
            <span class="absolute top-[13px] left-[13px] bg-forest text-white text-[10px] font-bold tracking-[0.8px] uppercase px-[10px] py-[7px] rounded-[4px] leading-none pointer-events-none">
                New
            </span>
        @endif

        <form method="POST" action="/wishlist/{{ $p->id }}" class="absolute top-[13px] right-[13px] z-10">
            @csrf
            <button type="submit" title="{{ $isWishlisted ? 'Remove from wishlist' : 'Save to wishlist' }}"
                class="size-[36px] rounded-full bg-white shadow-wishlist flex items-center justify-center hover:scale-105 transition-transform {{ $isWishlisted ? 'ring-1 ring-forest' : '' }}">
                @if($isWishlisted)
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="#36513f" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.4994 7.12515C1.49942 6.29055 1.75261 5.47558 2.22556 4.78788C2.6985 4.10018 3.36893 3.57211 4.14831 3.27342C4.92769 2.97472 5.77935 2.91945 6.5908 3.1149C7.40225 3.31035 8.13533 3.74733 8.6932 4.36813C8.7325 4.41014 8.78 4.44363 8.83277 4.46653C8.88554 4.48943 8.94245 4.50124 8.99998 4.50124C9.0575 4.50124 9.11441 4.48943 9.16718 4.46653C9.21995 4.44363 9.26746 4.41014 9.30675 4.36813C9.86287 3.7433 10.5961 3.30264 11.4089 3.10482C12.2217 2.90699 13.0754 2.96137 13.8565 3.26073C14.6376 3.56009 15.309 4.09021 15.7813 4.78056C16.2537 5.4709 16.5045 6.28872 16.5006 7.12515C16.5006 8.84267 15.3755 10.1252 14.2504 11.2502L10.1311 15.235C9.9913 15.3955 9.81899 15.5244 9.62556 15.6132C9.43213 15.702 9.22203 15.7486 9.00919 15.75C8.79636 15.7513 8.58568 15.7074 8.39114 15.621C8.19661 15.5347 8.02267 15.408 7.88089 15.2492L3.74957 11.2502C2.62449 10.1252 1.4994 8.85017 1.4994 7.12515Z" stroke="#36513f" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                @else
                    <img src="{{ asset('images/icons/heart.svg') }}" width="18" height="18" alt="Wishlist" class="block">
                @endif
            </button>
        </form>
    </div>

    <div class="flex flex-col gap-[8px] flex-1">
        <div class="flex items-baseline justify-between gap-3 text-ink">
            <a href="/products/{{ $p->id }}" class="text-[16px] font-normal hover:text-forest transition-colors truncate">{{ $p->name }}</a>
            <span class="text-[14px] shrink-0">Rs.{{ number_format($p->price, 0) }}</span>
        </div>
        <p class="text-[12px] tracking-[0.2px] text-muted">
            {{ $p->blend_notes ?: $p->category->name }}
        </p>
        @if($p->description)
            <p class="text-[13px] leading-[1.5] text-muted line-clamp-2">
                {{ $p->description }}
            </p>
        @endif
    </div>

    @if($p->stock > 0)
        <form method="POST" action="/cart/add/{{ $p->id }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full h-[48px] bg-forest hover:bg-forest-dark transition-colors text-white text-[13px] rounded-[4px] flex items-center justify-center">
                Add to Cart
            </button>
        </form>
    @else
        <div class="mt-auto w-full h-[48px] border border-sage-border bg-white text-muted text-[13px] rounded-[4px] flex items-center justify-center">
            Out of Stock
        </div>
    @endif
</div>

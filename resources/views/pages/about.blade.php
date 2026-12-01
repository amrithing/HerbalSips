@extends('layouts.app')

@section('title', 'About — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-12 lg:py-16 flex flex-col gap-12">
        <div class="max-w-[680px] flex flex-col gap-4">
            <p class="text-[13px] font-semibold tracking-[1px] uppercase text-forest">Our Story</p>
            <h1 class="text-[40px] lg:text-[48px] font-bold leading-[1.1] text-ink">Quiet rituals, sourced close to the earth.</h1>
            <p class="text-[16px] leading-[1.6] text-muted">
                Herbal Sips crafts small-batch caffeine-free infusions from whole flowers, roots, and highland leaves—blended for unhurried mornings, clear afternoons, and restful nights.
            </p>
        </div>

        <div id="ingredients" class="grid md:grid-cols-3 gap-6">
            <div class="bg-white border border-sage-border rounded-[4px] p-6 flex flex-col gap-2">
                <h2 class="text-[16px] font-semibold text-ink">Whole Botanicals</h2>
                <p class="text-[14px] leading-[1.6] text-muted">Sun-dried chamomile blossoms, peppermint, tulsi, and Himalayan leaves without artificial flavorings.</p>
            </div>
            <div id="shipping" class="bg-white border border-sage-border rounded-[4px] p-6 flex flex-col gap-2">
                <h2 class="text-[16px] font-semibold text-ink">Shipping &amp; Returns</h2>
                <p class="text-[14px] leading-[1.6] text-muted">Orders ship within 1–2 business days across Nepal, with Cash on Delivery and eSewa checkout available.</p>
            </div>
            <div id="faq" class="bg-white border border-sage-border rounded-[4px] p-6 flex flex-col gap-2">
                <h2 class="text-[16px] font-semibold text-ink">Brewing Guide</h2>
                <p class="text-[14px] leading-[1.6] text-muted">Steep one generous teaspoon in freshly boiled water for 5–7 minutes, covered, to preserve delicate aromatics.</p>
            </div>
        </div>
    </section>
@endsection

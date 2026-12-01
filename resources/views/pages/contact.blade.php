@extends('layouts.app')

@section('title', 'Contact — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-12 lg:py-16 grid lg:grid-cols-12 gap-10">
        <div class="lg:col-span-6 flex flex-col gap-4">
            <p class="text-[13px] font-semibold tracking-[1px] uppercase text-forest">Contact</p>
            <h1 class="text-[40px] font-bold leading-[1.1] text-ink">We’d love to hear from you.</h1>
            <p class="text-[16px] leading-[1.6] text-muted">
                Questions about a blend, wholesale stockists, or an existing order? Reach out to our apothecary team anytime.
            </p>
        </div>
        <div id="stockists" class="lg:col-span-6 bg-white border border-sage-border rounded-[4px] p-8 flex flex-col gap-4 text-[14px]">
            <div>
                <span class="text-[11px] uppercase tracking-[0.7px] text-subtle block mb-1">Email</span>
                <span class="text-ink font-medium">hello@herbalsips.test</span>
            </div>
            <div>
                <span class="text-[11px] uppercase tracking-[0.7px] text-subtle block mb-1">Hours</span>
                <span class="text-ink">Sunday – Friday, 9:00 AM – 6:00 PM NPT</span>
            </div>
            <div>
                <span class="text-[11px] uppercase tracking-[0.7px] text-subtle block mb-1">Tasting Room</span>
                <span class="text-ink">Kathmandu Valley, Nepal</span>
            </div>
        </div>
    </section>
@endsection

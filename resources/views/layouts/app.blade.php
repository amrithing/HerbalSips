<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Herbal Sips — Botanical Blends for Everyday Rituals')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #f8f7f3;
            color: #1d241f;
            -webkit-font-smoothing: antialiased;
        }
        select.hs-select {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-color: transparent;
            background-image: none !important;
        }
        select.hs-select::-ms-expand {
            display: none;
        }
    </style>
</head>
<body class="bg-ivory text-ink min-h-screen flex flex-col">
    @php
        $cartCount = auth()->check() ? auth()->user()->cartItems()->sum('quantity') : 0;
    @endphp

    <header class="bg-sage border-b border-sage-border/50">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] h-[92px] lg:h-[133px] flex items-center justify-between gap-6">
            <a href="/" class="shrink-0 flex items-center" aria-label="Herbal Sips Home">
                <img src="{{ asset('images/herbalsips-logo.png') }}" alt="Herbal Sips" class="h-[40px] lg:h-[48px] w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-[34px] text-[16px] text-ink">
                <a href="/products" class="hover:text-forest transition-colors {{ request()->is('products*') ? 'font-medium text-forest' : '' }}">Shop</a>
                <a href="/#categories" class="hover:text-forest transition-colors">Tea Collection</a>
                <a href="/about" class="hover:text-forest transition-colors {{ request()->is('about') ? 'font-medium text-forest' : '' }}">About</a>
                <a href="/contact" class="hover:text-forest transition-colors {{ request()->is('contact') ? 'font-medium text-forest' : '' }}">Contact</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="/admin" class="font-medium text-forest hover:underline">Admin</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-4 lg:gap-[20px]">
                <button type="button" onclick="document.getElementById('header-search-bar').classList.toggle('hidden')" class="p-1.5 text-ink hover:opacity-75 transition-opacity" aria-label="Toggle search">
                    <img src="{{ asset('images/icons/search.svg') }}" width="20" height="20" alt="Search" class="block">
                </button>

                @auth
                    <div class="relative group">
                        <a href="/profile" class="text-[16px] text-ink hover:text-forest transition-colors inline-flex items-center gap-1.5 py-2">
                            <span>{{ Str::words(auth()->user()->name, 1, '') }}</span>
                        </a>
                        <div class="hidden group-hover:block absolute right-0 top-full w-44 bg-white border border-sage-border rounded-[4px] shadow-wishlist py-1.5 z-50 text-[14px]">
                            <a href="/profile" class="block px-4 py-2 text-ink hover:bg-ivory">Profile &amp; Orders</a>
                            <a href="/wishlist" class="block px-4 py-2 text-ink hover:bg-ivory">Wishlist</a>
                            @if(auth()->user()->is_admin)
                                <a href="/admin" class="block px-4 py-2 text-forest font-medium hover:bg-ivory">Admin Dashboard</a>
                            @endif
                            <form method="POST" action="/logout" class="border-t border-sage-border mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-muted hover:text-ink hover:bg-ivory">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="text-[16px] text-ink hover:text-forest transition-colors">Account</a>
                @endauth

                <a href="/cart" class="bg-sage-pill hover:bg-[#ced9cb] transition-colors text-ink text-[16px] px-[16px] py-[11px] rounded-[4px] inline-flex items-center gap-[6px] whitespace-nowrap">
                    <span>Cart</span>
                    <span>({{ $cartCount }})</span>
                </a>
            </div>
        </div>

        <div id="header-search-bar" class="hidden border-t border-sage-border bg-ivory">
            <form action="/products" method="GET" class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-4 flex items-center gap-3">
                <div class="flex-1 flex items-center gap-2.5 bg-white border border-sage-input rounded-[4px] h-[48px] px-4">
                    <img src="{{ asset('images/icons/search-muted.svg') }}" width="18" height="18" alt="" class="shrink-0">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search teas or ingredients..." class="w-full text-[14px] text-ink placeholder:text-subtle focus:outline-none">
                </div>
                <button type="submit" class="h-[48px] px-6 bg-forest hover:bg-forest-dark text-white text-[14px] rounded-[4px] transition-colors">Search</button>
            </form>
        </div>
    </header>

    @if(session('ok') || $errors->any())
        <div class="max-w-[1440px] w-full mx-auto px-6 lg:px-[80px] pt-6">
            @if(session('ok'))
                <div class="bg-sage border border-sage-input text-ink text-[14px] px-4 py-3 rounded-[4px]">
                    {{ session('ok') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 text-[14px] px-4 py-3 rounded-[4px]">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer class="bg-sage mt-16 border-t border-sage-border/60">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-[80px] pt-[64px] pb-[48px]">
            <div class="flex flex-col lg:flex-row justify-between gap-12 lg:gap-[90px]">
                <div class="w-full lg:w-[410px] shrink-0 flex flex-col gap-[14px]">
                    <a href="/" class="inline-block">
                        <img src="{{ asset('images/herbalsips-logo.png') }}" alt="Herbal Sips" class="h-[45px] w-auto object-contain">
                    </a>
                    <p class="text-[18px] text-ink font-normal leading-normal">A little calm for your inbox.</p>
                    <p class="text-[13px] text-muted leading-[1.55]">New blends, brewing guides, and occasional offers. No clutter.</p>
                    <form method="POST" action="/newsletter" class="flex h-[50px] border border-sage-input rounded-[4px] overflow-hidden bg-white mt-1">
                        @csrf
                        <input type="email" name="email" required placeholder="Email address" class="flex-1 px-[14px] text-[13px] text-ink placeholder:text-subtle focus:outline-none bg-white">
                        <button type="submit" class="bg-forest hover:bg-forest-dark transition-colors text-white text-[13px] px-[20px] shrink-0">
                            Subscribe
                        </button>
                    </form>
                </div>

                <div class="flex-1 grid grid-cols-2 sm:grid-cols-3 gap-8 lg:gap-12 text-[13px]">
                    <div class="flex flex-col gap-[11px]">
                        <h3 class="font-bold text-ink">Shop</h3>
                        <a href="/products" class="text-muted hover:text-ink transition-colors">All teas</a>
                        <a href="/products?sort=newest" class="text-muted hover:text-ink transition-colors">New arrivals</a>
                        <a href="/products?sort=featured" class="text-muted hover:text-ink transition-colors">Best sellers</a>
                        <a href="/products?benefit=Daily+Wellness" class="text-muted hover:text-ink transition-colors">Gift sets</a>
                    </div>
                    <div class="flex flex-col gap-[11px]">
                        <h3 class="font-bold text-ink">Help</h3>
                        <a href="/about#shipping" class="text-muted hover:text-ink transition-colors">Shipping &amp; returns</a>
                        <a href="/about#faq" class="text-muted hover:text-ink transition-colors">FAQ</a>
                        <a href="/contact" class="text-muted hover:text-ink transition-colors">Contact</a>
                        <a href="/profile" class="text-muted hover:text-ink transition-colors">Track order</a>
                    </div>
                    <div class="flex flex-col gap-[11px]">
                        <h3 class="font-bold text-ink">About</h3>
                        <a href="/about" class="text-muted hover:text-ink transition-colors">Our story</a>
                        <a href="/about#ingredients" class="text-muted hover:text-ink transition-colors">Ingredients</a>
                        <a href="/about#journal" class="text-muted hover:text-ink transition-colors">Journal</a>
                        <a href="/contact#stockists" class="text-muted hover:text-ink transition-colors">Stockists</a>
                    </div>
                </div>
            </div>

            <div class="h-px bg-sage-input my-[46px]"></div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[11px] text-muted">
                <p>© {{ date('Y') }} Herbal Sips. All rights reserved.</p>
                <div class="flex items-center gap-[22px]">
                    <a href="/about#privacy" class="hover:text-ink transition-colors">Privacy</a>
                    <a href="/about#terms" class="hover:text-ink transition-colors">Terms</a>
                    <span>Instagram · Pinterest</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

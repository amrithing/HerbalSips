@extends('layouts.app')

@section('title', 'Create Account — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-16">
        <form method="POST" action="/register" class="bg-white border border-sage-border rounded-[4px] p-8 max-w-md mx-auto flex flex-col gap-4">
            @csrf
            <div class="mb-1">
                <h1 class="text-[28px] font-normal text-ink">Create Account</h1>
                <p class="text-[14px] text-muted mt-1">Save favorite blends and track your orders.</p>
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Full Name</label>
                <input name="name" value="{{ old('name') }}" required placeholder="Full name"
                       class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required placeholder="you@example.com"
                       class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Phone (Optional)</label>
                <input name="phone" value="{{ old('phone') }}" placeholder="Phone"
                       class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Password</label>
                <input name="password" type="password" required placeholder="Min. 6 characters"
                       class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] uppercase tracking-[0.7px] text-subtle">Confirm Password</label>
                <input name="password_confirmation" type="password" required placeholder="Repeat password"
                       class="h-[46px] border border-sage-input rounded-[4px] px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <button type="submit" class="mt-2 h-[48px] bg-forest hover:bg-forest-dark text-white text-[13px] font-medium rounded-[4px] transition-colors">
                Create Account
            </button>
            <p class="text-[13px] text-muted text-center">
                Already have an account? <a href="/login" class="text-forest font-medium underline underline-offset-4">Sign in</a>
            </p>
        </form>
    </section>
@endsection

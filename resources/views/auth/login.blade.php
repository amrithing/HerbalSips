@extends('layouts.app')

@section('title', 'Sign In — Herbal Sips')

@section('content')
    <section class="max-w-360 mx-auto px-6 lg:px-20 py-16">
        <form method="POST" action="{{ route('login') }}" class="bg-white border border-sage-border rounded-sm p-8 max-w-md mx-auto flex flex-col gap-5">
            @csrf
            @php
                $emailBorderClass = $errors->has('email') ? 'border-red-400' : 'border-sage-input';
                $passwordBorderClass = $errors->has('password') ? 'border-red-400' : 'border-sage-input';
            @endphp
            <div>
                <h1 class="text-[28px] font-normal text-ink">Sign In</h1>
                <p class="text-[14px] text-muted mt-1">Welcome back to Herbal Sips.</p>
            </div>
            @if ($errors->any())
                <div class="border border-red-200 bg-red-50 rounded-sm px-4 py-3 text-[13px] text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="flex flex-col gap-1.5">
                <label for="login-email" class="text-[11px] uppercase tracking-[0.7px] text-subtle">Email</label>
                <input id="login-email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="you@example.com"
                       class="h-11.5 border {{ $emailBorderClass }} rounded-sm px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="login-password" class="text-[11px] uppercase tracking-[0.7px] text-subtle">Password</label>
                <input id="login-password" name="password" type="password" required autocomplete="current-password"
                       placeholder="Password"
                       class="h-11.5 border {{ $passwordBorderClass }} rounded-sm px-3.5 text-[14px] text-ink focus:outline-none focus:border-forest">
            </div>
            <label class="inline-flex items-center gap-2 text-[13px] text-muted">
                <input type="checkbox" name="remember" class="accent-forest">
                <span>Remember me</span>
            </label>
            <button type="submit" class="h-12 bg-forest hover:bg-forest-dark text-white text-[13px] font-medium rounded-sm transition-colors">
                Sign In
            </button>
            <p class="text-[13px] text-muted text-center">
                New to Herbal Sips? <a href="/register" class="text-forest font-medium underline underline-offset-4">Create an account</a>
            </p>
        </form>
    </section>
@endsection

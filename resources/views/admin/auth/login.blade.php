<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — Hulu Mart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-brand-light px-4 py-10 font-sans text-brand-black antialiased">
    <div class="w-full max-w-md">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-green text-white shadow-card">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </span>
                <div class="text-left leading-tight">
                    <p class="text-lg font-extrabold tracking-wide text-brand-black">HULU MART</p>
                    <p class="text-xs font-medium text-brand-green">All You Need</p>
                </div>
            </a>
            <h1 class="mt-6 text-2xl font-extrabold tracking-tight text-brand-black">Admin Sign In</h1>
            <p class="mt-1.5 text-sm text-brand-muted">Sign in to add products, update prices, and manage categories.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-brand-black">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-brand-black shadow-sm focus:border-brand-green focus:ring-brand-green"
                    placeholder="admin@hulumart.example"
                >
                @error('email')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-brand-black">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-brand-black shadow-sm focus:border-brand-green focus:ring-brand-green"
                >
                @error('password')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-brand-muted">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-green focus:ring-brand-green">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
                    &larr; Back to storefront
                </a>
            </div>

            <button type="submit" class="btn-primary w-full py-3.5 text-sm">
                Sign In to Admin Panel
            </button>
        </form>
    </div>
</body>
</html>

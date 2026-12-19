@php
    $pageTitle = $title ?? 'Hulu Mart — All You Need';
    $pageDescription = $description ?? 'Hulu Mart — All You Need. Browse fresh Ethiopian groceries, dairy, bakery, pantry staples, drinks, and household products in ETB with Cash on Delivery.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Hulu Mart">
    <meta name="theme-color" content="#1f6b3a">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-brand-light font-sans text-brand-black antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-brand-green focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg"
    >
        Skip to main content
    </a>

    <x-storefront.header />

    <main id="main-content" class="flex-1">
        @if (session('success'))
            <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                <div role="status" class="flex items-center justify-between gap-4 rounded-2xl border border-brand-green/30 bg-white px-5 py-3.5 text-sm font-medium text-brand-dark shadow-sm">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('basket.index') }}" class="shrink-0 font-bold text-brand-green underline hover:text-brand-dark">
                        View Basket
                    </a>
                </div>
            </div>
        @endif

        @if (session('error') || (isset($errors) && ($errors->has('quantity') || $errors->has('product'))))
            <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-800 shadow-sm">
                    {{ session('error') ?? $errors->first('quantity') ?? $errors->first('product') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <x-storefront.footer />
</body>
</html>

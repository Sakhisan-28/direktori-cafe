<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="https://cdn.tailwindcss.com"></script>

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Sora:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col">
            <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant">
                <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-3 flex items-center justify-between gap-4">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-md focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-primary text-on-primary">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">pets</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-display text-lg font-semibold leading-tight text-on-surface">JogjaPaws</span>
                            <span class="text-xs font-medium text-on-surface-variant">Direktori Kafe Yogyakarta</span>
                        </span>
                    </a>

                    <div class="flex items-center gap-2 text-sm">
                        <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-variant text-primary font-mono text-xs border border-outline-variant">
                            <span class="inline-block w-2 h-2 rounded-full bg-primary" aria-hidden="true"></span>
                            Pet-Friendly
                        </span>

                        @auth
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">Dashboard</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.index') }}" class="px-3 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">Admin Panel</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">Masuk</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-primary text-on-primary font-semibold hover:bg-primary-container transition-colors">Daftar</a>
                        @endauth
                    </div>
                </div>
            </header>

            @if(session('status'))
                <div class="max-w-[1200px] w-full mx-auto px-4 md:px-6 pt-4">
                    <div class="flex items-start gap-2 p-4 rounded-md bg-surface-variant text-primary border border-outline-variant text-sm font-medium" role="status">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </body>
</html>

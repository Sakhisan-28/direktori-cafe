<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Sora:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('build/assets/app-CvCD6MDs.css') }}">
        <script src="{{ asset('build/assets/app-Dp5cAQqk.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col justify-between px-4 md:px-6 py-6 md:py-8">

            <!-- Back Link -->
            <div class="w-full max-w-[1200px] mx-auto">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface border border-outline-variant text-sm font-semibold hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar
                </a>
            </div>

            <!-- Centered Auth Card -->
            <main class="flex-1 flex items-center justify-center py-8">
                <div class="w-full max-w-md rounded-lg bg-surface-container-lowest border border-outline-variant p-6 md:p-8 flex flex-col gap-6">
                    <!-- Brand Header -->
                    <div class="flex flex-col items-center text-center gap-2">
                        <a href="{{ url('/') }}"
                           class="inline-flex items-center justify-center w-12 h-12 rounded-md bg-primary text-on-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">pets</span>
                        </a>
                        <div class="flex flex-col">
                            <a href="{{ url('/') }}" class="font-display text-xl font-semibold leading-tight text-on-surface">JogjaPaws</a>
                            <span class="text-xs font-medium text-on-surface-variant">Direktori Kafe Yogyakarta</span>
                        </div>
                    </div>

                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <footer class="w-full max-w-[1200px] mx-auto text-center">
                <p class="text-xs font-medium text-on-surface-variant">
                    JogjaPaws &mdash; Direktori Kafe Pet-Friendly Yogyakarta
                </p>
            </footer>

        </div>
    </body>
</html>

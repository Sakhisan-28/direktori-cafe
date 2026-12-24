<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>403 - Akses Ditolak | JogjaPaws</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Sora:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10 bg-surface text-on-surface">
            <div class="w-full max-w-lg rounded-lg bg-surface-container-lowest border border-outline-variant p-8 md:p-10 flex flex-col items-center text-center gap-5">
                <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-[32px]" aria-hidden="true">lock</span>
                </span>

                <div class="flex flex-col gap-1.5">
                    <p class="font-mono text-xs font-semibold text-secondary tabular-nums">403</p>
                    <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Akses Ditolak</h1>
                    <p class="text-sm text-on-surface-variant text-pretty">
                        Halaman ini hanya dapat diakses oleh admin JogjaPaws. Silakan kembali ke dashboard.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto pt-1">
                    <a href="{{ route('dashboard') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ url('/') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">home</span>
                        Halaman Depan
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>

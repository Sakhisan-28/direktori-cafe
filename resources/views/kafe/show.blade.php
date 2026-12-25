@extends('layouts.public')

@section('title', 'Detail Kafe - ' . $kafe->name)

@section('content')
@php
    $hargaBadge = match ($kafe->price_range) {
        'Murah' => 'bg-primary text-on-primary',
        'Sedang' => 'bg-secondary-container text-on-secondary-container border border-outline-variant/40',
        'Premium' => 'bg-secondary text-on-secondary',
        default => 'bg-surface-container text-on-surface border border-outline-variant',
    };
    $isFavorited = auth()->check() && $kafe->isFavoritedBy(auth()->user());
@endphp

<div class="max-w-[1200px] mx-auto px-4 md:px-6 py-6 md:py-10 flex flex-col gap-6">

    <!-- Back Link + Favorite -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ url('/') }}"
           class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface border border-outline-variant text-sm font-semibold hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            Kembali ke Daftar
        </a>

        @auth
            <form action="{{ route('kafe.favorite', $kafe) }}" method="POST">
                @csrf
                <button type="submit"
                        aria-pressed="{{ $isFavorited ? 'true' : 'false' }}"
                        class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md text-sm font-semibold border transition-colors {{ $isFavorited ? 'bg-secondary-container text-secondary border-secondary/30 hover:bg-secondary-container/70' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container-low hover:text-primary' }}">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' {{ $isFavorited ? 1 : 0 }};" aria-hidden="true">bookmark</span>
                    {{ $isFavorited ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' }}
                </button>
            </form>
        @endauth
    </div>

    <article class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Foto + Deskripsi -->
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="relative aspect-[16/10] w-full overflow-hidden rounded-lg bg-surface-container-low border border-outline-variant">
                <img src="{{ $kafe->image_url ?: 'https://placehold.co/800x500?text=No+Image' }}"
                     alt="{{ $kafe->name }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/800x500?text=No+Image';"
                     class="w-full h-full object-cover">
            </div>

            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    @if($kafe->category)
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold border border-outline-variant">
                            {{ $kafe->category }}
                        </span>
                    @endif
                    @if($kafe->price_range)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $hargaBadge }}">
                            {{ $kafe->price_range }}
                        </span>
                    @endif
                    @if($kafe->area)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                            {{ $kafe->area }}
                        </span>
                    @endif
                </div>

                <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface text-balance">
                    {{ $kafe->name }}
                </h1>

                @if($kafe->description)
                    <div class="flex flex-col gap-3">
                        <h2 class="font-display text-lg font-semibold text-on-surface">Tentang Kafe</h2>
                        <p class="text-sm md:text-base text-on-surface-variant leading-relaxed text-pretty whitespace-pre-line">
                            {{ $kafe->description }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Kafe -->
        <aside class="lg:col-span-5 flex flex-col gap-4 p-6 rounded-lg bg-surface-container-lowest border border-outline-variant">
            <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-4">
                <h2 class="font-display text-lg font-semibold text-on-surface">Informasi Kafe</h2>
                <span class="font-mono text-xs text-on-surface-variant tabular-nums">ID #{{ str_pad($kafe->id, 2, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="font-display text-xl font-semibold text-on-surface">{{ $kafe->name }}</p>
                <div class="flex flex-wrap items-center gap-2">
                    @if($kafe->category)
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold border border-outline-variant">
                            {{ $kafe->category }}
                        </span>
                    @endif
                    @if($kafe->price_range)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $hargaBadge }}">
                            {{ $kafe->price_range }}
                        </span>
                    @endif
                </div>
            </div>

            <dl class="flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">schedule</span>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-semibold text-on-surface-variant">Jam Buka</dt>
                        <dd class="font-mono text-xs text-on-surface tabular-nums">{{ $kafe->hours ?? '-' }}</dd>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">map</span>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-semibold text-on-surface-variant">Area / Kecamatan</dt>
                        <dd class="text-sm text-on-surface">{{ $kafe->area ?? '-' }}</dd>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">home_pin</span>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-semibold text-on-surface-variant">Alamat Lengkap</dt>
                        <dd class="text-sm text-on-surface text-pretty">{{ $kafe->address ?? '-' }}</dd>
                    </div>
                </div>

                @if($kafe->phone)
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">call</span>
                        <div class="flex flex-col gap-0.5">
                            <dt class="text-xs font-semibold text-on-surface-variant">Nomor Telepon</dt>
                            <dd class="font-mono text-xs text-on-surface tabular-nums">{{ $kafe->phone }}</dd>
                        </div>
                    </div>
                @endif
            </dl>

            @if($kafe->map_url)
                <div class="pt-4 border-t border-outline-variant">
                    <a href="{{ $kafe->map_url }}" target="_blank" rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                        Buka di Google Maps
                    </a>
                </div>
            @endif
        </aside>

    </article>

</div>
@endsection

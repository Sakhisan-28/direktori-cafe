<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Dashboard Pengguna</h1>
            <p class="text-sm text-on-surface-variant">Halo, {{ auth()->user()->name }}! Kelola kafe pet-friendly favoritmu di sini.</p>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-8 flex flex-col gap-6">

        @if(session('status'))
            <div class="flex items-start gap-2 p-4 rounded-md bg-surface-variant text-primary border border-outline-variant text-sm font-medium" role="status">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Ringkasan Favorit -->
        <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-lg bg-surface-container-lowest border border-outline-variant p-5 md:p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-secondary-container text-secondary shrink-0">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">bookmark</span>
                </span>
                <div class="flex flex-col gap-0.5">
                    <p class="font-display text-lg font-semibold text-on-surface">{{ $totalFavorit }} Kafe Favorit</p>
                    <p class="text-sm text-on-surface-variant">Daftar kafe yang sudah kamu simpan untuk dikunjungi bersama anabul.</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 shrink-0">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">explore</span>
                    Jelajahi Kafe
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                    Edit Profil
                </a>
            </div>
        </section>

        <!-- Pencarian Favorit -->
        <section aria-label="Cari kafe favorit">
            <form action="{{ route('dashboard') }}" method="GET" role="search"
                  class="rounded-lg bg-surface-container-lowest border border-outline-variant p-4 md:p-5 flex flex-col gap-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-7 flex flex-col gap-1.5">
                        <label for="favorite-search" class="text-xs font-semibold text-on-surface-variant">Cari kafe favorit</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <input id="favorite-search" type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari nama, area, atau deskripsi kafe favorit..."
                                   class="w-full min-h-12 pl-11 pr-3 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors">
                        </div>
                    </div>

                    <div class="md:col-span-3 flex flex-col gap-1.5">
                        <label for="favorite-category" class="text-xs font-semibold text-on-surface-variant">Kategori</label>
                        <select id="favorite-category" name="category" onchange="this.form.submit()"
                                class="w-full min-h-12 px-3 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors">
                            <option value="">Semua</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 min-h-12 px-4 py-2 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                            Cari
                        </button>
                    </div>
                </div>

                @if(request()->filled('q') || request()->filled('category'))
                    <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-on-surface-variant">
                        <p>
                            Menampilkan <span class="font-semibold text-on-surface tabular-nums">{{ $favorites->total() }}</span> hasil dari
                            <span class="font-semibold text-on-surface tabular-nums">{{ $totalFavorit }}</span> kafe favorit
                        </p>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                            Reset Pencarian
                        </a>
                    </div>
                @endif
            </form>
        </section>

        <!-- Daftar Favorit -->
        <section aria-label="Daftar kafe favorit" class="flex flex-col gap-4">
            @if($favorites->isEmpty())
                <div class="flex flex-col items-center justify-center text-center gap-4 p-8 md:p-12 rounded-lg bg-surface-container-low border border-outline-variant">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-secondary-container text-secondary">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">bookmark_border</span>
                    </span>
                    @if(request()->filled('q') || request()->filled('category'))
                        <div class="flex flex-col gap-1 max-w-md">
                            <h2 class="font-display text-xl font-semibold text-on-surface">Kafe favorit tidak ditemukan</h2>
                            <p class="text-sm text-on-surface-variant">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                        </div>
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                            Reset Pencarian
                        </a>
                    @else
                        <div class="flex flex-col gap-1 max-w-md">
                            <h2 class="font-display text-xl font-semibold text-on-surface">Belum ada kafe favorit. Jelajahi direktori</h2>
                            <p class="text-sm text-on-surface-variant">Simpan kafe incaranmu dengan tombol bookmark agar mudah ditemukan lagi nanti.</p>
                        </div>
                        <a href="{{ url('/') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">explore</span>
                            Jelajahi Direktori
                        </a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach($favorites as $kafe)
                        @php
                            $hargaBadge = match ($kafe->price_range) {
                                'Murah' => 'bg-primary text-on-primary',
                                'Sedang' => 'bg-secondary-container text-on-secondary-container border border-outline-variant/40',
                                'Premium' => 'bg-secondary text-on-secondary',
                                default => 'bg-surface-container text-on-surface border border-outline-variant',
                            };
                        @endphp
                        <article class="flex flex-col h-full rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden">
                            <a href="{{ url('/kafe/' . $kafe->id) }}" class="relative block aspect-[16/9] w-full overflow-hidden bg-surface-container-low">
                                <img src="{{ $kafe->image_url ?: 'https://placehold.co/400x225?text=No+Image' }}"
                                     alt="{{ $kafe->name }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='https://placehold.co/400x225?text=No+Image';"
                                     class="w-full h-full object-cover">
                            </a>

                            <div class="flex flex-col flex-1 gap-3 p-5">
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

                                <div class="flex flex-col gap-1">
                                    <h2 class="font-display text-lg font-semibold leading-snug text-on-surface">
                                        <a href="{{ url('/kafe/' . $kafe->id) }}" class="hover:text-primary transition-colors">{{ $kafe->name }}</a>
                                    </h2>
                                    @if($kafe->area)
                                        <p class="inline-flex items-center gap-1 text-xs font-semibold text-on-surface-variant">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                                            {{ $kafe->area }}
                                        </p>
                                    @endif
                                </div>

                                <dl class="flex flex-col gap-2 text-sm">
                                    <div class="flex items-start gap-2">
                                        <dt class="sr-only">Alamat</dt>
                                        <span class="material-symbols-outlined text-[18px] text-primary mt-0.5 shrink-0" aria-hidden="true">home_pin</span>
                                        <dd class="text-on-surface-variant text-pretty">{{ $kafe->address ?? '-' }}</dd>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <dt class="sr-only">Jam Buka</dt>
                                        <span class="material-symbols-outlined text-[18px] text-primary mt-0.5 shrink-0" aria-hidden="true">schedule</span>
                                        <dd class="font-mono text-xs text-on-surface-variant tabular-nums">{{ $kafe->hours ?? '-' }}</dd>
                                    </div>
                                </dl>

                                <div class="mt-auto pt-4 border-t border-outline-variant flex flex-col gap-2">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ url('/kafe/' . $kafe->id) }}"
                                           class="flex-1 inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-md bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container transition-colors">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">visibility</span>
                                            Lihat Detail
                                        </a>
                                        @if($kafe->map_url)
                                            <a href="{{ $kafe->map_url }}" target="_blank" rel="noopener noreferrer"
                                               class="flex-1 inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-xs font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                                                Buka di Google Maps
                                            </a>
                                        @endif
                                    </div>

                                    <form action="{{ route('kafe.favorite', $kafe) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                aria-label="Hapus {{ $kafe->name }} dari favorit"
                                                class="w-full inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-md bg-secondary-container text-on-secondary-container text-xs font-semibold border border-outline-variant hover:bg-secondary-container/70 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">bookmark_remove</span>
                                            Hapus dari Favorit
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-2">{{ $favorites->appends(request()->query())->links() }}</div>
            @endif
        </section>

    </div>
</x-app-layout>

@extends('layouts.public')

@section('title', 'Direktori Kafe Pet-Friendly Yogyakarta')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 md:px-6 py-6 md:py-10 flex flex-col gap-6">

    @php
        $urutanKategori = ['24 Jam', 'Co-Working', 'Instagramable', 'Outdoor', 'Tenang'];
        $kategoriList = collect($urutanKategori)
            ->filter(fn ($cat) => $categories->contains($cat))
            ->merge($categories->diff($urutanKategori));
        $queryDasar = array_filter(['q' => request('q'), 'sort' => request('sort')]);
    @endphp

    <!-- Hero -->
    <section aria-label="Suasana kafe pet-friendly di Yogyakarta"
             class="relative overflow-hidden rounded-xl border border-outline-variant min-h-[420px] md:min-h-[460px] flex items-center">
        <div class="absolute inset-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/hero-jogjapaws.jpg') }}');"
             aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"
             aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-2xl px-6 pt-12 pb-28 md:px-10 md:pt-16 md:pb-32 flex flex-col gap-3 text-white">
            <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-xs font-semibold">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">pets</span>
                Direktori Kafe Pet-Friendly Yogyakarta
            </span>
            <h1 class="font-display text-3xl md:text-5xl font-bold leading-tight text-balance drop-shadow-sm">
                Temukan Kafe Ramah Anabul di Yogyakarta
            </h1>
            <p class="text-sm md:text-base text-white/90 text-pretty drop-shadow-sm">
                Kafe pilihan di Jogja yang nyaman untuk membawa anjing dan kucing kesayangan. Cari nama kafe atau pilih suasana favoritmu.
            </p>
        </div>
    </section>

    <!-- Card search + filter melayang -->
    <section class="relative z-20 -mt-10 md:-mt-12 mx-2 sm:mx-4 md:mx-8 rounded-lg bg-surface-container-lowest border border-outline-variant shadow-md p-4 md:p-6 flex flex-col gap-4">
        <form action="{{ url('/') }}" method="GET" role="search" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div class="flex-1 flex flex-col gap-1.5">
                <label for="q" class="text-xs font-semibold tracking-wide text-on-surface-variant">Cari berdasarkan nama kafe</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input id="q" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Ketik nama kafe, area, atau deskripsi..."
                           class="w-full min-h-12 pl-11 pr-3 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors">
                </div>
            </div>
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-2 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                Cari
            </button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold text-on-surface-variant me-1">Kategori:</span>
            <a href="{{ url('/') . ($queryDasar ? '?' . http_build_query($queryDasar) : '') }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ !request('category') ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container' }}">
                Semua
            </a>
            @foreach($kategoriList as $cat)
                <a href="{{ url('/') . '?' . http_build_query(array_merge($queryDasar, ['category' => $cat])) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ request('category') == $cat ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-primary border-outline-variant hover:bg-surface-container' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- Daftar Kafe -->
    <section class="flex flex-col gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-sm text-on-surface-variant">
                Menampilkan <span class="font-semibold text-on-surface tabular-nums">{{ $kafes->count() }}</span>
                dari <span class="font-semibold text-on-surface tabular-nums">{{ $kafes->total() }}</span> kafe
            </p>

            <form action="{{ url('/') }}" method="GET" class="flex items-center gap-2">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <label for="sort" class="text-xs font-semibold text-on-surface-variant">Urutkan</label>
                <select id="sort" name="sort" onchange="this.form.submit()"
                        class="min-h-10 pl-3 pr-8 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="nama" @selected(request('sort') === 'nama')>Nama A-Z</option>
                    <option value="harga" @selected(request('sort') === 'harga')>Harga (Murah - Premium)</option>
                </select>
            </form>
        </div>

        @if($kafes->isEmpty())
            <div class="flex flex-col items-center justify-center text-center p-8 md:p-12 rounded-lg bg-surface-container-low border border-outline-variant gap-4">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-surface-variant text-primary">
                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">search_off</span>
                </span>
                <div class="flex flex-col gap-1 max-w-md">
                    <h2 class="font-display text-xl font-semibold text-on-surface">Kafe tidak ditemukan</h2>
                    <p class="text-sm text-on-surface-variant">
                        Coba kata kunci lain atau pilih kategori yang berbeda untuk melihat daftar kafe di Yogyakarta.
                    </p>
                </div>
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                    Reset Filter
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach($kafes as $kafe)
                    @include('components.kafe-card.kafe-card', ['kafe' => $kafe])
                @endforeach
            </div>

            <div class="mt-2">
                {{ $kafes->appends(request()->query())->links() }}
            </div>
        @endif
    </section>

</div>
@endsection

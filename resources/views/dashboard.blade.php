<x-app-layout>
    <x-slot name="header">
        @if(auth()->user()->isAdmin())
            <div class="flex flex-col gap-1">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Dashboard Admin</h1>
                <p class="text-sm text-on-surface-variant">Ringkasan direktori kafe pet-friendly di Yogyakarta.</p>
            </div>
        @else
            <div class="flex flex-col gap-1">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Dashboard Pengguna</h1>
                <p class="text-sm text-on-surface-variant">Halo, {{ auth()->user()->name }}! Temukan kafe pet-friendly favoritmu di Yogyakarta.</p>
            </div>
        @endif
    </x-slot>

    @if(auth()->user()->isAdmin())

    @php
        $totalKategori = array_sum($kategoriChart['data'] ?? []);
        $totalHarga = array_sum($hargaChart['data'] ?? []);
    @endphp

    <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-8 flex flex-col gap-8">

        <!-- Statistik Utama -->
        <section aria-label="Statistik utama" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold text-on-surface-variant">Total Kafe</span>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-surface-variant text-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
                    </span>
                </div>
                <p class="font-display text-4xl font-bold text-on-surface tabular-nums">{{ number_format($totalKafe) }}</p>
            </article>

            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold text-on-surface-variant">Total User Terdaftar</span>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">group</span>
                    </span>
                </div>
                <p class="font-display text-4xl font-bold text-on-surface tabular-nums">{{ number_format($totalUser) }}</p>
            </article>
        </section>

        <!-- Aksi Cepat -->
        <section aria-label="Aksi cepat" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_note</span>
                Kelola Data Kafe
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">group</span>
                Lihat Daftar Pengguna
            </a>
            <a href="{{ url('/') }}"
               class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                Lihat Halaman Depan
            </a>
        </section>

        <!-- Grafik -->
        <section aria-label="Grafik statistik" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 flex flex-col gap-4">
                <div class="flex flex-col gap-1 border-b border-outline-variant pb-4">
                    <h2 class="font-display text-lg font-semibold text-on-surface">Jumlah Kafe per Kategori</h2>
                    <p class="text-sm text-on-surface-variant">Sebaran {{ number_format($totalKategori) }} kafe berdasarkan kategori utama.</p>
                </div>
                @if($totalKategori > 0)
                    <div class="relative h-64 w-full">
                        <canvas id="kategoriChart" aria-label="Grafik batang jumlah kafe per kategori" role="img"></canvas>
                    </div>
                @else
                    <div class="h-64 w-full flex flex-col items-center justify-center gap-2 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">bar_chart</span>
                        <p class="text-sm">Belum ada data kategori kafe.</p>
                    </div>
                @endif
            </article>

            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 flex flex-col gap-4">
                <div class="flex flex-col gap-1 border-b border-outline-variant pb-4">
                    <h2 class="font-display text-lg font-semibold text-on-surface">Distribusi Harga</h2>
                    <p class="text-sm text-on-surface-variant">Perbandingan kafe dengan harga Murah, Sedang, dan Premium.</p>
                </div>
                @if($totalHarga > 0)
                    <div class="relative h-64 w-full">
                        <canvas id="hargaChart" aria-label="Grafik donat distribusi harga kafe" role="img"></canvas>
                    </div>
                @else
                    <div class="h-64 w-full flex flex-col items-center justify-center gap-2 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">donut_large</span>
                        <p class="text-sm">Belum ada data rentang harga kafe.</p>
                    </div>
                @endif
            </article>
        </section>

        <!-- Kafe Terbaru -->
        <section aria-label="5 kafe terbaru" class="rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden flex flex-col">
            <div class="p-6 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <h2 class="font-display text-lg font-semibold text-on-surface">5 Kafe Terbaru</h2>
                    <p class="text-sm text-on-surface-variant">Listing terakhir yang ditambahkan ke direktori.</p>
                </div>
                <a href="{{ route('admin.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat semua</a>
            </div>

            @if($kafeTerbaru->isEmpty())
                <p class="p-8 text-center text-sm text-on-surface-variant">Belum ada data kafe.</p>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/60 text-on-surface-variant">
                                <th scope="col" class="py-3 px-6 text-xs font-semibold">Nama Kafe</th>
                                <th scope="col" class="py-3 px-6 text-xs font-semibold whitespace-nowrap">Kategori</th>
                                <th scope="col" class="py-3 px-6 text-xs font-semibold whitespace-nowrap">Harga</th>
                                <th scope="col" class="py-3 px-6 text-xs font-semibold whitespace-nowrap">Area</th>
                                <th scope="col" class="py-3 px-6 text-xs font-semibold whitespace-nowrap">Ditambahkan</th>
                                <th scope="col" class="py-3 px-6 text-xs font-semibold text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/70">
                            @foreach($kafeTerbaru as $kafe)
                                @php
                                    $hargaBadge = match ($kafe->price_range) {
                                        'Murah' => 'bg-primary text-on-primary',
                                        'Sedang' => 'bg-secondary-container text-on-secondary-container border border-outline-variant/40',
                                        'Premium' => 'bg-secondary text-on-secondary',
                                        default => 'bg-surface-container text-on-surface border border-outline-variant',
                                    };
                                @endphp
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $kafe->image_url ?: 'https://placehold.co/80x80?text=Kafe' }}"
                                                 alt="{{ $kafe->name }}"
                                                 loading="lazy"
                                                 onerror="this.onerror=null;this.src='https://placehold.co/80x80?text=Kafe';"
                                                 class="w-11 h-11 rounded-md object-cover border border-outline-variant shrink-0">
                                            <span class="font-display text-sm font-semibold text-on-surface">{{ $kafe->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-6 whitespace-nowrap">
                                        @if($kafe->category)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold border border-outline-variant">
                                                {{ $kafe->category }}
                                            </span>
                                        @else
                                            <span class="text-sm text-on-surface-variant">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 whitespace-nowrap">
                                        @if($kafe->price_range)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $hargaBadge }}">
                                                {{ $kafe->price_range }}
                                            </span>
                                        @else
                                            <span class="text-sm text-on-surface-variant">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-sm text-on-surface-variant whitespace-nowrap">{{ $kafe->area ?? '-' }}</td>
                                    <td class="py-3 px-6 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $kafe->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="py-3 px-6 text-right whitespace-nowrap">
                                        <a href="{{ url('/kafe/' . $kafe->id) }}" class="text-sm font-semibold text-primary hover:underline">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

    </div>

    @if($totalKategori > 0 || $totalHarga > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const kategori = @json($kategoriChart);
                const harga = @json($hargaChart);

                const kategoriEl = document.getElementById('kategoriChart');
                if (kategoriEl) {
                    new Chart(kategoriEl, {
                        type: 'bar',
                        data: {
                            labels: kategori.labels,
                            datasets: [{
                                label: 'Jumlah Kafe',
                                data: kategori.data,
                                backgroundColor: ['#0F5238', '#2D6A4F', '#52796F', '#904D00', '#D97706'],
                                borderRadius: 6,
                                maxBarThickness: 48,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { precision: 0, color: '#404943' },
                                    grid: { color: '#ECEEEB' },
                                },
                                x: {
                                    ticks: { color: '#404943' },
                                    grid: { display: false },
                                },
                            },
                        },
                    });
                }

                const hargaEl = document.getElementById('hargaChart');
                if (hargaEl) {
                    new Chart(hargaEl, {
                        type: 'doughnut',
                        data: {
                            labels: harga.labels,
                            datasets: [{
                                data: harga.data,
                                backgroundColor: ['#0F5238', '#D97706', '#FFEDE3'],
                                borderColor: ['#0F5238', '#D97706', '#BFC9C1'],
                                borderWidth: 1,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '60%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { color: '#404943', usePointStyle: true, padding: 16 },
                                },
                            },
                        },
                    });
                }
            });
        </script>
    @endif

    @else

        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-8">
            <section class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 md:p-10 flex flex-col gap-6">
                <div class="flex items-start gap-4">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-surface-variant text-primary shrink-0">
                        <span class="material-symbols-outlined text-[26px]" aria-hidden="true">waving_hand</span>
                    </span>
                    <div class="flex flex-col gap-1">
                        <h2 class="font-display text-xl md:text-2xl font-semibold text-on-surface">Halo, {{ auth()->user()->name }}!</h2>
                        <p class="text-sm md:text-base text-on-surface-variant text-pretty">
                            Selamat datang di JogjaPaws. Temukan kafe ramah anabul untuk nongkrong santai bersama hewan peliharaanmu.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-5 border-t border-outline-variant">
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                        Jelajahi Kafe
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                        Edit Profil
                    </a>
                </div>
            </section>
        </div>

    @endif
</x-app-layout>

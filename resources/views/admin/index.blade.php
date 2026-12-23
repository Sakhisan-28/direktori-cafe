<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Kelola Daftar Kafe</h1>
                <p class="text-sm text-on-surface-variant">Tambah, ubah, atau hapus listing kafe pet-friendly di Yogyakarta.</p>
            </div>
            <a href="{{ route('admin.create') }}"
               class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                Tambah Kafe
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-8 flex flex-col gap-6">

        @if(session('status'))
            <div class="flex items-start gap-2 p-4 rounded-md bg-surface-variant text-primary border border-outline-variant text-sm font-medium" role="status">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <section class="rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden flex flex-col">
            @if($kafes->isEmpty())
                <div class="flex flex-col items-center justify-center text-center gap-3 p-10">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-surface-variant text-primary">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">storefront</span>
                    </span>
                    <div class="flex flex-col gap-1 max-w-md">
                        <h2 class="font-display text-xl font-semibold text-on-surface">Belum ada data kafe</h2>
                        <p class="text-sm text-on-surface-variant">Tambahkan kafe pet-friendly pertama untuk mulai mengisi direktori.</p>
                    </div>
                    <a href="{{ route('admin.create') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-10 px-5 py-2 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        Tambah Kafe
                    </a>
                </div>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/60 text-on-surface-variant">
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">ID</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold">Nama Kafe</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Kategori</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Harga</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Area</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Jam Buka</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/70">
                            @foreach($kafes as $kafe)
                                @php
                                    $hargaBadge = match ($kafe->price_range) {
                                        'Murah' => 'bg-primary text-on-primary',
                                        'Sedang' => 'bg-secondary-container text-on-secondary-container border border-outline-variant/40',
                                        'Premium' => 'bg-secondary text-on-secondary',
                                        default => 'bg-surface-container text-on-surface border border-outline-variant',
                                    };
                                @endphp
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-4 md:px-6 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                                        #{{ str_pad($kafe->id, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-3 px-4 md:px-6">
                                        <span class="font-display text-base font-semibold text-on-surface">{{ $kafe->name }}</span>
                                    </td>
                                    <td class="py-3 px-4 md:px-6 whitespace-nowrap">
                                        @if($kafe->category)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold border border-outline-variant">
                                                {{ $kafe->category }}
                                            </span>
                                        @else
                                            <span class="text-on-surface-variant">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 md:px-6 whitespace-nowrap">
                                        @if($kafe->price_range)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $hargaBadge }}">
                                                {{ $kafe->price_range }}
                                            </span>
                                        @else
                                            <span class="text-on-surface-variant">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 md:px-6 text-sm text-on-surface-variant whitespace-nowrap">{{ $kafe->area ?? '-' }}</td>
                                    <td class="py-3 px-4 md:px-6 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">{{ $kafe->hours ?? '-' }}</td>
                                    <td class="py-3 px-4 md:px-6 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.edit', $kafe) }}"
                                               class="inline-flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container hover:text-primary transition-colors"
                                               aria-label="Ubah {{ $kafe->name }}" title="Ubah">
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                            </a>
                                            <form action="{{ route('admin.destroy', $kafe) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Hapus kafe ini? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container hover:text-error transition-colors"
                                                        aria-label="Hapus {{ $kafe->name }}" title="Hapus">
                                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 md:px-6 py-4 bg-surface-container-low border-t border-outline-variant flex flex-wrap items-center justify-between gap-3 text-sm text-on-surface-variant">
                    <p>
                        Menampilkan <span class="font-semibold text-on-surface tabular-nums">{{ $kafes->firstItem() }}</span>
                        &ndash; <span class="font-semibold text-on-surface tabular-nums">{{ $kafes->lastItem() }}</span>
                        dari <span class="font-semibold text-on-surface tabular-nums">{{ $kafes->total() }}</span> kafe
                    </p>
                    <div>{{ $kafes->links() }}</div>
                </div>
            @endif
        </section>

    </div>
</x-app-layout>

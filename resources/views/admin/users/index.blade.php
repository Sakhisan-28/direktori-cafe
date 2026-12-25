<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Daftar Pengguna</h1>
                <p class="text-sm text-on-surface-variant">Pantau pengguna terdaftar, role, dan jumlah kafe favoritnya.</p>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center gap-2 min-h-10 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-8 flex flex-col gap-6">

        <section class="rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden flex flex-col">
            <!-- Pencarian nama -->
            <form action="{{ route('admin.users.index') }}" method="GET" role="search"
                  class="p-4 md:p-6 border-b border-outline-variant flex flex-col sm:flex-row sm:items-end gap-3">
                <div class="flex-1 flex flex-col gap-1.5">
                    <label for="q" class="text-xs font-semibold text-on-surface-variant">Cari nama pengguna</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                        <input id="q" type="search" name="q" value="{{ request('q') }}"
                               placeholder="Ketik nama pengguna..."
                               class="w-full min-h-12 pl-11 pr-3 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 min-h-12 px-5 py-2 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        Cari
                    </button>
                    @if(request()->filled('q'))
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center justify-center gap-2 min-h-12 px-5 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if($users->isEmpty())
                <div class="flex flex-col items-center justify-center text-center gap-3 p-10">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-surface-variant text-primary">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">group</span>
                    </span>
                    @if(request()->filled('q'))
                        <div class="flex flex-col gap-1 max-w-md">
                            <h2 class="font-display text-xl font-semibold text-on-surface">Pengguna tidak ditemukan</h2>
                            <p class="text-sm text-on-surface-variant">Tidak ada pengguna dengan nama yang cocok dengan pencarianmu.</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center justify-center gap-2 min-h-10 px-5 py-2 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                            Reset Pencarian
                        </a>
                    @else
                        <div class="flex flex-col gap-1 max-w-md">
                            <h2 class="font-display text-xl font-semibold text-on-surface">Belum ada pengguna terdaftar</h2>
                            <p class="text-sm text-on-surface-variant">Pengguna yang mendaftar di JogjaPaws akan muncul di daftar ini.</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/60 text-on-surface-variant">
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">No</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold">Nama</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Role</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Jumlah Favorit</th>
                                <th scope="col" class="py-3 px-4 md:px-6 text-xs font-semibold whitespace-nowrap">Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/70">
                            @foreach($users as $user)
                                @php
                                    $isAdmin = $user->role === 'admin';
                                @endphp
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-4 md:px-6 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ ($users->firstItem() ?? 0) + $loop->index }}
                                    </td>
                                    <td class="py-3 px-4 md:px-6">
                                        <span class="font-display text-base font-semibold text-on-surface">{{ $user->name }}</span>
                                    </td>
                                    <td class="py-3 px-4 md:px-6 whitespace-nowrap">
                                        @if($isAdmin)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary text-on-primary text-xs font-semibold">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">shield_person</span>
                                                Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-semibold border border-outline-variant/40">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">person</span>
                                                User
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 md:px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 font-mono text-xs text-on-surface tabular-nums">
                                            <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">bookmark</span>
                                            {{ number_format($user->favorites_count) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 md:px-6 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 md:px-6 py-4 bg-surface-container-low border-t border-outline-variant flex flex-wrap items-center justify-between gap-3 text-sm text-on-surface-variant">
                    <p>
                        Menampilkan <span class="font-semibold text-on-surface tabular-nums">{{ $users->firstItem() }}</span>
                        &ndash; <span class="font-semibold text-on-surface tabular-nums">{{ $users->lastItem() }}</span>
                        dari <span class="font-semibold text-on-surface tabular-nums">{{ $users->total() }}</span> pengguna
                    </p>
                    <div>{{ $users->appends(request()->query())->links() }}</div>
                </div>
            @endif
        </section>

    </div>
</x-app-layout>

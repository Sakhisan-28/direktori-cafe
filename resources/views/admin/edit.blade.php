<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3">
            <a href="{{ route('admin.index') }}"
               class="inline-flex items-center gap-1.5 self-start text-sm font-semibold text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke Admin Panel
            </a>
            <div class="flex flex-col gap-1">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-on-surface">Edit Kafe</h1>
                <p class="text-sm text-on-surface-variant">Perbarui data <span class="font-semibold text-on-surface">{{ $kafe->name }}</span>.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 md:px-6 py-8">
        <div class="rounded-lg bg-surface-container-lowest border border-outline-variant p-6 md:p-8">
            <form action="{{ route('admin.update', $kafe) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')
                @include('admin._form')

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-5 border-t border-outline-variant">
                    <a href="{{ route('admin.index') }}"
                       class="inline-flex items-center justify-center min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                        Perbarui Kafe
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

@php($kafe = $kafe ?? null)

@php
    $fields = [
        'name' => ['label' => 'Nama Kafe', 'type' => 'text', 'placeholder' => 'Contoh: Kopi Nalar Seturan', 'required' => true],
        'category' => ['label' => 'Kategori', 'type' => 'text', 'placeholder' => 'Outdoor, Co-Working, Tenang, 24 Jam, Instagramable', 'required' => false],
        'price_range' => ['label' => 'Rentang Harga', 'type' => 'text', 'placeholder' => 'Murah, Sedang, atau Premium', 'required' => false],
        'area' => ['label' => 'Area / Kecamatan', 'type' => 'text', 'placeholder' => 'Depok, Sleman', 'required' => false],
        'address' => ['label' => 'Alamat Lengkap', 'type' => 'text', 'placeholder' => 'Jl. Seturan Raya No. 48, Sleman', 'required' => false],
        'phone' => ['label' => 'Telepon', 'type' => 'text', 'placeholder' => '+62 812-xxxx-xxxx', 'required' => false],
        'hours' => ['label' => 'Jam Buka', 'type' => 'text', 'placeholder' => '08:00 - 22:00', 'required' => false],
        'image_url' => ['label' => 'URL Gambar', 'type' => 'url', 'placeholder' => 'https://...', 'required' => false],
        'map_url' => ['label' => 'URL Peta', 'type' => 'url', 'placeholder' => 'https://maps.google.com/...', 'required' => false],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    @foreach($fields as $field => $meta)
        <div class="flex flex-col gap-1.5">
            <label for="{{ $field }}" class="text-xs font-semibold text-on-surface-variant">
                {{ $meta['label'] }} @if($meta['required'])<span class="text-error" aria-hidden="true">*</span>@endif
            </label>
            <input type="{{ $meta['type'] }}"
                   id="{{ $field }}" name="{{ $field }}"
                   value="{{ old($field, $kafe?->$field) }}"
                   placeholder="{{ $meta['placeholder'] }}"
                   @if($meta['required']) required @endif
                   class="w-full min-h-12 px-4 py-2.5 rounded-md bg-surface-container-lowest text-on-surface text-sm border @error($field) border-error focus:border-error focus:ring-error/20 @else border-outline-variant focus:border-primary focus:ring-primary/20 @enderror focus:ring-2 focus:outline-none transition-colors placeholder:text-on-surface-variant/70">
            @error($field)
                <p class="flex items-start gap-1 text-xs text-error" role="alert">
                    <span class="material-symbols-outlined text-[15px] leading-none mt-px" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>
    @endforeach

    <div class="sm:col-span-2 flex flex-col gap-1.5">
        <label for="description" class="text-xs font-semibold text-on-surface-variant">Deskripsi</label>
        <textarea id="description" name="description" rows="5"
                  placeholder="Ceritakan suasana ramah hewan peliharaan di kafe ini..."
                  class="w-full px-4 py-2.5 rounded-md bg-surface-container-lowest text-on-surface text-sm border @error('description') border-error focus:border-error focus:ring-error/20 @else border-outline-variant focus:border-primary focus:ring-primary/20 @enderror focus:ring-2 focus:outline-none transition-colors placeholder:text-on-surface-variant/70">{{ old('description', $kafe?->description) }}</textarea>
        @error('description')
            <p class="flex items-start gap-1 text-xs text-error" role="alert">
                <span class="material-symbols-outlined text-[15px] leading-none mt-px" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>
</div>

<a href="{{ url('/kafe/' . $kafe->id) }}"
   class="group flex flex-col h-full rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
        <img src="{{ $kafe->image_url ?: 'https://placehold.co/400x300?text=No+Image' }}"
             alt="{{ $kafe->name }}"
             loading="lazy"
             onerror="this.onerror=null;this.src='https://placehold.co/400x300?text=No+Image';"
             class="w-full h-full object-cover transition duration-200 group-hover:scale-[1.02]">

        @if($kafe->category)
            @php
                $categoryIcon = match ($kafe->category) {
                    'Outdoor' => 'park',
                    'Co-Working' => 'laptop_mac',
                    'Tenang' => 'spa',
                    '24 Jam' => 'schedule',
                    'Instagramable' => 'photo_camera',
                    default => 'pets',
                };
            @endphp
            <span class="absolute top-4 left-4 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary text-xs font-semibold border border-outline-variant/70">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">{{ $categoryIcon }}</span>
                {{ $kafe->category }}
            </span>
        @endif

        @if($kafe->price_range)
            @php
                $badgeClass = match ($kafe->price_range) {
                    'Murah' => 'bg-primary text-on-primary',
                    'Sedang' => 'bg-secondary-container text-on-secondary-container border border-outline-variant/40',
                    'Premium' => 'bg-secondary text-on-secondary',
                    default => 'bg-surface-container text-on-surface',
                };
            @endphp
            <span class="absolute top-4 right-4 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold shadow-sm {{ $badgeClass }}">
                {{ $kafe->price_range }}
            </span>
        @endif
    </div>

    <div class="flex flex-col flex-1 justify-between p-5 gap-4">
        <div class="flex flex-col gap-1">
            <h3 class="font-display text-lg font-semibold leading-snug text-on-surface group-hover:text-primary transition-colors line-clamp-2">
                {{ $kafe->name }}
            </h3>
            <p class="text-sm text-on-surface-variant line-clamp-2">{{ $kafe->description }}</p>
        </div>

        <div class="flex items-center justify-between gap-2 pt-3 border-t border-outline-variant/60 text-on-surface-variant">
            <span class="inline-flex items-center gap-1 text-xs font-semibold min-w-0">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                <span class="truncate">{{ $kafe->area ?? '-' }}</span>
            </span>
            <span class="inline-flex items-center gap-1 font-mono text-xs tabular-nums shrink-0">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>
                <span>{{ $kafe->hours ?? '-' }}</span>
            </span>
        </div>
    </div>
</a>

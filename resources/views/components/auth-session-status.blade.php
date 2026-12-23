@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-md border border-outline-variant bg-surface-variant px-3 py-2 text-sm font-medium text-primary']) }}>
        {{ $status }}
    </div>
@endif

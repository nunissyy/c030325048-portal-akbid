@props(['tone' => 'pink', 'size' => 'md'])

@php
    $warna = $tone === 'green'
        ? 'bg-primary-container text-on-primary-container'
        : 'bg-tertiary text-on-tertiary';

    $ukuran = $size === 'sm' ? 'px-2.5 py-0.5 text-label-sm' : 'px-3 py-1 text-label-sm';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-full font-label {$ukuran} {$warna}"]) }}>
    {{ $slot }}
</span>

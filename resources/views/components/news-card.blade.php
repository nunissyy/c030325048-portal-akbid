@props(['berita'])

@php
    $tone = in_array($berita['kategori'], ['Kemitraan', 'Beasiswa & PMB'], true) ? 'green' : 'pink';
@endphp

<a href="{{ route('berita.show', $berita['slug']) }}"
   class="group flex h-full min-w-0 flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm transition-all duration-150 hover:border-primary hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
    <img src="{{ \App\Support\Media::url($berita['gambar'], 'hero_midwifery_students.jpg') }}"
         alt="{{ $berita['gambar_alt'] ?? $berita['judul'] }}"
         class="h-44 w-full object-cover sm:h-48"
         loading="lazy">

    <div class="flex flex-1 flex-col gap-2 p-4 sm:p-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-badge :tone="$tone" size="sm">{{ $berita['kategori'] }}</x-badge>
            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $berita['tanggal_ringkas'] }}</span>
        </div>

        <h3 class="font-title text-title-lg text-on-surface transition-colors duration-150 group-hover:text-primary break-words">
            {{ $berita['judul'] }}
        </h3>

        <p class="font-body text-body-sm text-on-surface-muted leading-relaxed">
            {{ $berita['ringkasan'] }}
        </p>
    </div>
</a>

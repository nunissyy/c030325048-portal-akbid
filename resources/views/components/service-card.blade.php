@props(['kegiatan'])

@php
    $tone = in_array($kegiatan['kategori'], ['Pelatihan Kader', 'Keluarga Sehat'], true) ? 'green' : 'pink';
@endphp

<a href="{{ route('pengabdian.show', $kegiatan['slug']) }}"
   class="group flex h-full min-w-0 flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm transition-all duration-150 hover:border-primary hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
    <img src="{{ \App\Support\Media::url($kegiatan['gambar'], 'hero_community_service.jpg') }}"
         alt="{{ $kegiatan['gambar_alt'] ?? $kegiatan['judul'] }}"
         class="h-44 w-full object-cover sm:h-48"
         loading="lazy">

    <div class="flex flex-1 flex-col gap-2 p-4 sm:p-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-badge :tone="$tone" size="sm">{{ $kegiatan['kategori'] }}</x-badge>
            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $kegiatan['tanggal_mulai_ringkas'] }}</span>
        </div>

        <h3 class="font-title text-title-lg text-on-surface transition-colors duration-150 group-hover:text-primary break-words">
            {{ $kegiatan['judul'] }}
        </h3>

        <p class="flex-1 font-body text-body-sm text-on-surface-muted leading-relaxed">
            {{ $kegiatan['ringkasan'] }}
        </p>

        <div class="flex items-start gap-1.5 border-t border-outline-variant pt-3 font-body text-body-sm text-on-surface-muted">
            <x-icon name="location_on" class="mt-0.5 w-4 h-4 shrink-0 text-secondary" />
            <span class="min-w-0 break-words">{{ $kegiatan['lokasi'] }}</span>
        </div>
    </div>
</a>

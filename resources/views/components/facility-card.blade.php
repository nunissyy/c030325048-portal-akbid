@props(['fasilitas', 'ringkas' => false])

<article class="flex h-full min-w-0 flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm">
    <img src="{{ \App\Support\Media::url($fasilitas['gambar'], 'hero_midwifery_students.jpg') }}"
         alt="{{ $fasilitas['alt'] ?? $fasilitas['nama'] }}"
         class="{{ $ringkas ? 'h-40' : 'h-48' }} w-full object-cover"
         loading="lazy">

    <div class="flex flex-1 flex-col gap-1.5 p-4 sm:p-gutter-lg">
        <h3 class="font-title text-title-md text-on-surface break-words sm:text-title-lg">
            {{ $fasilitas['nama'] }}
        </h3>

        @if (! empty($fasilitas['lokasi']))
            <p class="flex items-start gap-1.5 font-body text-body-sm text-on-surface-muted">
                <x-icon name="location_on" class="mt-0.5 w-4 h-4 shrink-0 text-secondary" />
                <span class="min-w-0 break-words">{{ $fasilitas['lokasi'] }}</span>
            </p>
        @endif

        <p class="font-body text-body-sm text-on-surface-muted leading-relaxed">
            {{ $fasilitas['deskripsi'] }}
        </p>
    </div>
</article>

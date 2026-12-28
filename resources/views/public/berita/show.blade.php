@extends('layouts.public')

@section('title', $berita['judul'] . ' — Akademi Kebidanan Cendekia Medika')

@section('meta_description', $berita['ringkasan'])

@section('content')
    @php
        $tone = in_array($berita['kategori'], ['Kemitraan', 'Beasiswa & PMB'], true) ? 'green' : 'pink';
    @endphp

    <div class="bg-surface py-section-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb & tautan kembali --}}
            <div class="mb-8 flex flex-col gap-3 border-b border-outline-variant pb-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-body text-body-sm text-on-surface-muted">
                    <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
                    <x-icon name="chevron_right" class="w-4 h-4 shrink-0" />
                    <a href="{{ route('berita.index') }}" class="hover:text-primary">Berita</a>
                    <x-icon name="chevron_right" class="w-4 h-4 shrink-0" />
                    <span class="font-label text-label-md text-on-surface">{{ \Illuminate\Support\Str::limit($berita['judul'], 40) }}</span>
                </nav>

                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-primary-hover">
                    <x-icon name="arrow_back" class="w-4 h-4" />
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <article class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                    <header class="flex flex-col gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :tone="$tone">{{ $berita['kategori'] }}</x-badge>
                            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $berita['tanggal_label'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-muted">• Oleh {{ $berita['penulis'] }}</span>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                            {{ $berita['judul'] }}
                        </h1>
                    </header>

                    <figure class="overflow-hidden rounded-md border border-outline-variant bg-surface-card">
                        <img src="{{ \App\Support\Media::url($berita['gambar'], 'hero_midwifery_students.jpg') }}"
                             alt="{{ $berita['gambar_alt'] ?? $berita['judul'] }}"
                             class="aspect-[16/9] w-full object-cover">
                        @if (! empty($berita['gambar_keterangan']))
                            <figcaption class="bg-surface-alt px-4 py-3 font-body text-body-sm text-on-surface-muted">
                                {{ $berita['gambar_keterangan'] }}
                            </figcaption>
                        @endif
                    </figure>

                    <div class="flex max-w-prose flex-col gap-4">
                        @foreach ($berita['isi'] as $paragraf)
                            <p class="font-body text-body-md text-on-surface text-pretty leading-relaxed {{ $loop->first ? 'text-body-lg' : '' }}">
                                {{ $paragraf }}
                            </p>
                        @endforeach

                        @if (! empty($berita['kutipan']))
                            <blockquote class="rounded-md border border-outline-variant bg-surface-alt p-4 sm:p-gutter-lg">
                                <p class="font-headline text-headline-sm text-on-surface text-pretty">
                                    "{{ $berita['kutipan']['teks'] }}"
                                </p>
                                <footer class="mt-2 font-body text-body-sm text-on-surface-muted">
                                    — {{ $berita['kutipan']['sumber'] }}
                                </footer>
                            </blockquote>
                        @endif
                    </div>
                </article>

                <aside class="flex min-w-0 flex-col gap-gutter-lg lg:col-span-4">
                    @if (count($beritaTerkait) > 0)
                        <div class="flex flex-col gap-4 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                            <h2 class="font-headline text-headline-sm text-on-surface">Berita Terkait</h2>

                            <div class="flex flex-col divide-y divide-outline-variant">
                                @foreach ($beritaTerkait as $item)
                                    <a href="{{ route('berita.show', $item['slug']) }}"
                                       class="group flex flex-col gap-1 py-3 first:pt-0 last:pb-0">
                                        <span class="font-label text-label-sm text-success">
                                            {{ $item['kategori'] }} • {{ $item['tanggal_ringkas'] }}
                                        </span>
                                        <span class="font-title text-title-md text-on-surface transition-colors group-hover:text-primary break-words">
                                            {{ $item['judul'] }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-3 rounded-md border border-outline-variant bg-surface-alt p-4 sm:p-gutter-lg">
                        <h3 class="font-title text-title-lg text-on-surface">Tertarik Bergabung?</h3>
                        <p class="font-body text-body-sm text-on-surface-muted">
                            Pendaftaran Mahasiswi Baru Tahun Akademik 2027/2028 Gelombang I segera dibuka.
                        </p>
                        <a href="{{ route('program-studi') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                            Lihat Informasi PMB
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection

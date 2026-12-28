@extends('layouts.public')

@section('title', $kegiatan['judul'] . ' — Akademi Kebidanan Cendekia Medika')

@section('meta_description', $kegiatan['ringkasan'])

@section('content')
    @php
        $tone = in_array($kegiatan['kategori'], ['Pelatihan Kader', 'Keluarga Sehat'], true) ? 'green' : 'pink';
        $rentangTanggal = $kegiatan['tanggal_selesai'] !== $kegiatan['tanggal_mulai']
            ? $kegiatan['tanggal_mulai_label'] . ' – ' . $kegiatan['tanggal_selesai_label']
            : $kegiatan['tanggal_mulai_label'];
    @endphp

    <div class="bg-surface py-section-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb & tautan kembali --}}
            <div class="mb-8 flex flex-col gap-3 border-b border-outline-variant pb-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-body text-body-sm text-on-surface-muted">
                    <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
                    <x-icon name="chevron_right" class="w-4 h-4 shrink-0" />
                    <a href="{{ route('pengabdian.index') }}" class="hover:text-primary">Pengabdian Masyarakat</a>
                    <x-icon name="chevron_right" class="w-4 h-4 shrink-0" />
                    <span class="font-label text-label-md text-on-surface">{{ \Illuminate\Support\Str::limit($kegiatan['judul'], 40) }}</span>
                </nav>

                <a href="{{ route('pengabdian.index') }}"
                   class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-primary-hover">
                    <x-icon name="arrow_back" class="w-4 h-4" />
                    <span>Kembali ke Daftar Pengabdian</span>
                </a>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <article class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                    <header class="flex flex-col gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :tone="$tone">{{ $kegiatan['kategori'] }}</x-badge>
                            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $rentangTanggal }}</span>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                            {{ $kegiatan['judul'] }}
                        </h1>
                    </header>

                    <figure class="overflow-hidden rounded-md border border-outline-variant bg-surface-card">
                        <img src="{{ \App\Support\Media::url($kegiatan['gambar'], 'hero_community_service.jpg') }}"
                             alt="{{ $kegiatan['gambar_alt'] ?? $kegiatan['judul'] }}"
                             class="aspect-[16/9] w-full object-cover">
                        @if (! empty($kegiatan['gambar_keterangan']))
                            <figcaption class="bg-surface-alt px-4 py-3 font-body text-body-sm text-on-surface-muted">
                                {{ $kegiatan['gambar_keterangan'] }}
                            </figcaption>
                        @endif
                    </figure>

                    <div class="flex max-w-prose flex-col gap-6">
                        @foreach ($kegiatan['deskripsi'] as $bagian)
                            <section class="flex flex-col gap-3">
                                <h2 class="font-headline text-headline-sm text-on-surface">{{ $bagian['judul'] }}</h2>
                                @foreach ($bagian['paragraf'] as $paragraf)
                                    <p class="font-body text-body-md text-on-surface text-pretty leading-relaxed">
                                        {{ $paragraf }}
                                    </p>
                                @endforeach
                            </section>
                        @endforeach
                    </div>
                </article>

                <aside class="flex min-w-0 flex-col gap-gutter-lg lg:col-span-4">
                    <div class="flex flex-col gap-4 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-on-surface">Ringkasan Kegiatan</h2>

                        <dl class="flex flex-col divide-y divide-outline-variant">
                            <div class="flex flex-col gap-0.5 pb-3">
                                <dt class="font-label text-label-sm text-on-surface-muted">Lokasi Pelaksanaan</dt>
                                <dd class="font-title text-title-md text-on-surface break-words">{{ $kegiatan['lokasi'] }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 py-3">
                                <dt class="font-label text-label-sm text-on-surface-muted">Tanggal Pelaksanaan</dt>
                                <dd class="font-title text-title-md text-on-surface tabular-nums">{{ $rentangTanggal }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 py-3">
                                <dt class="font-label text-label-sm text-on-surface-muted">Penanggung Jawab</dt>
                                <dd class="font-title text-title-md text-on-surface break-words">{{ $kegiatan['penanggung_jawab'] }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 py-3">
                                <dt class="font-label text-label-sm text-on-surface-muted">Jumlah Peserta</dt>
                                <dd class="font-title text-title-md text-on-surface tabular-nums">
                                    {{ $kegiatan['jumlah_peserta'] }} peserta
                                </dd>
                                <dd class="font-body text-body-sm text-on-surface-muted">{{ $kegiatan['peserta_rincian'] }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 pt-3">
                                <dt class="font-label text-label-sm text-on-surface-muted">Mitra Lapangan</dt>
                                <dd class="font-title text-title-md text-on-surface break-words">{{ $kegiatan['mitra'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    @if (count($kegiatanLain) > 0)
                        <div class="flex flex-col gap-4 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                            <h2 class="font-headline text-headline-sm text-on-surface">Kegiatan Lainnya</h2>
                            <div class="flex flex-col divide-y divide-outline-variant">
                                @foreach ($kegiatanLain as $item)
                                    <a href="{{ route('pengabdian.show', $item['slug']) }}"
                                       class="group flex flex-col gap-1 py-3 first:pt-0 last:pb-0">
                                        <span class="font-label text-label-sm text-success">
                                            {{ $item['kategori'] }} • {{ $item['tanggal_mulai_ringkas'] }}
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
                        <h3 class="font-title text-title-lg text-on-surface">Kemitraan Pengabdian</h3>
                        <p class="font-body text-body-sm text-on-surface-muted">
                            Puskesmas, sekolah, atau pemerintah desa yang ingin mengajukan kerja sama penyuluhan kesehatan dapat menghubungi LPPM kami.
                        </p>
                        <a href="{{ route('pengabdian.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                            Lihat Program Lainnya
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection

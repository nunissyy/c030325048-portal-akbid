@extends('layouts.public')

@section('title', 'Beranda — Akademi Kebidanan Cendekia Medika')

@section('content')
    {{-- 1. Hero Slider --}}
    <section aria-label="Sorotan Utama Kampus"
             x-data="heroSlider({{ count($heroSlides) }})"
             @mouseenter="stop()"
             @mouseleave="start()"
             @focusin="stop()"
             @focusout="start()"
             class="relative overflow-hidden bg-ink">
        @foreach ($heroSlides as $slide)
            <div x-show="current === {{ $loop->index }}"
                 @if ($loop->index !== 0) x-cloak @endif
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="relative flex min-h-[460px] items-center sm:min-h-[520px]">
                <img src="{{ asset('images/' . $slide['gambar']) }}"
                     alt="{{ $slide['alt'] }}"
                     class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-ink/60"></div>

                <div class="relative z-10 mx-auto w-full max-w-6xl px-4 py-14 sm:px-6 sm:py-section-lg lg:px-8">
                    <div class="flex max-w-xl flex-col gap-4">
                        <x-badge class="self-start">{{ $slide['badge'] }}</x-badge>

                        @if ($loop->first)
                            <h1 class="font-display text-display-lg-mobile text-on-primary text-balance sm:text-display-lg">
                                {{ $slide['judul'] }}
                            </h1>
                        @else
                            <h2 class="font-display text-display-lg-mobile text-on-primary text-balance sm:text-display-lg">
                                {{ $slide['judul'] }}
                            </h2>
                        @endif

                        <p class="font-body text-body-md text-on-primary text-pretty leading-relaxed sm:text-body-lg">
                            {{ $slide['deskripsi'] }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-1 sm:gap-4">
                            <a href="{{ $slide['cta_utama']['url'] }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                                {{ $slide['cta_utama']['label'] }}
                            </a>

                            @if ($slide['cta_kedua'])
                                <a href="{{ $slide['cta_kedua']['url'] }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-alt focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                                    {{ $slide['cta_kedua']['label'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Kontrol slider --}}
        <div class="absolute bottom-5 left-0 right-0 z-20 sm:bottom-6">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                    @foreach ($heroSlides as $slide)
                        <button type="button"
                                @click="go({{ $loop->index }})"
                                role="tab"
                                :aria-selected="current === {{ $loop->index }} ? 'true' : 'false'"
                                :aria-label="'Slide ' + {{ $loop->index + 1 }} + ': ' + @js($slide['judul'])"
                                class="h-2.5 rounded-full transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary"
                                :class="current === {{ $loop->index }} ? 'w-8 bg-on-primary' : 'w-2.5 bg-on-primary/50 hover:bg-on-primary/80'"></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-on-primary/20 text-on-primary transition-colors duration-150 hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                        <x-icon name="chevron_left" class="w-5 h-5" />
                    </button>
                    <button type="button" @click="next()" aria-label="Slide berikutnya"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-on-primary/20 text-on-primary transition-colors duration-150 hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                        <x-icon name="chevron_right" class="w-5 h-5" />
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Pimpinan --}}
    <section id="sambutan" class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <div class="mx-auto w-full max-w-xs lg:col-span-4 lg:max-w-none">
                    <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-card shadow-sm">
                        <img src="{{ asset('images/' . $sambutan['foto']) }}"
                             alt="{{ $sambutan['alt'] }}"
                             class="aspect-[3/4] w-full object-cover"
                             loading="lazy">
                        <div class="border-t border-outline-variant bg-surface-card p-4">
                            <p class="font-title text-title-md text-on-surface">{{ $sambutan['nama'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-muted">{{ $sambutan['jabatan'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex min-w-0 flex-col gap-4 lg:col-span-8 lg:pl-4">
                    <x-badge class="self-start">{{ $sambutan['badge'] }}</x-badge>

                    <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                        {{ $sambutan['judul'] }}
                    </h2>

                    <p class="max-w-prose font-body text-body-md text-on-surface text-pretty leading-relaxed sm:text-body-lg">
                        {{ $sambutan['paragraf'][0] }}
                    </p>

                    <p class="max-w-prose font-body text-body-md text-on-surface-muted text-pretty leading-relaxed">
                        {{ $sambutan['paragraf'][1] }}
                    </p>

                    <div class="grid grid-cols-1 gap-4 border-t border-outline-variant pt-4 sm:grid-cols-3 sm:gap-gutter-lg">
                        @foreach ($sambutan['statistik'] as $stat)
                            <div>
                                <p class="font-headline text-headline-sm text-primary tabular-nums sm:text-headline-md">
                                    {{ $stat['nilai'] }}
                                </p>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Berita Terbaru & Pengumuman --}}
    <section class="bg-surface-alt py-section-sm sm:py-section-lg">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-gutter-xl">
                {{-- Berita Terbaru --}}
                <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                    <x-section-heading badge="Kabar Kampus"
                                       title="Berita Terbaru"
                                       :link="route('berita.index')"
                                       link-text="Semua Berita" />

                    <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2">
                        @foreach ($beritaTerbaru as $berita)
                            <x-news-card :berita="$berita" />
                        @endforeach
                    </div>
                </div>

                {{-- Pengumuman --}}
                <div class="flex min-w-0 flex-col gap-6 lg:col-span-4">
                    <div>
                        <x-badge tone="green" class="mb-2">Informasi Resmi</x-badge>
                        <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-md">Pengumuman</h2>
                    </div>

                    <div class="divide-y divide-outline-variant overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm">
                        @foreach ($pengumuman as $info)
                            <div class="flex flex-col gap-1 p-4 sm:p-gutter-lg">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-success">
                                        <span class="h-2 w-2 rounded-full bg-tertiary" aria-hidden="true"></span>
                                        {{ $info['kategori'] }}
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $info['tanggal_ringkas'] }}</span>
                                </div>
                                <h3 class="font-title text-title-md text-on-surface break-words">{{ $info['judul'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $info['ringkasan'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Pengabdian Masyarakat Terbaru --}}
    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-lg lg:px-8">
            <x-section-heading badge="Tri Dharma Perguruan Tinggi"
                               title="Pengabdian Masyarakat Terbaru"
                               :link="route('pengabdian.index')"
                               link-text="Semua Pengabdian" />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($pengabdianTerbaru as $kegiatan)
                    <x-service-card :kegiatan="$kegiatan" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Program Studi --}}
    <section id="program-studi" class="bg-surface-alt py-section-sm sm:py-section-lg">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <div class="flex min-w-0 flex-col gap-4 lg:col-span-5">
                    <x-badge class="self-start">Pendidikan Vokasi</x-badge>

                    <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                        Program Studi Diploma III Kebidanan
                    </h2>

                    <p class="font-body text-body-md text-on-surface text-pretty leading-relaxed">
                        Terakreditasi <strong>Baik Sekali</strong> oleh LAM-PTKes. Kurikulum memadukan 60% praktik laboratorium dan klinik serta 40% teori kebidanan selama 6 semester.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('program-studi') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                            Jelajahi Program Studi
                        </a>
                        <a href="{{ route('fasilitas') }}"
                           class="inline-flex items-center justify-center rounded-[10px] border border-primary bg-surface-card px-5 py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                            Lihat Fasilitas
                        </a>
                    </div>
                </div>

                <div class="grid min-w-0 grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:col-span-7">
                    @foreach ($keunggulanProdi as $item)
                        <article class="flex flex-col gap-2 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                            <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-subtle text-secondary">
                                <x-icon :name="$item['ikon']" class="w-5 h-5" />
                            </span>
                            <h3 class="font-title text-title-md text-on-surface break-words sm:text-title-lg">{{ $item['judul'] }}</h3>
                            <p class="font-body text-body-sm text-on-surface-muted leading-relaxed">{{ $item['deskripsi'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Fasilitas Kampus --}}
    <section id="fasilitas" class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-lg lg:px-8">
            <x-section-heading badge="Sarana Pembelajaran"
                               title="Fasilitas Laboratorium & Kampus"
                               description="Lingkungan belajar yang nyaman dan terstandar untuk mendukung penguasaan kompetensi klinik." />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($fasilitas as $item)
                    <x-facility-card :fasilitas="$item" :ringkas="true" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Testimoni --}}
    <section class="bg-surface-alt py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-lg lg:px-8">
            <x-section-heading badge="Suara Mereka"
                               title="Testimoni Mahasiswa, Orang Tua & Mitra"
                               align="center" />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                @foreach ($testimoni as $item)
                    <article class="flex h-full flex-col justify-between gap-4 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                        <p class="font-body text-body-md text-on-surface text-pretty leading-relaxed">
                            "{{ $item['kutipan'] }}"
                        </p>

                        <div class="flex items-center gap-3 border-t border-outline-variant pt-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full font-title text-title-md {{ $item['warna'] === 'tertiary' ? 'bg-tertiary text-on-tertiary' : 'bg-primary-container text-on-primary-container' }}">
                                {{ $item['inisial'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-on-surface break-words">{{ $item['nama'] }}</p>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $item['peran'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@extends('layouts.public')

@section('title', 'Profil — Akademi Kebidanan Cendekia Medika')

@section('content')
    <x-page-header title="Profil Akademi Kebidanan Cendekia Medika"
                   :description="$profil['singkat']"
                   :breadcrumb="['Beranda' => route('beranda'), 'Profil' => null]" />

    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-gutter-xl lg:px-8">
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-7">
                <x-badge class="self-start">Tentang Kampus</x-badge>
                <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                    Mendidik Bidan yang Kompeten dan Mengabdi
                </h2>

                @foreach ($profil['sejarah'] as $paragraf)
                    <p class="max-w-prose font-body text-body-md text-on-surface text-pretty leading-relaxed">
                        {{ $paragraf }}
                    </p>
                @endforeach

                <div class="grid grid-cols-1 gap-4 border-t border-outline-variant pt-4 sm:grid-cols-3">
                    @foreach ($profil['nilai'] as $nilai)
                        <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm">
                            <h3 class="font-title text-title-md text-primary">{{ $nilai['judul'] }}</h3>
                            <p class="mt-1 font-body text-body-sm text-on-surface-muted">{{ $nilai['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="min-w-0 lg:col-span-5">
                <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm">
                    <img src="{{ asset('images/' . $sambutan['foto']) }}"
                         alt="{{ $sambutan['alt'] }}"
                         class="h-72 w-full object-cover object-top sm:h-80"
                         loading="lazy">
                    <div class="border-t border-outline-variant p-4 sm:p-gutter-lg">
                        <p class="font-title text-title-lg text-on-surface">{{ $sambutan['nama'] }}</p>
                        <p class="font-body text-body-sm text-on-surface-muted">{{ $sambutan['jabatan'] }}</p>
                        <p class="mt-3 font-body text-body-sm text-on-surface leading-relaxed">
                            "{{ $sambutan['judul'] }}"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-alt py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-lg lg:px-8">
            <x-section-heading badge="Arah Kampus"
                               title="Visi & Misi"
                               description="Komitmen Akademi Kebidanan Cendekia Medika dalam menyelenggarakan pendidikan, penelitian, dan pengabdian masyarakat." />

            <div class="grid grid-cols-1 gap-gutter-lg lg:grid-cols-12">
                <article class="flex min-w-0 flex-col gap-3 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg lg:col-span-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-subtle text-primary">
                        <x-icon name="target" class="w-5 h-5" />
                    </span>
                    <h3 class="font-headline text-headline-sm text-on-surface">Visi</h3>
                    <p class="font-body text-body-md text-on-surface text-pretty leading-relaxed">
                        {{ $profil['visi'] }}
                    </p>
                </article>

                <article class="flex min-w-0 flex-col gap-4 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg lg:col-span-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-subtle text-primary">
                            <x-icon name="check" class="w-5 h-5" />
                        </span>
                        <h3 class="font-headline text-headline-sm text-on-surface">Misi</h3>
                    </div>

                    <ol class="flex flex-col gap-3">
                        @foreach ($profil['misi'] as $misi)
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-on-primary font-label text-label-sm tabular-nums">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="min-w-0 font-body text-body-md text-on-surface leading-relaxed">{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ol>
                </article>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.admin')

@section('title', ($program->exists ? 'Sunting' : 'Tambah') . ' Program Studi')
@section('page_title', ($program->exists ? 'Sunting' : 'Tambah') . ' Program Studi')
@section('page_description', 'Lengkapi informasi program studi')

@section('content')
    @php
        $normalTeks = function ($nilai, $format = null) {
            if (is_array($nilai)) {
                return collect($nilai)->map(function ($item) use ($format) {
                    if (is_array($item)) {
                        return $format ? $format($item) : implode('; ', array_filter($item));
                    }
                    return (string) $item;
                })->implode("\n");
            }
            return (string) $nilai;
        };

        $keunggulanTeks = $normalTeks(
            old('keunggulan', $program->keunggulan ?? []),
            fn ($item) => ($item['ikon'] ?? '').'|'.($item['judul'] ?? '').'|'.($item['deskripsi'] ?? '')
        );
        $kompetensiTeks = $normalTeks(old('kompetensi', $program->kompetensi ?? []));
        $prospekTeks = $normalTeks(old('prospek', $program->prospek ?? []));
    @endphp

    <form method="POST"
          action="{{ $program->exists ? route('admin.program-studi.update', $program) : route('admin.program-studi.store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($program->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Identitas Program Studi</h2>

            <x-admin.input name="nama" label="Nama Program Studi" :value="$program->nama" required />
            <x-admin.input name="slug" label="Slug (opsional)" :value="$program->slug" placeholder="Kosongkan untuk dibuat otomatis" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="jenjang" label="Jenjang" :value="$program->jenjang" placeholder="D3" />
                <x-admin.input name="gelar" label="Gelar Lulusan" :value="$program->gelar" required />
                <x-admin.input name="masa_studi" label="Masa Studi" :value="$program->masa_studi" required />
                <x-admin.input name="akreditasi" label="Akreditasi" :value="$program->akreditasi" required />
                <x-admin.input name="sk" label="Nomor SK" :value="$program->sk" />
                <x-admin.input name="urutan" label="Urutan" type="number" min="0" :value="$program->urutan ?? 0" />
            </div>

            <x-admin.textarea name="deskripsi" label="Deskripsi Program Studi" :value="$program->deskripsi" rows="6" required />
            <x-admin.textarea name="catatan_pmb" label="Catatan PMB" :value="$program->catatan_pmb" rows="2" />
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Keunggulan, Kompetensi & Prospek</h2>

            <div class="flex flex-col gap-1.5">
                <label for="keunggulan" class="font-label text-label-md text-on-surface">Keunggulan</label>
                <textarea id="keunggulan" name="keunggulan" rows="5"
                          class="w-full rounded border {{ $errors->has('keunggulan') ? 'border-error' : 'border-outline' }} bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">{{ $keunggulanTeks }}</textarea>
                <p class="font-body text-label-sm text-on-surface-muted">Satu keunggulan per baris dengan format <code>ikon|judul|deskripsi</code>.</p>
                @error('keunggulan')
                    <p role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="kompetensi" class="font-label text-label-md text-on-surface">Kompetensi Lulusan</label>
                <textarea id="kompetensi" name="kompetensi" rows="6"
                          class="w-full rounded border {{ $errors->has('kompetensi') ? 'border-error' : 'border-outline' }} bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">{{ $kompetensiTeks }}</textarea>
                <p class="font-body text-label-sm text-on-surface-muted">Satu kompetensi per baris.</p>
                @error('kompetensi')
                    <p role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="prospek" class="font-label text-label-md text-on-surface">Prospek Karier</label>
                <textarea id="prospek" name="prospek" rows="5"
                          class="w-full rounded border {{ $errors->has('prospek') ? 'border-error' : 'border-outline' }} bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">{{ $prospekTeks }}</textarea>
                <p class="font-body text-label-sm text-on-surface-muted">Satu prospek per baris.</p>
                @error('prospek')
                    <p role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Gambar & Status</h2>
            <x-admin.image-input name="gambar" label="Gambar Program Studi" :current="$program->gambar" />
            <x-admin.select name="status" label="Status" :value="$program->status ?? 'published'"
                            :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Program Studi
            </button>
            <a href="{{ route('admin.program-studi.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection

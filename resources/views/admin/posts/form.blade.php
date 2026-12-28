@extends('layouts.admin')

@section('title', ($post->exists ? 'Sunting ' : 'Tambah ') . $label)
@section('page_title', ($post->exists ? 'Sunting ' : 'Tambah ') . $label)
@section('page_description', 'Lengkapi isian ' . strtolower($label) . ' di bawah ini')

@section('content')
    @php
        $rute = 'admin.' . $modul . '.';
    @endphp

    <form method="POST"
          action="{{ $post->exists ? route($rute . 'update', $post) : route($rute . 'store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi {{ $label }}</h2>

            <x-admin.input name="judul" label="Judul" :value="$post->judul" required />

            <x-admin.input name="slug" label="Slug (opsional)" :value="$post->slug"
                           placeholder="Kosongkan untuk dibuat otomatis dari judul" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="kategori" label="Kategori" :value="$post->kategori" placeholder="Contoh: Akademik" />
                <x-admin.select name="status" label="Status" :value="$post->status ?? 'draft'"
                                :options="['draft' => 'Draf', 'published' => 'Terbit']" required />
            </div>

            <x-admin.textarea name="ringkasan" label="Ringkasan" :value="$post->ringkasan" rows="3" required />

            <x-admin.textarea name="isi" label="Isi Konten" :value="$post->isi" rows="10" required
                              hint="Pisahkan antarparagraf dengan satu baris kosong." />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="published_at" label="Tanggal Terbit" type="datetime-local"
                               :value="$post->published_at?->format('Y-m-d\TH:i')" />
            </div>
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Gambar & Kutipan</h2>

            <x-admin.image-input name="gambar" label="Gambar Utama" :current="$post->gambar" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$post->gambar_alt" />
                <x-admin.input name="gambar_keterangan" label="Keterangan Gambar" :value="$post->gambar_keterangan" />
            </div>

            <x-admin.textarea name="kutipan_teks" label="Kutipan (opsional)" :value="$post->kutipan_teks" rows="2" />
            <x-admin.input name="kutipan_sumber" label="Sumber Kutipan (opsional)" :value="$post->kutipan_sumber" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                Simpan {{ $label }}
            </button>
            <a href="{{ route($rute . 'index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection

@extends('layouts.admin')

@section('title', 'Kelola Sambutan Pimpinan')
@section('page_title', 'Kelola Sambutan Pimpinan')
@section('page_description', 'Perbarui konten sambutan pimpinan yang tampil di beranda dan halaman profil')

@section('content')
    <form method="POST" action="{{ route('admin.sambutan.update') }}" enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Konten Sambutan</h2>

            <x-admin.input name="judul" label="Judul / Badge" :value="$halaman->judul" required />
            <x-admin.input name="subjudul" label="Subjudul" :value="$halaman->subjudul" />
            <x-admin.textarea name="isi" label="Isi Sambutan" :value="$halaman->isi" rows="8" required
                              hint="Pisahkan antarparagraf dengan satu baris kosong." />

            <x-admin.select name="status" label="Status" :value="$halaman->status ?? 'published'"
                            :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Foto Pimpinan</h2>
            <x-admin.image-input name="gambar" label="Foto Pimpinan" :current="$halaman->gambar" />
            <x-admin.input name="gambar_alt" label="Teks Alternatif Foto" :value="$halaman->gambar_alt" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Sambutan
            </button>
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Kembali
            </a>
        </div>
    </form>
@endsection

@extends('layouts.admin')

@section('title', ($kegiatan->exists ? 'Sunting' : 'Tambah') . ' Kegiatan Pengabdian')
@section('page_title', ($kegiatan->exists ? 'Sunting' : 'Tambah') . ' Kegiatan Pengabdian')
@section('page_description', 'Lengkapi informasi kegiatan pengabdian masyarakat')

@section('content')
    <form method="POST"
          action="{{ $kegiatan->exists ? route('admin.pengabdian.update', $kegiatan) : route('admin.pengabdian.store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($kegiatan->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi Kegiatan</h2>

            <x-admin.input name="judul" label="Judul Kegiatan" :value="$kegiatan->judul" required />
            <x-admin.input name="slug" label="Slug (opsional)" :value="$kegiatan->slug"
                           placeholder="Kosongkan untuk dibuat otomatis dari judul" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="kategori" label="Kategori" :value="$kegiatan->kategori" placeholder="Contoh: Kesehatan Ibu" />
                <x-admin.select name="status" label="Status" :value="$kegiatan->status ?? 'draft'"
                                :options="['draft' => 'Draf', 'published' => 'Terbit']" required />
            </div>

            <x-admin.textarea name="ringkasan" label="Ringkasan" :value="$kegiatan->ringkasan" rows="3" required />
            <x-admin.textarea name="deskripsi" label="Deskripsi Kegiatan" :value="$kegiatan->deskripsi" rows="9" required
                              hint="Pisahkan antarparagraf dengan satu baris kosong." />
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Jadwal, Lokasi & Peserta</h2>

            <x-admin.input name="lokasi" label="Lokasi Pelaksanaan" :value="$kegiatan->lokasi" required />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="tanggal_mulai" label="Tanggal Mulai" type="date"
                               :value="$kegiatan->tanggal_mulai?->format('Y-m-d')" required />
                <x-admin.input name="tanggal_selesai" label="Tanggal Selesai" type="date"
                               :value="$kegiatan->tanggal_selesai?->format('Y-m-d')" />
            </div>

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="penanggung_jawab" label="Penanggung Jawab" :value="$kegiatan->penanggung_jawab" required />
                <x-admin.input name="mitra" label="Mitra Lapangan" :value="$kegiatan->mitra" />
            </div>

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="jumlah_peserta" label="Jumlah Peserta" type="number" min="0"
                               :value="$kegiatan->jumlah_peserta ?? 0" />
                <x-admin.input name="peserta_rincian" label="Rincian Peserta" :value="$kegiatan->peserta_rincian"
                               placeholder="Contoh: 45 ibu hamil trimester II–III" />
            </div>
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Gambar Kegiatan</h2>

            <x-admin.image-input name="gambar" label="Gambar Utama" :current="$kegiatan->gambar" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$kegiatan->gambar_alt" />
                <x-admin.input name="gambar_keterangan" label="Keterangan Gambar" :value="$kegiatan->gambar_keterangan" />
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                Simpan Kegiatan
            </button>
            <a href="{{ route('admin.pengabdian.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection

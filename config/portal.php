<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Akun awal portal
    |--------------------------------------------------------------------------
    |
    | Kredensial akun awal dibaca dari berkas .env agar tidak ditulis di kode.
    |
    */
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'editor_email' => env('EDITOR_EMAIL'),
    'editor_password' => env('EDITOR_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan unggahan
    |--------------------------------------------------------------------------
    |
    | Disk unggahan mengikuti konfigurasi filesystems.default bila MEDIA_DISK
    | tidak diisi. Folder dasar unggahan juga dapat diatur melalui .env.
    |
    */
    'upload_disk' => env('MEDIA_DISK'),
    'upload_folder' => env('MEDIA_FOLDER', 'uploads'),
];

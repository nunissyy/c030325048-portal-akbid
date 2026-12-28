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
];

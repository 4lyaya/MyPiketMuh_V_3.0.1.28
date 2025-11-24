<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Session Driver
    |--------------------------------------------------------------------------
    | Pilih driver penyimpanan session. Default 'file' cocok buat lokal.
    | Production biasanya pakai 'database' atau 'redis' biar scalable.
    |--------------------------------------------------------------------------
    */
    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Session Lifetime (Auto Logout)
    |--------------------------------------------------------------------------
    | Durasi dalam menit sebelum session expired.
    | Kalau mau auto logout cepat, set 30 aja.
    | Kalau mau auto logout saat browser ditutup, aktifkan 'expire_on_close'.
    |--------------------------------------------------------------------------
    */
    'lifetime' => env('SESSION_LIFETIME', 120),
    'expire_on_close' => true, // logout otomatis saat tab/browser ditutup

    /*
    |--------------------------------------------------------------------------
    | Session Encryption
    |--------------------------------------------------------------------------
    | Kalau lo mau semua data session terenkripsi otomatis.
    | Aktifin kalau ada data sensitif di session.
    |--------------------------------------------------------------------------
    */
    'encrypt' => true,

    /*
    |--------------------------------------------------------------------------
    | Session File Location
    |--------------------------------------------------------------------------
    | Lokasi penyimpanan kalau pakai driver 'file'.
    |--------------------------------------------------------------------------
    */
    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Connection
    |--------------------------------------------------------------------------
    | Dipakai kalau driver = 'database' atau 'redis'.
    |--------------------------------------------------------------------------
    */
    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Table
    |--------------------------------------------------------------------------
    | Nama tabel kalau pakai driver 'database'.
    |--------------------------------------------------------------------------
    */
    'table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Session Cache Store
    |--------------------------------------------------------------------------
    | Kalau pakai cache-driven session seperti Redis.
    |--------------------------------------------------------------------------
    */
    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Session Sweeping Lottery
    |--------------------------------------------------------------------------
    | Persentase pembersihan session lama.
    | [2,100] artinya 2% request akan ngehapus session kadaluarsa.
    |--------------------------------------------------------------------------
    */
    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    | Nama cookie yang dipakai Laravel untuk session.
    |--------------------------------------------------------------------------
    */
    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_') . '_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path
    |--------------------------------------------------------------------------
    */
    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Domain
    |--------------------------------------------------------------------------
    | Kalau subdomain juga butuh session (misal admin.site.com),
    | set ini ke ".site.com"
    |--------------------------------------------------------------------------
    */
    'domain' => env('SESSION_DOMAIN', null),

    /*
    |--------------------------------------------------------------------------
    | HTTPS Only Cookies
    |--------------------------------------------------------------------------
    | Harus true di production dengan HTTPS. Lokal bisa false.
    |--------------------------------------------------------------------------
    */
    'secure' => env('SESSION_SECURE_COOKIE', false),

    /*
    |--------------------------------------------------------------------------
    | HTTP Access Only
    |--------------------------------------------------------------------------
    | Biarkan true biar JavaScript gak bisa baca cookie session.
    |--------------------------------------------------------------------------
    */
    'http_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    | 'lax' = aman + kompatibel
    | 'strict' = lebih aman tapi bisa ganggu request lintas situs
    | 'none' = wajib secure HTTPS
    |--------------------------------------------------------------------------
    */
    'same_site' => env('SESSION_SAME_SITE', 'lax'),
];

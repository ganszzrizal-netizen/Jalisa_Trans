<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi JALISA TRANS
|--------------------------------------------------------------------------
| Ubah nilai di bawah ini untuk menyesuaikan identitas perusahaan.
| Nilai bertanda DEMO adalah data contoh yang WAJIB diganti dengan data asli.
|
*/

return [

    'nama' => env('JALISA_NAMA', 'JALISA TRANS'),
    'tagline' => env('JALISA_TAGLINE', 'Travel Aman, Nyaman, dan Terpercaya'),
    'deskripsi' => 'JALISA TRANS adalah penyedia layanan transportasi dan travel antar kota, '
        . 'reguler travel, antar jemput bandara, paket wisata, carter mobil, serta pengiriman paket. '
        . 'Kami berkomitmen menghadirkan perjalanan yang aman, nyaman, tepat waktu, dan terjangkau '
        . 'didukung armada terawat serta driver profesional.',

    // DEMO: ganti dengan nomor WhatsApp asli (format internasional tanpa tanda + / spasi)
    'whatsapp' => env('JALISA_WHATSAPP', '6285846690411'),
    'telepon_display' => env('JALISA_TELEPON', '+62 858-4669-0411'),
    'email' => env('JALISA_EMAIL', 'info@jalisatrans.com'),

    // Alamat perusahaan
    'alamat' => env('JALISA_ALAMAT', 'Jl. Kampung Banjar No. 11, Kota Banjar, Jawa Barat 46311'),

    // DEMO: ganti dengan jam operasional asli
    'jam_operasional' => env('JALISA_JAM', 'Senin - Minggu, 06.00 - 22.00 WIB'),

    // Peta lokasi (koordinat: -7.370391, 108.534629)
    'maps_embed' => env('JALISA_MAPS_EMBED', 'https://www.google.com/maps?q=-7.370391,108.534629&z=17&output=embed'),
    'maps_link' => env('JALISA_MAPS_LINK', 'https://www.google.com/maps?q=-7.370391,108.534629'),

    // Peta sosial media. Kosongkan url untuk menyembunyikan ikon.
    'socials' => [
        'instagram' => ['url' => 'https://instagram.com/', 'icon' => 'fa-brands fa-instagram', 'label' => 'Instagram'],
        'facebook' => ['url' => 'https://facebook.com/', 'icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook'],
        'tiktok' => ['url' => 'https://tiktok.com/', 'icon' => 'fa-brands fa-tiktok', 'label' => 'TikTok'],
        'youtube' => ['url' => 'https://youtube.com/', 'icon' => 'fa-brands fa-youtube', 'label' => 'YouTube'],
    ],

    'whatsapp_default_text' => 'Halo Jalisa Trans, saya ingin bertanya mengenai layanan travel. Mohon informasi rute dan harga yang tersedia.',

];

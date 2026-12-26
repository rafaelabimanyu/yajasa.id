<?php

return [
    'brand' => [
        'name' => 'YaJasa',
        'domain' => 'yajasa.id',
        'address' => env('YAJASA_CONTACT_ADDRESS', 'Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur'),
        'phone_display' => env('YAJASA_CONTACT_PHONE', '0812-9205-9125'),
        'whatsapp_number' => env('YAJASA_WHATSAPP_NUMBER', '6281292059125'),
        // Placeholder konfigurasi — pastikan mailbox aktif sebelum rilis produksi.
        'email' => env('YAJASA_CONTACT_EMAIL', 'halo@yajasa.id'),
        'service_hours' => env('YAJASA_SERVICE_HOURS', 'Senin–Minggu, 08.00–20.00 WIB'),
    ],

    'routing' => [
        'offer_timeout_minutes' => (int) env('YAJASA_OFFER_TIMEOUT_MINUTES', 15),
        'auto_rotate_on_reject' => (bool) env('YAJASA_AUTO_ROTATE_ON_REJECT', true),
        'auto_rotate_on_timeout' => (bool) env('YAJASA_AUTO_ROTATE_ON_TIMEOUT', true),
        'max_attempts_per_round' => (int) env('YAJASA_MAX_ATTEMPTS_PER_ROUND', 5),
    ],

    'admin_seed' => [
        'name' => env('YAJASA_ADMIN_NAME', 'Administrator YaJasa'),
        'email' => env('YAJASA_ADMIN_EMAIL', 'admin@yajasa.id'),
        'phone' => env('YAJASA_ADMIN_PHONE'),
        'password' => env('YAJASA_ADMIN_PASSWORD'),
    ],
];

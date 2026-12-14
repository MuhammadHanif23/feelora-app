<?php

return [
    'name' => 'Feelora',

    // Tautan repository GitHub yang ditampilkan di bagian "Perjalanan" (opsional).
    'github_url' => env('FEELORA_GITHUB_URL'),

    // Email kontak untuk calon konselor (opsional). Jika kosong, tombol email tidak ditampilkan.
    'contact_email' => env('FEELORA_CONTACT_EMAIL'),

    // Teks yang ditambahkan ke balasan bot saat pesan mahasiswa terdeteksi berisiko.
    // Silakan verifikasi ulang nomor/layanan sebelum produksi dan sesuaikan dengan layanan kampus.
    'crisis_text' => env(
        'FEELORA_CRISIS_TEXT',
        "Aku khawatir sama kamu, dan kamu nggak harus menghadapi ini sendirian. Kalau kamu merasa tidak aman atau ingin menyakiti diri, tolong segera hubungi orang terdekat atau layanan darurat setempat. Di Indonesia kamu juga bisa menghubungi layanan kesehatan jiwa Kemenkes lewat 119 ext. 8. Kamu juga bisa langsung memilih Konselor Sebaya di Feelora untuk ngobrol dengan manusia."
    ),

    'crisis_keywords' => [
        'bunuh diri', 'ingin mati', 'pengen mati', 'pingin mati', 'mau mati', 'akhiri hidup', 'mengakhiri hidup',
        'menyakiti diri', 'melukai diri', 'self harm', 'self-harm', 'suicide', 'kill myself', 'end my life',
        'tidak ingin hidup', 'nggak mau hidup', 'gak mau hidup', 'ga mau hidup', 'lebih baik mati', 'overdosis',
    ],
];

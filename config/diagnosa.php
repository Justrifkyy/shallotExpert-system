<?php

return [

    /*
    | Minimal gejala yang harus dipilih (semua rule berisi 2 gejala).
    */
    'min_symptoms' => 2,

    /* Jumlah "penyakit lain yang mungkin" yang ditampilkan di halaman hasil. */
    'max_other_results' => 3,

    /* Desimal pada persentase yang ditampilkan. */
    'percent_decimals' => 1,

    /* CF minimum agar sebuah penyakit ditampilkan (0 = semua yang CF > 0). */
    'min_cf_display' => 0.0,

    /* Tampilkan isian "Nama Anda (opsional)" di form konsultasi. */
    'show_nama_petani' => false,

    /*
    | Skala tingkat keyakinan pengguna (Tabel 3 proposal).
    | Nilai 0,0 ("Tidak Yakin") sengaja tidak ditawarkan: kontribusinya nol.
    | Urutan sesuai tampilan wireframe Gambar 17.
    */
    'levels' => [
        ['label' => 'Sangat Yakin', 'value' => 1.0],
        ['label' => 'Yakin', 'value' => 0.8],
        ['label' => 'Cukup Yakin', 'value' => 0.6],
        ['label' => 'Sedikit Yakin', 'value' => 0.4],
        ['label' => 'Kurang Yakin', 'value' => 0.2],
    ],

    /* Akun admin awal untuk AdminSeeder (isi lewat .env). */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'username' => env('ADMIN_USERNAME', 'admin'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];

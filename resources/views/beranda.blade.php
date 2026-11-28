@extends('layouts.publik')

@section('title', 'Beranda | Sistem Pakar Penyakit Tanaman')

@section('content')
    <section class="hero">
        <div>
            <h1>Selamat Datang di<br>Sistem Pakar Penyakit Tanaman</h1>
            <p>Deteksi Penyakit Tanaman Bawang Merah dengan Metode Certainty Factor</p>
        </div>
        {{-- Ilustrasi garis bawang merah (ganti dengan aset gambar sendiri bila ada) --}}
        <svg class="hero-art" viewBox="0 0 120 120" fill="none" stroke="#000" stroke-width="2" aria-hidden="true">
            <path d="M60 14c-4 12-6 20-6 28M60 14c4 12 6 20 6 28"/>
            <path d="M60 36c-26 0-44 22-44 44 0 16 14 28 44 28s44-12 44-28c0-22-18-44-44-44z"/>
            <path d="M60 36c-12 14-16 40-12 72M60 36c12 14 16 40 12 72M60 36v72"/>
        </svg>
    </section>

    <section class="menu-grid">
        <a href="{{ route('info.penyakit') }}" class="card menu-card">
            <x-icon name="clipboard-list" :size="32" />
            <h2>Lihat Informasi Penyakit</h2>
            <p>Pelajari Informasi Mengenai Jenis-jenis Penyakit Tanaman Bawang Merah</p>
            <x-icon name="arrow-right" class="arrow" />
        </a>
        <a href="{{ route('konsultasi.create') }}" class="card menu-card">
            <x-icon name="stethoscope" :size="32" />
            <h2>Konsultasi</h2>
            <p>Lakukan Konsultasi Untuk Mengetahui Penyakit Berdasarkan Gejala Yang dialami</p>
            <x-icon name="arrow-right" class="arrow" />
        </a>
    </section>
@endsection

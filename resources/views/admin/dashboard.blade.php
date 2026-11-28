@extends('layouts.admin')

@section('title', 'Dashboard | Admin Sistem Pakar')
@section('judul', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="card stat-card">
            <div><div class="num">{{ $jumlahPenyakit }}</div><div class="lbl">Data<br>Penyakit</div></div>
            <x-icon name="book-open" />
        </div>
        <div class="card stat-card">
            <div><div class="num">{{ $jumlahGejala }}</div><div class="lbl">Data<br>Gejala</div></div>
            <x-icon name="file-text" />
        </div>
        <div class="card stat-card">
            <div><div class="num">{{ $jumlahAturan }}</div><div class="lbl">Aturan<br>(Rule)</div></div>
            <x-icon name="scale" />
        </div>
        <div class="card stat-card">
            <div><div class="num">{{ $jumlahNilaiCf }}</div><div class="lbl">Nilai CF</div></div>
            <x-icon name="chart" />
        </div>
    </div>

    <div class="card info-card">
        <h2>Informasi Sistem</h2>
        <p>sistem pakar ini digunakan untuk mendiagnosa penyakit tanaman bawang merah berdasarkan gejala yang dialami tanaman dengan metode Certainty Factor.</p>
    </div>
@endsection

@extends('layouts.publik')

@section('title', 'Hasil Diagnosa | Sistem Pakar Penyakit Tanaman')

@section('content')
    <div class="page-header-banner">
        <div>
            <div class="result-header">
                <x-icon name="clipboard-check" :size="28" />
                <h1>Hasil Diagnosa</h1>
            </div>
            <p>Berdasarkan gejala yang anda pilih, berikut adalah hasil diagnosa penyakit</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('konsultasi.create') }}" class="btn btn-brand">Konsultasi lagi</a>
            <a href="{{ route('beranda') }}" class="btn btn-outline">Kembali ke Beranda</a>
        </div>
    </div>

    @if ($terdiagnosis && $utama)
        @php
            $persenUtama = number_format((float) $utama->persentase, (int) config('diagnosa.percent_decimals', 1), ',', '.');
            $widthUtama = min(100, max(0, (float) $utama->persentase));
            $diseaseMainPhotos = [
                'P1' => 'images/G3.webp',
                'P2' => 'images/G2.webp',
                'P3' => 'images/G6.webp',
                'P4' => 'images/G13.webp',
                'P5' => 'images/G9.webp',
                'P6' => 'images/G8.webp',
            ];
            $fotoUtama = $diseaseMainPhotos[$utama->penyakit->kode] ?? 'images/G1.webp';
        @endphp

        {{-- Kartu Penyakit Utama (Wireframe Gambar 18 + Foto Gejala Khas) --}}
        <section class="card result-main" aria-label="Penyakit utama terindikasi">
            <div class="result-main-left">
                <img src="{{ asset($fotoUtama) }}" alt="{{ $utama->penyakit->nama }}" class="result-disease-thumb">
                <div>
                    <span class="pill-badge pill-brand" style="margin-bottom: 6px;">{{ $utama->penyakit->kode }}</span>
                    <div class="disease-name">{{ $utama->penyakit->nama }}</div>
                    @if ($utama->penyakit->nama_ilmiah)
                        <div class="disease-latin">{{ $utama->penyakit->nama_ilmiah }}</div>
                    @endif
                    @if (!empty($utama->rule_terpenuhi))
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 6px; font-weight: 700;">
                            Rule terpenuhi ({{ count($utama->rule_terpenuhi) }}): {{ implode(', ', $utama->rule_terpenuhi) }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="confidence-box">
                <div class="confidence-label">Tingkat Keyakinan</div>
                <div class="confidence-val">{{ $persenUtama }} %</div>
                <div class="progress-row">
                    <div class="progress-track" role="progressbar"
                         aria-valuenow="{{ (float) $utama->persentase }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-fill" style="width: {{ $widthUtama }}%;"></div>
                    </div>
                </div>
            </div>
        </section>

        @if ($seri)
            <div class="card result-section" style="border-style: dashed;">
                <p style="font-size: 12px; font-weight: 700;">
                    Beberapa penyakit memiliki tingkat keyakinan yang sama. Konsultasikan dengan penyuluh pertanian untuk memastikan.
                </p>
            </div>
        @endif

        {{-- Daftar Penyakit Lain yang Kemungkinan Dialami --}}
        <section class="card result-section">
            <h2>Penyakit Lain yang Kemungkinan dialami</h2>
            @if ($lainnya->isNotEmpty())
                <div class="other-list">
                    @foreach ($lainnya as $item)
                        @php
                            $persenLain = number_format((float) $item->persentase, (int) config('diagnosa.percent_decimals', 1), ',', '.');
                            $widthLain = min(100, max(0, (float) $item->persentase));
                        @endphp
                        <div class="other-item">
                            <div>
                                {{ $loop->iteration }}. {{ strtoupper($item->penyakit->nama) }}
                                @if ($item->penyakit->nama_ilmiah)
                                    <span class="latin">({{ $item->penyakit->nama_ilmiah }})</span>
                                @endif
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $widthLain }}%;"></div>
                            </div>
                            <div>{{ $persenLain }}%</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="muted" style="font-size: 12px;">Tidak ada penyakit lain yang terindikasi.</p>
            @endif
        </section>

        {{-- Rekomendasi / Solusi Penanganan --}}
        <section class="card result-section">
            <h2>Rekomendasi Penanganan</h2>
            <p class="solusi-text">{{ $utama->penyakit->solusi ?: 'Konsultasikan penanganan lebih lanjut dengan penyuluh pertanian setempat.' }}</p>
        </section>
    @else
        {{-- State Tidak Terdiagnosis (Flowchart Gambar 7) --}}
        <section class="card result-section">
            <h2 style="font-size: 18px; margin-bottom: 8px;">Hasil Tidak Terdiagnosis</h2>
            <p style="font-size: 13px;">
                Gejala yang Anda pilih belum cocok dengan aturan penyakit mana pun. Coba periksa kembali tanaman dan tambahkan gejala lain yang terlihat.
            </p>
        </section>
    @endif

    {{-- Ringkasan Gejala yang Dipilih --}}
    @if ($gejalaDipilih->isNotEmpty())
        <section class="card result-section">
            <h2>Gejala yang Dipilih</h2>
            <div class="gejala-chips">
                @foreach ($gejalaDipilih as $g)
                    @php
                        $gFoto = $g['foto'] ?? (file_exists(public_path("images/{$g['kode']}.webp")) ? "images/{$g['kode']}.webp" : null);
                    @endphp
                    <span class="gejala-chip">
                        @if ($gFoto)
                            <img src="{{ asset($gFoto) }}" alt="{{ $g['kode'] }}" class="chip-thumb" loading="lazy">
                        @endif
                        {{ $g['kode'] }} - {{ $g['nama'] }} ({{ $g['label'] }})
                    </span>
                @endforeach
            </div>
        </section>
    @endif

    <p class="disclaimer-box">
        Hasil ini adalah identifikasi awal dan tidak menggantikan keputusan pakar atau penyuluh pertanian.
    </p>

    <div class="btn-group">
        <a href="{{ route('konsultasi.create') }}" class="btn">Konsultasi lagi</a>
        <a href="{{ route('beranda') }}" class="btn btn-outline">Kembali ke Beranda</a>
    </div>
@endsection

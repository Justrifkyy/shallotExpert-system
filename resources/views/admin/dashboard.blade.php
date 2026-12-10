@extends('layouts.admin')

@section('title', 'Dashboard | Admin Sistem Pakar')
@section('judul', 'Dashboard')

@section('content')
    {{-- Banner Selamat Datang Admin --}}
    <section class="admin-hero-banner">
        <div class="admin-hero-text">
            <div class="hero-badges">
                <span class="pill-badge pill-brand">Panel Pakar &amp; Penyuluh Pertanian</span>
                <span class="pill-badge pill-leaf">Desa Siambo, Kab. Enrekang</span>
            </div>
            <h2>Sistem Pakar Diagnosis Penyakit Tanaman Bawang Merah</h2>
            <p>
                Kelola basis pengetahuan ({{ $jumlahPenyakit }} Penyakit, {{ $jumlahGejala }} Gejala, {{ $jumlahAturan }} Aturan Forward Chaining, dan {{ $jumlahNilaiCf }} Bobot Certainty Factor) untuk membantu petani mendeteksi penyakit daun bawang merah secara akurat.
            </p>
            <div class="admin-hero-actions">
                <a href="{{ route('admin.penyakit.index') }}" class="btn btn-brand">Kelola Penyakit</a>
                <a href="{{ route('admin.aturan.index') }}" class="btn btn-outline" style="background:#fff;">Kelola Rule</a>
                <a href="{{ route('konsultasi.create') }}" target="_blank" class="btn btn-outline" style="background:#fff;">Uji Konsultasi &nearr;</a>
            </div>
        </div>
        <div class="admin-hero-thumbs">
            <img src="{{ asset('images/bawang-umbi.webp') }}" alt="Bawang Merah Enrekang">
            <img src="{{ asset('images/lahan-bawang-1.webp') }}" alt="Lahan Bawang Merah">
            <img src="{{ asset('images/panen-bawang.webp') }}" alt="Panen Bawang Merah">
        </div>
    </section>

    {{-- 4 Kartu Statistik Utama (Wireframe Gambar 10, Diperkaya Warna) --}}
    <div class="stat-grid">
        <a href="{{ route('admin.penyakit.index') }}" class="card stat-card stat-crimson">
            <div>
                <div class="num">{{ $jumlahPenyakit }}</div>
                <div class="lbl">Data<br>Penyakit</div>
                <span class="stat-meta">Target P1 – P6</span>
            </div>
            <div class="stat-icon-box">
                <x-icon name="book-open" :size="24" />
            </div>
        </a>
        <a href="{{ route('admin.gejala.index') }}" class="card stat-card stat-emerald">
            <div>
                <div class="num">{{ $jumlahGejala }}</div>
                <div class="lbl">Data<br>Gejala</div>
                <span class="stat-meta">Gejala Daun G1 – G13</span>
            </div>
            <div class="stat-icon-box">
                <x-icon name="file-text" :size="24" />
            </div>
        </a>
        <a href="{{ route('admin.aturan.index') }}" class="card stat-card stat-amber">
            <div>
                <div class="num">{{ $jumlahAturan }}</div>
                <div class="lbl">Aturan<br>(Rule)</div>
                <span class="stat-meta">Forward Chaining</span>
            </div>
            <div class="stat-icon-box">
                <x-icon name="scale" :size="24" />
            </div>
        </a>
        <a href="{{ route('admin.nilai-cf.index') }}" class="card stat-card stat-indigo">
            <div>
                <div class="num">{{ $jumlahNilaiCf }}</div>
                <div class="lbl">Nilai CF</div>
                <span class="stat-meta">Relasi MB &amp; MD Pakar</span>
            </div>
            <div class="stat-icon-box">
                <x-icon name="chart" :size="24" />
            </div>
        </a>
    </div>

    {{-- Grid Informasi Sistem, Peta Enrekang & Riwayat Konsultasi --}}
    <div class="dashboard-bento">
        <div class="bento-left">
            {{-- Kartu Informasi Sistem (Wajib ada untuk InisiasiTest) --}}
            <div class="card info-card-rich">
                <div class="info-card-header">
                    <span class="pill-badge pill-brand">Tentang Metode</span>
                    <h2>Informasi Sistem</h2>
                </div>
                <p>
                    sistem pakar ini digunakan untuk mendiagnosa penyakit tanaman bawang merah berdasarkan gejala yang dialami tanaman dengan metode Certainty Factor.
                </p>
                <div class="formula-chips">
                    <div class="formula-box">
                        <span class="f-title">1. Forward Chaining</span>
                        <code>IF G_a AND ... THEN P_k</code>
                    </div>
                    <div class="formula-box">
                        <span class="f-title">2. CF Rule</span>
                        <code>CF_rule = min(CF_user) &times; Bobot Rule</code>
                    </div>
                    <div class="formula-box">
                        <span class="f-title">3. CF Combine</span>
                        <code>CF1 + CF2 &times; (1 - CF1)</code>
                    </div>
                </div>
            </div>

            {{-- Ringkasan 6 Penyakit & Sebaran Rule --}}
            <div class="card" style="margin-top: 20px;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                    <h3 style="font-size:15px;">Ringkasan Basis Pengetahuan Penyakit</h3>
                    <a href="{{ route('admin.penyakit.index') }}" class="pill-badge pill-leaf">Lihat Semua &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Penyakit</th>
                                <th>Nama Ilmiah</th>
                                <th style="text-align:center;">Jml Rule</th>
                                <th style="text-align:center;">Relasi CF</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarPenyakit ?? [] as $p)
                                <tr>
                                    <td><span class="rule-badge">{{ $p->kode }}</span></td>
                                    <td><strong>{{ $p->nama }}</strong></td>
                                    <td><em class="muted">{{ $p->nama_ilmiah ?: '—' }}</em></td>
                                    <td style="text-align:center;"><strong>{{ $p->aturan_count }}</strong> rule</td>
                                    <td style="text-align:center;"><strong>{{ $p->nilai_cf_count }}</strong> gejala</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Riwayat 5 Konsultasi Terbaru --}}
            <div class="card" style="margin-top: 20px;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                    <h3 style="font-size:15px;">Riwayat Konsultasi Petani Terbaru ({{ $jumlahKonsultasi ?? 0 }} Total)</h3>
                    <a href="{{ route('konsultasi.create') }}" class="pill-badge pill-brand">+ Konsultasi Baru</a>
                </div>
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Jml Gejala</th>
                                <th>Hasil Diagnosis Utama</th>
                                <th>Keyakinan</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($konsultasiTerbaru ?? [] as $k)
                                <tr>
                                    <td>{{ $k->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $k->detail->count() }} gejala</td>
                                    <td>
                                        @if ($k->hasilUtama && $k->hasilUtama->penyakit)
                                            <strong>{{ $k->hasilUtama->penyakit->kode }} — {{ $k->hasilUtama->penyakit->nama }}</strong>
                                        @else
                                            <span class="muted">Tidak Terdiagnosis</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($k->hasilUtama)
                                            <span class="pill-badge pill-leaf">{{ number_format((float) $k->hasilUtama->persentase, 1, ',', '.') }}%</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('konsultasi.show', $k->token) }}" target="_blank" style="text-decoration:underline; font-weight:700;">
                                            Lihat Hasil &nearr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="muted">Belum ada riwayat konsultasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Peta Wilayah Enrekang & Galeri Komoditas Bawang --}}
        <div class="bento-right">
            <div class="card map-widget-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <div>
                        <span class="section-tag">WILAYAH STUDI</span>
                        <h3 style="font-size:15px;">Peta Desa Siambo, Kab. Enrekang</h3>
                    </div>
                </div>
                <div class="admin-map-preview">
                    <img src="{{ asset('images/peta-enrekang.webp') }}" alt="Peta Kabupaten Enrekang">
                </div>
                <div class="admin-osm-mini">
                    <iframe
                        title="Peta Lokasi Desa Siambo Enrekang"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=119.7100%2C-3.4900%2C119.8350%2C-3.3850&amp;layer=mapnik&amp;marker=-3.43797%2C119.77250"
                        loading="lazy">
                    </iframe>
                </div>
                <ul class="location-meta-list">
                    <li><span>Desa / Kecamatan:</span> <strong>Siambo / Anggeraja</strong></li>
                    <li><span>Kabupaten / Provinsi:</span> <strong>Enrekang / Sulawesi Selatan</strong></li>
                    <li><span>Koordinat GPS:</span> <strong>-3.43797°, 119.77250°</strong></li>
                    <li><span>Komoditas Utama:</span> <strong>Bawang Merah (<em>Allium ascalonicum</em>)</strong></li>
                </ul>
            </div>

            <div class="card" style="margin-top: 20px;">
                <span class="section-tag">VISUAL KOMODITAS</span>
                <h3 style="font-size:15px; margin-bottom:10px;">Referensi Tanaman Bawang Merah</h3>
                <div class="admin-photo-grid">
                    <figure>
                        <img src="{{ asset('images/bawang-umbi.webp') }}" alt="Umbi Bawang Merah">
                        <figcaption>Umbi Bawang Merah</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('images/daun-bawang.webp') }}" alt="Helai Daun Bawang">
                        <figcaption>Tajuk &amp; Helai Daun</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('images/lahan-bawang-2.webp') }}" alt="Bedengan Lahan Bawang">
                        <figcaption>Bedengan Sawah</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('images/pegunungan-enrekang.webp') }}" alt="Agroekologi Enrekang">
                        <figcaption>Lanskap Enrekang</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>
@endsection


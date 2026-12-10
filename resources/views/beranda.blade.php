@extends('layouts.publik')

@section('title', 'Beranda | Sistem Pakar Penyakit Tanaman')

@section('content')
    {{-- Hero Banner Berwarna dengan Visual Bawang Merah & Badge Desa Siambo --}}
    <section class="hero-banner">
        <div class="hero-content">
            <div class="hero-badges">
                <span class="pill-badge pill-brand">Desa Siambo, Kec. Anggeraja, Kab. Enrekang</span>
                <span class="pill-badge pill-leaf">Forward Chaining &amp; Certainty Factor</span>
            </div>
            <h1>Selamat Datang di<br>Sistem Pakar Penyakit Tanaman</h1>
            <p class="hero-subtitle">
                Deteksi Penyakit Tanaman Bawang Merah (<em>Allium ascalonicum</em> L.) Berdasarkan Gejala pada Daun dengan Metode Certainty Factor
            </p>
            <div class="hero-actions">
                <a href="{{ route('konsultasi.create') }}" class="btn btn-brand">
                    <x-icon name="stethoscope" :size="18" /> Mulai Konsultasi Sekarang
                </a>
                <a href="{{ route('info.penyakit') }}" class="btn btn-outline">
                    <x-icon name="clipboard-list" :size="18" /> Katalog Penyakit
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-photo-main">
                <img src="{{ asset('images/bawang-umbi.webp') }}" alt="Komoditas Bawang Merah Segar">
                <span class="photo-caption">Komoditas Unggulan Bawang Merah Enrekang</span>
            </div>
            <div class="hero-photo-sub">
                <img src="{{ asset('images/lahan-bawang-1.webp') }}" alt="Lahan Pertanian Bawang Merah">
                <span class="photo-caption">Budidaya Daun &amp; Lahan</span>
            </div>
        </div>
    </section>

    {{-- Statistik Singkat Basis Pengetahuan --}}
    <section class="quick-stats">
        <div class="qstat-item qstat-crimson">
            <span class="qstat-num">{{ $jumlahPenyakit ?? 6 }}</span>
            <span class="qstat-label">Jenis Penyakit Daun</span>
        </div>
        <div class="qstat-item qstat-emerald">
            <span class="qstat-num">{{ $jumlahGejala ?? 13 }}</span>
            <span class="qstat-label">Indikator Gejala (G1–G13)</span>
        </div>
        <div class="qstat-item qstat-amber">
            <span class="qstat-num">{{ $jumlahAturan ?? 25 }}</span>
            <span class="qstat-label">Aturan Pakar (IF-THEN)</span>
        </div>
        <div class="qstat-item qstat-indigo">
            <span class="qstat-num">32</span>
            <span class="qstat-label">Bobot CF Pakar (MB &amp; MD)</span>
        </div>
    </section>

    {{-- Dua Menu Utama (Sesuai Wireframe Gambar 15, Diperkaya Warna & Aksen) --}}
    <section class="menu-grid">
        <a href="{{ route('info.penyakit') }}" class="card menu-card menu-card-emerald">
            <div class="menu-icon-wrap icon-emerald">
                <x-icon name="clipboard-list" :size="30" />
            </div>
            <h2>Lihat Informasi Penyakit</h2>
            <p>Pelajari Informasi Mengenai Jenis-jenis Penyakit Tanaman Bawang Merah, Nama Ilmiah, Penyebab, dan Solusi Penanganannya</p>
            <div class="menu-card-footer">
                <span>Buka Katalog Penyakit</span>
                <x-icon name="arrow-right" class="arrow" />
            </div>
        </a>
        <a href="{{ route('konsultasi.create') }}" class="card menu-card menu-card-crimson">
            <div class="menu-icon-wrap icon-crimson">
                <x-icon name="stethoscope" :size="30" />
            </div>
            <h2>Konsultasi</h2>
            <p>Lakukan Konsultasi Untuk Mengetahui Penyakit Berdasarkan Gejala Yang dialami Lengkap dengan Persentase Tingkat Keyakinan</p>
            <div class="menu-card-footer">
                <span>Mulai Diagnosa Gejala</span>
                <x-icon name="arrow-right" class="arrow" />
            </div>
        </a>
    </section>

    {{-- Galeri Foto Perbawang-bawangan & Budidaya Hortikultura --}}
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="section-tag">GALERI KOMODITAS &amp; GEJALA DAUN</span>
                <h2>Sentra Bawang Merah &amp; Pengamatan Lapangan</h2>
                <p>Visualisasi tanaman bawang merah mulai dari fase vegetatif daun di lahan hingga panen umbi.</p>
            </div>
        </div>

        <div class="bawang-gallery">
            <figure class="gallery-card">
                <img src="{{ asset('images/lahan-bawang-1.webp') }}" alt="Hamparan Lahan Bawang Merah" loading="lazy">
                <figcaption>
                    <strong>Fase Vegetatif Daun</strong>
                    <span>Pengamatan gejala bercak, layu, dan perubahan warna dilakukan pada helai daun bawang merah.</span>
                </figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="{{ asset('images/daun-bawang.webp') }}" alt="Tunas dan Daun Bawang Merah" loading="lazy">
                <figcaption>
                    <strong>Tajuk &amp; Helai Daun (<em>Allium ascalonicum</em>)</strong>
                    <span>Bagian tanaman yang rentan terserang jamur <em>Alternaria porri</em>, <em>Peronospora</em>, dan <em>Fusarium</em>.</span>
                </figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="{{ asset('images/lahan-bawang-2.webp') }}" alt="Bedengan Sawah Bawang Merah" loading="lazy">
                <figcaption>
                    <strong>Bedengan &amp; Drainase Lahan</strong>
                    <span>Pengaturan kelembaban lahan sangat menentukan pencegahan penyakit embun buluk dan antraknosa.</span>
                </figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="{{ asset('images/panen-bawang.webp') }}" alt="Hasil Panen Umbi Bawang Merah" loading="lazy">
                <figcaption>
                    <strong>Hasil Panen Umbi Bawang Merah</strong>
                    <span>Deteksi dini penyakit daun menjaga kualitas dan bobot umbi saat panen raya di Enrekang.</span>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- Peta Wilayah Penelitian: Desa Siambo, Kec. Anggeraja, Kab. Enrekang --}}
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="section-tag">LOKASI PENELITIAN</span>
                <h2>Peta Wilayah Desa Siambo, Kabupaten Enrekang</h2>
                <p>Sentra produksi hortikultura bawang merah di Kecamatan Anggeraja, Kabupaten Enrekang, Sulawesi Selatan.</p>
            </div>
        </div>

        <div class="enrekang-showcase">
            <div class="card map-card-interactive">
                <div class="map-card-head">
                    <div>
                        <h3>Peta Interaktif Desa Siambo, Kec. Anggeraja</h3>
                        <span>Koordinat: 3°26'16.7"S 119°46'21.0"E (-3.43797, 119.77250)</span>
                    </div>
                    <a href="https://www.openstreetmap.org/?mlat=-3.43797&amp;mlon=119.77250#map=13/-3.43797/119.77250"
                       target="_blank" rel="noopener" class="pill-badge pill-brand">
                        Buka Peta Penuh &nearr;
                    </a>
                </div>
                <div class="map-frame-wrap">
                    <iframe
                        title="Peta Lokasi Desa Siambo Kabupaten Enrekang"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=119.7000%2C-3.5000%2C119.8500%2C-3.3800&amp;layer=mapnik&amp;marker=-3.43797%2C119.77250"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <div class="enrekang-side-cards">
                <div class="card admin-map-card">
                    <img src="{{ asset('images/peta-enrekang.webp') }}" alt="Peta Administrasi Kabupaten Enrekang Sulawesi Selatan" loading="lazy">
                    <div>
                        <h4>Peta Administrasi Kab. Enrekang</h4>
                        <p>Kode Wilayah Kemendagri: <strong>73.16.04.2005</strong> (Desa Siambo, Kec. Anggeraja, Kode Pos 91752).</p>
                    </div>
                </div>

                <div class="card landscape-card">
                    <img src="{{ asset('images/pegunungan-enrekang.webp') }}" alt="Bentang Alam Pegunungan Enrekang" loading="lazy">
                    <div class="landscape-overlay">
                        <span class="pill-badge pill-leaf">Agroekologi Dataran Tinggi</span>
                        <h4>Topografi Bumi Massenrempulu (500–1.000+ mdpl)</h4>
                        <p>Suhu sejuk dan kelembaban tinggi di perbukitan Enrekang sangat ideal untuk bawang merah, namun juga memicu pertumbuhan spora jamur daun sehingga memerlukan sistem pakar deteksi dini.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


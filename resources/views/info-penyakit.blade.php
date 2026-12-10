@extends('layouts.publik')

@section('title', 'Informasi Penyakit | Sistem Pakar Penyakit Tanaman')

@section('content')
    <div class="page-header-banner">
        <div>
            <a href="{{ route('beranda') }}" class="back-pill" aria-label="Kembali ke beranda">
                <x-icon name="arrow-left" :size="16" /> Kembali ke Beranda
            </a>
            <h1>Informasi Penyakit</h1>
            <p>Berikut adalah daftar penyakit tanaman bawang merah beserta penyebabnya</p>
        </div>
        <a href="{{ route('konsultasi.create') }}" class="btn btn-brand">
            <x-icon name="stethoscope" :size="18" /> Konsultasi Gejala
        </a>
    </div>

    {{-- Kartu Visual 6 Penyakit Daun Bawang Merah (Memakai Foto Gejala Khas G1.png - G13.png) --}}
    @php
        $diseasePhotos = [
            'P1' => 'images/G3.webp',
            'P2' => 'images/G2.webp',
            'P3' => 'images/G6.webp',
            'P4' => 'images/G13.webp',
            'P5' => 'images/G9.webp',
            'P6' => 'images/G8.webp',
        ];
    @endphp

    @if ($penyakit->isNotEmpty())
        <section class="disease-catalog-grid">
            @foreach ($penyakit as $p)
                @php
                    $gejalaTerkait = $p->nilaiCf
                        ->sortByDesc('cf_pakar')
                        ->map(fn ($nc) => $nc->gejala)
                        ->filter()
                        ->unique('id')
                        ->values();
                    $mainFoto = $diseasePhotos[$p->kode]
                        ?? ($gejalaTerkait->first()?->foto ?: 'images/G1.webp');
                @endphp
                <article class="card disease-card">
                    <div class="disease-card-thumb">
                        <img src="{{ asset($mainFoto) }}" alt="{{ $p->nama }}" loading="lazy"
                             class="zoomable-img"
                             data-preview-src="{{ asset($mainFoto) }}"
                             data-preview-title="{{ $p->kode }} — {{ $p->nama }}"
                             data-preview-desc="{{ $p->nama_ilmiah ? $p->nama_ilmiah : '' }}">
                        <span class="disease-code-badge">{{ $p->kode }}</span>
                    </div>
                    <div class="disease-card-body">
                        <h2>{{ $p->nama }}</h2>
                        @if ($p->nama_ilmiah)
                            <div class="disease-scientific">{{ $p->nama_ilmiah }}</div>
                        @endif
                        <div class="disease-meta-block">
                            <strong>Penyebab:</strong>
                            <span>{{ $p->penyebab ?: 'Jamur / patogen daun bawang merah (dikonfirmasi pakar).' }}</span>
                        </div>
                        @if ($p->deskripsi)
                            <div class="disease-meta-block">
                                <strong>Deskripsi:</strong>
                                <span>{{ $p->deskripsi }}</span>
                            </div>
                        @endif
                        @if ($gejalaTerkait->isNotEmpty())
                            <div class="disease-symptoms-strip">
                                <strong>Gejala Khas Daun:</strong>
                                <div class="symptom-mini-grid">
                                    @foreach ($gejalaTerkait->take(5) as $gt)
                                        @php
                                            $gFoto = $gt->foto ?: (file_exists(public_path("images/{$gt->kode}.webp")) ? "images/{$gt->kode}.webp" : null);
                                        @endphp
                                        @if ($gFoto)
                                            <button type="button"
                                                    class="symptom-mini-pill zoomable-img"
                                                    title="{{ $gt->kode }}: {{ $gt->nama }}"
                                                    data-preview-src="{{ asset($gFoto) }}"
                                                    data-preview-title="{{ $gt->kode }} — {{ $gt->nama }}"
                                                    data-preview-desc="Terkait penyakit {{ $p->nama }}">
                                                <img src="{{ asset($gFoto) }}" alt="{{ $gt->kode }}" loading="lazy">
                                                <span>{{ $gt->kode }}</span>
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    {{-- Panduan Visual 13 Gejala Daun (G1 - G13) --}}
    @if (isset($gejala) && $gejala->isNotEmpty())
        <section class="section-block">
            <div class="section-head">
                <div>
                    <span class="section-tag">PANDUAN VISUAL GEJALA DAUN</span>
                    <h2>Referensi Foto 13 Gejala Bawang Merah (G1 – G13)</h2>
                    <p>Klik foto gejala untuk memperbesar dan mencocokkan dengan kondisi daun tanaman di lahan Anda.</p>
                </div>
            </div>
            <div class="symptom-photo-gallery">
                @foreach ($gejala as $g)
                    @php
                        $gFoto = $g->foto ?: (file_exists(public_path("images/{$g->kode}.webp")) ? "images/{$g->kode}.webp" : null);
                    @endphp
                    <figure class="symptom-photo-card">
                        @if ($gFoto)
                            <img src="{{ asset($gFoto) }}" alt="{{ $g->kode }} - {{ $g->nama }}" loading="lazy"
                                 class="zoomable-img"
                                 data-preview-src="{{ asset($gFoto) }}"
                                 data-preview-title="{{ $g->kode }} — {{ $g->nama }}"
                                 data-preview-desc="{{ $g->pertanyaan ?? '' }}">
                        @endif
                        <figcaption>
                            <span class="rule-badge">{{ $g->kode }}</span>
                            <strong>{{ $g->nama }}</strong>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Modal Lightbox Perbesar Foto --}}
    <div class="lightbox-overlay" id="foto-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
        <div class="lightbox-card">
            <div class="lightbox-head">
                <strong id="lightbox-title">Pratinjau Foto</strong>
                <button type="button" class="drawer-close-btn" id="lightbox-close" aria-label="Tutup">&times;</button>
            </div>
            <img id="lightbox-img" src="" alt="">
            <p id="lightbox-desc" class="lightbox-desc"></p>
        </div>
    </div>

    <script>
        (function () {
            const lightbox = document.getElementById('foto-lightbox');
            const img = document.getElementById('lightbox-img');
            const title = document.getElementById('lightbox-title');
            const desc = document.getElementById('lightbox-desc');
            const closeBtn = document.getElementById('lightbox-close');

            document.querySelectorAll('.zoomable-img').forEach(el => {
                el.addEventListener('click', function () {
                    img.src = el.dataset.previewSrc;
                    img.alt = el.dataset.previewTitle || '';
                    title.textContent = el.dataset.previewTitle || 'Pratinjau Foto';
                    desc.textContent = el.dataset.previewDesc || '';
                    lightbox.classList.add('open');
                });
            });

            function close() { lightbox.classList.remove('open'); }
            if (closeBtn) closeBtn.addEventListener('click', close);
            if (lightbox) lightbox.addEventListener('click', e => { if (e.target === lightbox) close(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && lightbox.classList.contains('open')) close(); });
        })();
    </script>

    {{-- Tabel Katalog Resmi (Sesuai Wireframe Gambar 16) --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 14px 18px; border-bottom: 2px solid var(--border); background: var(--surface-muted); display:flex; align-items:center; justify-content:space-between;">
            <strong style="font-size: 14px;">Tabel Ringkasan Katalog Penyakit (P1 – P6)</strong>
            <span class="pill-badge pill-brand">{{ $penyakit->count() }} Penyakit Terdaftar</span>
        </div>
        <div class="table-wrap">
            <table class="data" style="border: 0;">
                <thead>
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th style="width: 90px;">Kode</th>
                        <th style="width: 260px;">Penyakit</th>
                        <th>Penyebab</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penyakit as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="rule-badge">{{ $p->kode }}</span></td>
                            <td>
                                <strong>{{ $p->nama }}</strong>
                                @if ($p->nama_ilmiah)
                                    <br><em class="muted">{{ $p->nama_ilmiah }}</em>
                                @endif
                            </td>
                            <td>{{ $p->penyebab ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

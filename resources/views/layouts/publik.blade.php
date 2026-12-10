@extends('layouts.base')

@section('body-class', 'public')

@section('body')
    {{-- Single Full-Width Sticky Header (dengan tombol Login di dalamnya) --}}
    <header class="navbar">
        <div class="navbar-left">
            <button type="button" class="nav-mobile-toggle" aria-label="Buka menu navigasi"
                    onclick="togglePublicDrawer(true)">
                <x-icon name="menu" :size="22" />
            </button>

            <a href="{{ route('beranda') }}" class="navbar-brand" aria-label="Beranda Sistem Pakar Penyakit Tanaman">
                <span class="brand-emblem" aria-hidden="true">
                    <svg viewBox="0 0 32 32" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M16 4c-2 5-3 8-3 11m3-11c2 5 3 8 3 11"/>
                        <path d="M16 12c-7 0-11 5.5-11 11 0 4 3.5 6.5 11 6.5s11-2.5 11-6.5c0-5.5-4-11-11-11z"/>
                        <path d="M16 12v17.5"/>
                    </svg>
                </span>
            </a>
        </div>

        {{-- Navigasi Desktop --}}
        <nav class="navbar-links" aria-label="Navigasi Utama">
            <a href="{{ route('beranda') }}" @class(['active' => request()->routeIs('beranda')])>
                <x-icon name="home" :size="16" /> Beranda
            </a>
            <a href="{{ route('info.penyakit') }}" @class(['active' => request()->routeIs('info.penyakit')])>
                <x-icon name="clipboard-list" :size="16" /> Info Penyakit
            </a>
            <a href="{{ route('konsultasi.create') }}" @class(['active' => request()->routeIs('konsultasi.*')])>
                <x-icon name="stethoscope" :size="16" /> Konsultasi
            </a>
            <a href="{{ route('login') }}" class="nav-login-btn">
                <x-icon name="lock" :size="15" /> Login Admin
            </a>
        </nav>
    </header>

    {{-- Mobile Left Sidebar Drawer (1/3 Layar dari Kiri saat Burger Diklik) --}}
    <div class="mobile-drawer-backdrop" id="public-drawer-backdrop" onclick="togglePublicDrawer(false)"></div>
    <aside class="mobile-drawer" id="public-drawer" aria-label="Menu Samping Mobile">
        <div class="mobile-drawer-head">
            <span class="badge-role"><x-icon name="circle-user" :size="13" /> MENU</span>
            <button type="button" class="drawer-close-btn" aria-label="Tutup menu" onclick="togglePublicDrawer(false)">
                &times;
            </button>
        </div>
        <nav class="mobile-drawer-nav">
            <a href="{{ route('beranda') }}" @class(['active' => request()->routeIs('beranda')])>
                <x-icon name="home" :size="16" /> <span>Beranda</span>
            </a>
            <a href="{{ route('info.penyakit') }}" @class(['active' => request()->routeIs('info.penyakit')])>
                <x-icon name="clipboard-list" :size="16" /> <span>Info Penyakit</span>
            </a>
            <a href="{{ route('konsultasi.create') }}" @class(['active' => request()->routeIs('konsultasi.*')])>
                <x-icon name="stethoscope" :size="16" /> <span>Konsultasi</span>
            </a>
            <div class="drawer-divider"></div>
            <a href="{{ route('login') }}" class="drawer-login-link">
                <x-icon name="lock" :size="16" /> <span>Login Admin</span>
            </a>
        </nav>
    </aside>

    <main class="container">
        @yield('content')
    </main>

    {{-- Creative Agro-Footer Full Width --}}
    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-brand-col">
                <div class="footer-logo-row">
                    <span class="brand-emblem">
                        <svg viewBox="0 0 32 32" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M16 4c-2 5-3 8-3 11m3-11c2 5 3 8 3 11"/>
                            <path d="M16 12c-7 0-11 5.5-11 11 0 4 3.5 6.5 11 6.5s11-2.5 11-6.5c0-5.5-4-11-11-11z"/>
                            <path d="M16 12v17.5"/>
                        </svg>
                    </span>
                    <strong>Sistem Pakar Penyakit Tanaman Bawang Merah</strong>
                </div>
                <p>
                    Sistem pakar berbasis web menggunakan metode <strong>Forward Chaining</strong> dan <strong>Certainty Factor</strong> untuk membantu petani mendeteksi penyakit daun bawang merah sejak dini di Desa Siambo, Kabupaten Enrekang.
                </p>
                <div class="footer-badges">
                    <span class="pill-badge pill-brand">6 Penyakit Daun</span>
                    <span class="pill-badge pill-leaf">13 Gejala &bull; 87 Rule</span>
                </div>
            </div>

            <div class="footer-links-col">
                <h4>Menu Navigasi</h4>
                <ul>
                    <li><a href="{{ route('beranda') }}">Beranda Utama</a></li>
                    <li><a href="{{ route('info.penyakit') }}">Katalog Informasi Penyakit</a></li>
                    <li><a href="{{ route('konsultasi.create') }}">Konsultasi &amp; Diagnosa Gejala</a></li>
                    <li><a href="{{ route('login') }}">Login Pakar / Penyuluh</a></li>
                </ul>
            </div>

            <div class="footer-meta-col">
                <h4>Lokasi &amp; Identitas Riset</h4>
                <p><strong>Lokasi Studi:</strong> Desa Siambo, Kec. Anggeraja, Kab. Enrekang, Sulawesi Selatan (91752)</p>
                <p><strong>Peneliti:</strong> Nayla Ananda (130 2023 0112)</p>
                <p><strong>Institusi:</strong> Teknik Informatika, Fakultas Ilmu Komputer, Universitas Muslim Indonesia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div>
                <div>&copy; {{ date('Y') }} Sistem Pakar Bawang Merah Enrekang.</div>
                <div style="margin-top: 2px; font-weight: 700; color: #ffffff;">Dikembangkan oleh Nayla Ananda (130 2023 0112)</div>
            </div>
            <span>Catatan: Hasil sistem merupakan identifikasi awal dan tidak menggantikan keputusan penyuluh pertanian.</span>
        </div>
    </footer>

    <script>
        function togglePublicDrawer(open) {
            const drawer = document.getElementById('public-drawer');
            const backdrop = document.getElementById('public-drawer-backdrop');
            if (!drawer || !backdrop) return;
            drawer.classList.toggle('open', open);
            backdrop.classList.toggle('open', open);
        }
    </script>
@endsection

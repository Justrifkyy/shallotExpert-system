@extends('layouts.base')

@section('body-class', 'admin')

@section('body')
    <div class="mobile-drawer-backdrop" id="admin-drawer-backdrop" onclick="toggleAdminDrawer(false)"></div>

    <div class="admin-layout-frame">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <span class="brand-emblem">
                    <svg viewBox="0 0 32 32" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M16 4c-2 5-3 8-3 11m3-11c2 5 3 8 3 11"/>
                        <path d="M16 12c-7 0-11 5.5-11 11 0 4 3.5 6.5 11 6.5s11-2.5 11-6.5c0-5.5-4-11-11-11z"/>
                        <path d="M16 12v17.5"/>
                    </svg>
                </span>
                <div>
                    <div class="sidebar-title">PAKAR BAWANG</div>
                    <div class="sidebar-sub">Desa Siambo &bull; Enrekang</div>
                </div>
                <button type="button" class="drawer-close-btn admin-close-btn" aria-label="Tutup menu" onclick="toggleAdminDrawer(false)">
                    &times;
                </button>
            </div>

            <div class="sidebar-section-label">MENU BASIS PENGETAHUAN</div>
            <nav>
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
                    <x-icon name="home" :size="17" /> <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.penyakit.index') }}" @class(['active' => request()->routeIs('admin.penyakit.*')])>
                    <x-icon name="book-open" :size="17" /> <span>Data Penyakit</span>
                </a>
                <a href="{{ route('admin.gejala.index') }}" @class(['active' => request()->routeIs('admin.gejala.*')])>
                    <x-icon name="file-text" :size="17" /> <span>Data Gejala</span>
                </a>
                <a href="{{ route('admin.aturan.index') }}" @class(['active' => request()->routeIs('admin.aturan.*')])>
                    <x-icon name="scale" :size="17" /> <span>Data Aturan (Rule)</span>
                </a>
                <a href="{{ route('admin.nilai-cf.index') }}" @class(['active' => request()->routeIs('admin.nilai-cf.*')])>
                    <x-icon name="chart" :size="17" /> <span>Nilai CF</span>
                </a>
            </nav>

            <div class="sidebar-section-label" style="margin-top: 18px;">AKSES CEPAT</div>
            <nav>
                <a href="{{ route('beranda') }}" target="_blank">
                    <x-icon name="arrow-right" :size="16" /> <span>Lihat Halaman Petani</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}"
                      data-confirm
                      data-confirm-type="warning"
                      data-confirm-title="Keluar dari Panel Admin?"
                      data-confirm-message="Anda akan keluar dari sesi admin dan diarahkan kembali ke halaman login."
                      data-confirm-ok="Ya, Keluar">
                    @csrf
                    <button type="submit" class="logout-btn"><x-icon name="log-out" :size="17" /> <span>Logout</span></button>
                </form>
            </nav>

            <div class="sidebar-footer-card">
                <img src="{{ asset('images/bawang-umbi.webp') }}" alt="Bawang Merah Enrekang">
                <div>
                    <strong>Metode CF &amp; FC</strong>
                    <span>6 Penyakit &bull; 13 Gejala</span>
                </div>
            </div>
        </aside>

        <div class="admin-content-area">
            <header class="admin-header">
                <div class="left">
                    <button type="button" class="admin-toggle" aria-label="Buka menu" onclick="toggleAdminDrawer(true)">
                        <x-icon name="menu" />
                    </button>
                    <span class="badge-role"><x-icon name="circle-user" :size="15" /> ADMIN</span>
                    <div class="admin-breadcrumb">
                        <span class="bc-root">Panel Pakar</span>
                        <span class="bc-sep">/</span>
                        <strong class="bc-current">@yield('judul')</strong>
                    </div>
                </div>
                <div class="right">
                    <a href="{{ route('konsultasi.create') }}" target="_blank" class="pill-badge pill-leaf" style="text-decoration:none;">
                        <x-icon name="stethoscope" :size="14" /> Simulasi Diagnosa
                    </a>
                    <div class="admin-user-pill">
                        <x-icon name="circle-user" :size="18" />
                        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <main class="admin-main">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Global Custom Confirmation Modal --}}
    <div class="confirm-overlay" id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message">
        <div class="confirm-card" id="confirm-card">
            <div class="confirm-icon-wrap" id="confirm-icon-wrap" aria-hidden="true">
                <span id="confirm-icon-svg"></span>
            </div>
            <h3 class="confirm-title" id="confirm-title">Konfirmasi Tindakan</h3>
            <p class="confirm-message" id="confirm-message">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            <div class="confirm-actions">
                <button type="button" class="btn btn-outline" id="confirm-cancel">Batal</button>
                <button type="button" class="btn" id="confirm-ok">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    {{-- Rich Animated Toast Stack --}}
    <div class="toast-stack" id="toast-stack" aria-live="polite">
        @if (session('status'))
            <div class="toast-item toast-success" role="status">
                <div class="toast-icon" aria-hidden="true">✓</div>
                <div class="toast-body">
                    <strong>Berhasil</strong>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                <div class="toast-bar"></div>
            </div>
        @endif
        @if (session('error'))
            <div class="toast-item toast-error" role="alert">
                <div class="toast-icon" aria-hidden="true">!</div>
                <div class="toast-body">
                    <strong>Gagal</strong>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                <div class="toast-bar"></div>
            </div>
        @endif
        @if (session('warning'))
            <div class="toast-item toast-warning" role="status">
                <div class="toast-icon" aria-hidden="true">⚠</div>
                <div class="toast-body">
                    <strong>Peringatan</strong>
                    <span>{{ session('warning') }}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                <div class="toast-bar"></div>
            </div>
        @endif
    </div>

    <script>
        function toggleAdminDrawer(open) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('open', open);
            backdrop.classList.toggle('open', open);
        }

        (function () {
            // 1. Custom Confirmation Modal Handler untuk semua form [data-confirm]
            const modal = document.getElementById('confirm-modal');
            const card = document.getElementById('confirm-card');
            const iconWrap = document.getElementById('confirm-icon-wrap');
            const iconSvg = document.getElementById('confirm-icon-svg');
            const titleEl = document.getElementById('confirm-title');
            const msgEl = document.getElementById('confirm-message');
            const cancelBtn = document.getElementById('confirm-cancel');
            const okBtn = document.getElementById('confirm-ok');

            const ICONS = {
                danger: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>',
                warning: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
                success: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
            };

            let pendingForm = null;

            function openConfirm(form) {
                const type = form.dataset.confirmType || 'warning';
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
                msgEl.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                okBtn.textContent = form.dataset.confirmOk || 'Ya, Lanjutkan';

                card.className = 'confirm-card confirm-' + type;
                iconWrap.className = 'confirm-icon-wrap confirm-icon-' + type;
                iconSvg.innerHTML = ICONS[type] || ICONS.warning;
                okBtn.className = 'btn confirm-ok-' + type;

                pendingForm = form;
                modal.classList.add('open');
                okBtn.focus();
            }

            function closeConfirm() {
                modal.classList.remove('open');
                pendingForm = null;
            }

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
                if (form.dataset.confirmed === 'true') return;

                // Biarkan validasi HTML5 berjalan terlebih dahulu sebelum modal tampil
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }

                e.preventDefault();
                openConfirm(form);
            });

            if (okBtn) {
                okBtn.addEventListener('click', function () {
                    if (!pendingForm) return;
                    const formToSubmit = pendingForm;
                    formToSubmit.dataset.confirmed = 'true';
                    closeConfirm();
                    formToSubmit.submit();
                });
            }

            if (cancelBtn) cancelBtn.addEventListener('click', closeConfirm);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeConfirm();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('open')) closeConfirm();
            });

            // 2. Rich Toast Auto-Dismiss
            document.querySelectorAll('#toast-stack .toast-item').forEach(toast => {
                const closeBtn = toast.querySelector('.toast-close');
                const dismiss = () => {
                    toast.classList.add('is-hiding');
                    setTimeout(() => toast.remove(), 260);
                };
                if (closeBtn) closeBtn.addEventListener('click', dismiss);
                setTimeout(dismiss, 4500);
            });
        })();
    </script>
@endsection

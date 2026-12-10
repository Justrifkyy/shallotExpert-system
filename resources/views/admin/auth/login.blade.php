@extends('layouts.base')

@section('title', 'Login Admin | Sistem Pakar Penyakit Tanaman')
@section('body-class', 'auth')

@section('body')
    <div class="auth-corner">
        <a href="{{ route('beranda') }}" class="badge-role" style="margin-right: 8px;">
            <x-icon name="arrow-left" :size="14" /> BERANDA
        </a>
        <span class="badge-role"><x-icon name="circle-user" :size="16" /> ADMIN</span>
    </div>

    <div class="auth-wrap">
        <div class="auth-split-shell">
            {{-- Panel Visual Kiri --}}
            <div class="auth-visual-panel">
                <img src="{{ asset('images/lahan-bawang-1.webp') }}" alt="Pertanian Bawang Merah Enrekang">
                <div class="auth-visual-overlay">
                    <span class="pill-badge pill-leaf">Desa Siambo &bull; Kab. Enrekang</span>
                    <h2>Portal Pakar &amp; Penyuluh Pertanian</h2>
                    <p>Kelola basis pengetahuan penyakit daun bawang merah, gejala, rule Forward Chaining, dan bobot Certainty Factor.</p>
                </div>
            </div>

            {{-- Form Login Kanan (Sesuai Wireframe Gambar 9) --}}
            <form class="login-card" method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="login-emblem">
                    <svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M16 4c-2 5-3 8-3 11m3-11c2 5 3 8 3 11"/>
                        <path d="M16 12c-7 0-11 5.5-11 11 0 4 3.5 6.5 11 6.5s11-2.5 11-6.5c0-5.5-4-11-11-11z"/>
                        <path d="M16 12v17.5"/>
                    </svg>
                </div>
                <h1>SISTEM PAKAR<br>DIAGNOSA PENYAKIT TANAMAN<br>BAWANG MERAH</h1>
                <div class="divider-label">Login Admin</div>

                @if (session('status'))
                    <p class="field-error" style="color: var(--success)">{{ session('status') }}</p>
                @endif

                <div class="field">
                    <x-icon name="user" :size="18" />
                    <input type="text" name="username" placeholder="Username" value="{{ old('username') }}"
                           autocomplete="username" maxlength="50" required autofocus>
                </div>
                @error('username') <p class="field-error">{{ $message }}</p> @enderror

                <div class="field">
                    <x-icon name="lock" :size="18" />
                    <input type="password" id="password" name="password" placeholder="Password"
                           autocomplete="current-password" required>
                    <button type="button" class="toggle" aria-label="Tampilkan atau sembunyikan password"
                            onclick="const i=document.getElementById('password'); i.type = i.type === 'password' ? 'text' : 'password'">
                        <x-icon name="eye-off" :size="18" />
                    </button>
                </div>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror

                <button type="submit" class="btn btn-block">LOGIN</button>
            </form>
        </div>
    </div>
@endsection

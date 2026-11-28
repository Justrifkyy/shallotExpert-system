@extends('layouts.base')

@section('title', 'Login Admin | Sistem Pakar Penyakit Tanaman')
@section('body-class', 'auth')

@section('body')
    <div class="auth-corner">
        <span class="badge-role"><x-icon name="circle-user" :size="16" /> ADMIN</span>
    </div>

    <div class="auth-wrap">
        <form class="login-card" method="POST" action="{{ route('login.attempt') }}">
            @csrf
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
@endsection

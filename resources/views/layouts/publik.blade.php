@extends('layouts.base')

@section('body-class', 'public')

@section('body')
    <header class="navbar">
        <div class="navbar-brand">
            <span class="badge-role"><x-icon name="circle-user" :size="16" /> USER</span>
            <span>Sistem Pakar Penyakit Tanaman</span>
        </div>
        <nav class="navbar-links">
            <a href="{{ route('beranda') }}" @class(['active' => request()->routeIs('beranda')])>Beranda</a>
            <a href="{{ route('info.penyakit') }}" @class(['active' => request()->routeIs('info.penyakit')])>Info Penyakit</a>
            <a href="{{ route('konsultasi.create') }}" @class(['active' => request()->routeIs('konsultasi.*')])>Konsultasi</a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>
@endsection

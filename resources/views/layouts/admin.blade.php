@extends('layouts.base')

@section('body-class', 'admin')

@section('body')
    <header class="admin-header">
        <div class="left">
            <span class="badge-role"><x-icon name="circle-user" :size="16" /> ADMIN</span>
            <button type="button" class="admin-toggle" aria-label="Buka menu" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <x-icon name="menu" />
            </button>
            <span>@yield('judul')</span>
        </div>
        <div class="right"><x-icon name="circle-user" /> Admin</div>
    </header>

    <div class="admin-shell">
        <aside class="sidebar" id="sidebar">
            <nav>
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])><x-icon name="home" :size="16" /> Dashboard</a>
                <a href="{{ route('admin.penyakit.index') }}" @class(['active' => request()->routeIs('admin.penyakit.*')])><x-icon name="book-open" :size="16" /> Data Penyakit</a>
                <a href="{{ route('admin.gejala.index') }}" @class(['active' => request()->routeIs('admin.gejala.*')])><x-icon name="file-text" :size="16" /> Data Gejala</a>
                <a href="{{ route('admin.aturan.index') }}" @class(['active' => request()->routeIs('admin.aturan.*')])><x-icon name="scale" :size="16" /> Data Aturan (Rule)</a>
                <a href="{{ route('admin.nilai-cf.index') }}" @class(['active' => request()->routeIs('admin.nilai-cf.*')])><x-icon name="chart" :size="16" /> Nilai CF</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"><x-icon name="log-out" :size="16" /> Logout</button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif
@endsection

@extends('layouts.publik')

@section('title', 'Informasi Penyakit | Sistem Pakar Penyakit Tanaman')

@section('content')
    <div class="page-header">
        <a href="{{ route('beranda') }}" class="back" aria-label="Kembali ke beranda">
            <x-icon name="arrow-left" :size="24" />
            <h1>Informasi Penyakit</h1>
        </a>
        <p>Berikut adalah daftar penyakit tanaman bawang merah beserta penyebabnya</p>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Penyakit</th><th>Penyebab</th></tr>
            </thead>
            <tbody>
                @forelse ($penyakit as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->nama }}@if ($p->nama_ilmiah) <br><em class="muted">{{ $p->nama_ilmiah }}</em>@endif</td>
                        <td>{{ $p->penyebab ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

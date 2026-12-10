@extends('layouts.admin')

@section('title', 'Data Gejala | Admin Sistem Pakar')
@section('judul', 'Data Gejala')

@section('content')
    <div class="admin-toolbar">
        <a href="{{ route('admin.gejala.create') }}" class="btn btn-outline">+ Tambah Gejala</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 48px;">NO</th>
                    <th style="width: 100px;">Kode Gejala</th>
                    <th style="width: 78px;">Foto</th>
                    <th>Gejala</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gejala as $g)
                    @php
                        $fotoPath = $g->foto ?: (file_exists(public_path("images/{$g->kode}.webp")) ? "images/{$g->kode}.webp" : null);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $g->kode }}</strong></td>
                        <td class="foto-cell">
                            @if ($fotoPath)
                                <img src="{{ asset($fotoPath) }}" alt="{{ $g->kode }}" class="admin-gejala-thumb" loading="lazy">
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $g->nama }}</strong>
                            @if ($g->pertanyaan)
                                <br><span class="muted" style="font-size: 11px;">{{ $g->pertanyaan }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.gejala.edit', $g) }}" class="icon-btn" title="Ubah {{ $g->nama }}" aria-label="Ubah {{ $g->nama }}">
                                    <x-icon name="pencil" :size="16" />
                                </a>
                                <form method="POST" action="{{ route('admin.gejala.destroy', $g) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus gejala \'{{ addslashes($g->nama) }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus {{ $g->nama }}" aria-label="Hapus {{ $g->nama }}">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

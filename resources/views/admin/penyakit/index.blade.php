@extends('layouts.admin')

@section('title', 'Data Penyakit | Admin Sistem Pakar')
@section('judul', 'Data Penyakit')

@section('content')
    <div class="admin-toolbar">
        <a href="{{ route('admin.penyakit.create') }}" class="btn btn-outline">+ Tambah Penyakit</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 48px;">NO</th>
                    <th style="width: 96px;">Kode</th>
                    <th style="width: 78px;">Foto</th>
                    <th style="width: 210px;">Nama Penyakit</th>
                    <th>Deskripsi Singkat</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penyakit as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $p->kode }}</strong></td>
                        <td class="foto-cell">
                            <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="admin-gejala-thumb" loading="lazy">
                        </td>
                        <td>
                            <strong>{{ $p->nama }}</strong>
                            @if ($p->nama_ilmiah)
                                <br><em class="muted">{{ $p->nama_ilmiah }}</em>
                            @endif
                        </td>
                        <td>{{ $p->deskripsi ?: '—' }}</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.penyakit.edit', $p) }}" class="icon-btn" title="Ubah {{ $p->nama }}" aria-label="Ubah {{ $p->nama }}">
                                    <x-icon name="pencil" :size="16" />
                                </a>
                                <form method="POST" action="{{ route('admin.penyakit.destroy', $p) }}"
                                      data-confirm
                                      data-confirm-type="danger"
                                      data-confirm-title="Hapus Data Penyakit?"
                                      data-confirm-message="Yakin ingin menghapus penyakit {{ $p->kode }} ({{ $p->nama }})? Aturan dan nilai CF terkait akan ikut terhapus dan tindakan ini tidak dapat dibatalkan."
                                      data-confirm-ok="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus {{ $p->nama }}" aria-label="Hapus {{ $p->nama }}">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

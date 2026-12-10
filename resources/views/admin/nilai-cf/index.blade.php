@extends('layouts.admin')

@section('title', 'Kelola Nilai CF | Admin Sistem Pakar')
@section('judul', 'Kelola Nilai CF')

@section('content')
    <div class="admin-toolbar">
        <a href="{{ route('admin.nilai-cf.create') }}" class="btn btn-outline">+ Tambah Nilai CF</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 72px;">Kode</th>
                    <th>Gejala</th>
                    @foreach ($penyakit as $p)
                        <th style="width: 64px; text-align: center;" title="{{ $p->nama }}">{{ $p->kode }}</th>
                    @endforeach
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gejala as $g)
                    @php
                        $cfMap = $g->nilaiCf->keyBy('penyakit_id');
                    @endphp
                    <tr>
                        <td><strong>{{ $g->kode }}</strong></td>
                        <td>{{ $g->nama }}</td>
                        @foreach ($penyakit as $p)
                            @php
                                $rel = $cfMap->get($p->id);
                            @endphp
                            <td style="text-align: center;">
                                @if ($rel)
                                    <strong>{{ number_format((float) $rel->cf_pakar, 1, '.', '') }}</strong>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.nilai-cf.edit', $g) }}" class="icon-btn" title="Ubah Nilai CF {{ $g->kode }}" aria-label="Ubah Nilai CF {{ $g->kode }}">
                                    <x-icon name="pencil" :size="16" />
                                </a>
                                <form method="POST" action="{{ route('admin.nilai-cf.destroy', $g) }}"
                                      data-confirm
                                      data-confirm-type="danger"
                                      data-confirm-title="Hapus Nilai CF {{ $g->kode }}?"
                                      data-confirm-message="Yakin ingin menghapus seluruh relasi nilai MB & MD untuk gejala {{ $g->kode }} ({{ $g->nama }})? Tindakan ini tidak dapat dibatalkan."
                                      data-confirm-ok="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus Nilai CF {{ $g->kode }}" aria-label="Hapus Nilai CF {{ $g->kode }}">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + $penyakit->count() }}" class="muted">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$gejala" />
@endsection

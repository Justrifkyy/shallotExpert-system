@extends('layouts.admin')

@section('title', 'Data Aturan (Rule) | Admin Sistem Pakar')
@section('judul', 'Data Aturan (Rule)')

@section('content')
    {{-- Ringkasan & Tombol Aksi Utama --}}
    <div class="rule-manager-top">
        <div class="rule-summary-pills">
            <div class="rule-stat-pill">
                <span class="rs-num">{{ $totalAturan }}</span>
                <span class="rs-lbl">Total Rule</span>
            </div>
            <div class="rule-stat-pill rs-active">
                <span class="rs-num">{{ $totalAktif }}</span>
                <span class="rs-lbl">Aktif (Dipakai)</span>
            </div>
            <div class="rule-stat-pill rs-inactive">
                <span class="rs-num">{{ $totalNonaktif }}</span>
                <span class="rs-lbl">Nonaktif</span>
            </div>
        </div>

        <div class="rule-top-actions">
            @if ($totalNonaktif > 0)
                <form method="POST" action="{{ route('admin.aturan.aktifkan-semua') }}"
                      data-confirm
                      data-confirm-type="success"
                      data-confirm-title="Aktifkan Semua Aturan?"
                      data-confirm-message="Seluruh aturan yang sedang nonaktif akan diaktifkan kembali dan langsung dipakai pada proses diagnosis."
                      data-confirm-ok="Ya, Aktifkan Semua">
                    @csrf
                    <button type="submit" class="btn btn-outline">Aktifkan Semua</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.aturan.reset-default') }}"
                  data-confirm
                  data-confirm-type="danger"
                  data-confirm-title="Reset ke 87 Rule Default?"
                  data-confirm-message="Semua aturan akan dikembalikan ke 87 rule standar dari basis pengetahuan. Aturan tambahan di luar daftar default akan dihapus."
                  data-confirm-ok="Ya, Reset Default">
                @csrf
                <button type="submit" class="btn btn-outline">Reset 87 Rule Default</button>
            </form>
            <a href="{{ route('admin.aturan.create') }}" class="btn btn-brand">+ Tambah Aturan</a>
        </div>
    </div>

    {{-- Filter Cepat per Penyakit (P1 - P6) --}}
    <div class="rule-filter-tabs">
        <a href="{{ route('admin.aturan.index', array_filter(['gejala' => $filters['gejala'], 'status' => $filters['status'], 'q' => $filters['q']])) }}"
           class="filter-tab @if(!$filters['penyakit']) active @endif">
            Semua ({{ $totalAturan }})
        </a>
        @foreach ($penyakitList as $p)
            <a href="{{ route('admin.aturan.index', array_filter(['penyakit' => $p->id, 'gejala' => $filters['gejala'], 'status' => $filters['status'], 'q' => $filters['q']])) }}"
               class="filter-tab @if((int) $filters['penyakit'] === (int) $p->id) active @endif">
                <strong>{{ $p->kode }}</strong> {{ $p->nama }} ({{ $p->aturan_count }})
            </a>
        @endforeach
    </div>

    {{-- Bar Pencarian & Filter Gejala / Status --}}
    <form method="GET" action="{{ route('admin.aturan.index') }}" class="card rule-filter-bar">
        @if ($filters['penyakit'])
            <input type="hidden" name="penyakit" value="{{ $filters['penyakit'] }}">
        @endif

        <div class="rf-field">
            <label for="filter-q">Cari Kode / Penyakit / Gejala</label>
            <input type="text" id="filter-q" name="q" class="form-control"
                   value="{{ $filters['q'] }}" placeholder="Contoh: R12, G3, Bercak Ungu...">
        </div>

        <div class="rf-field">
            <label for="filter-gejala">Filter Gejala</label>
            <select id="filter-gejala" name="gejala" class="form-control">
                <option value="">Semua Gejala</option>
                @foreach ($gejalaList as $g)
                    <option value="{{ $g->id }}" @selected((int) $filters['gejala'] === (int) $g->id)>
                        {{ $g->kode }} — {{ $g->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="rf-field">
            <label for="filter-status">Status Rule</label>
            <select id="filter-status" name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div class="rf-actions">
            <button type="submit" class="btn">Terapkan</button>
            @if ($filters['penyakit'] || $filters['gejala'] || $filters['status'] || $filters['q'])
                <a href="{{ route('admin.aturan.index') }}" class="btn btn-outline">Reset Filter</a>
            @endif
        </div>
    </form>

    {{-- Tabel Aturan Interaktif (Ubah Bobot Cepat + Toggle Aktif/Nonaktif + Edit/Hapus) --}}
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 48px;">NO</th>
                    <th>Aturan (IF ... THEN ...)</th>
                    <th style="width: 155px; text-align: center;">Bobot Rule</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aturan as $r)
                    @php
                        $kodePenyakit = $r->penyakit?->kode ?? 'P';
                    @endphp
                    <tr class="rule-row-{{ $kodePenyakit }} @if(!$r->is_active) rule-row-inactive @endif">
                        <td>{{ ($aturan->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div style="display:flex; align-items:center; flex-wrap:wrap; gap:6px;">
                                <span class="rule-badge">{{ $r->kode }}</span>
                                <strong>{{ $r->rumus }}</strong>
                                @if ($r->penyakit)
                                    <span class="muted">({{ $r->penyakit->nama }})</span>
                                @endif
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <form method="POST" action="{{ route('admin.aturan.bobot', $r) }}" class="inline-bobot-form"
                                  data-confirm
                                  data-confirm-type="warning"
                                  data-confirm-title="Ubah Bobot Aturan {{ $r->kode }}?"
                                  data-confirm-message="Perubahan bobot aturan {{ $r->kode }} ({{ $r->rumus }}) akan langsung memengaruhi perhitungan persentase Certainty Factor."
                                  data-confirm-ok="Ya, Simpan Bobot">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="bobot" min="0.1" max="1" step="0.1"
                                       value="{{ number_format((float) ($r->bobot ?? 0.6), 1, '.', '') }}"
                                       aria-label="Bobot aturan {{ $r->kode }}"
                                       class="inline-bobot-input">
                                <button type="submit" class="inline-save-btn" title="Simpan bobot {{ $r->kode }}">Simpan</button>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form method="POST" action="{{ route('admin.aturan.toggle', $r) }}"
                                  data-confirm
                                  data-confirm-type="{{ $r->is_active ? 'warning' : 'success' }}"
                                  data-confirm-title="{{ $r->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Aturan {{ $r->kode }}?"
                                  data-confirm-message="Aturan {{ $r->kode }} ({{ $r->rumus }}) akan {{ $r->is_active ? 'dinonaktifkan dan tidak dipakai' : 'diaktifkan kembali dan dipakai' }} dalam inferensi Forward Chaining."
                                  data-confirm-ok="Ya, {{ $r->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="status-toggle-btn {{ $r->is_active ? 'is-on' : 'is-off' }}"
                                        title="Klik untuk {{ $r->is_active ? 'menonaktifkan' : 'mengaktifkan' }} aturan {{ $r->kode }}">
                                    {{ $r->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.aturan.edit', $r) }}" class="icon-btn" title="Ubah {{ $r->kode }}" aria-label="Ubah {{ $r->kode }}">
                                    <x-icon name="pencil" :size="16" />
                                </a>
                                <form method="POST" action="{{ route('admin.aturan.destroy', $r) }}"
                                      data-confirm
                                      data-confirm-type="danger"
                                      data-confirm-title="Hapus Aturan {{ $r->kode }}?"
                                      data-confirm-message="Yakin ingin menghapus aturan {{ $r->kode }} ({{ $r->rumus }})? Tindakan ini tidak dapat dibatalkan."
                                      data-confirm-ok="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn danger" title="Hapus {{ $r->kode }}" aria-label="Hapus {{ $r->kode }}">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Tidak ada aturan yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$aturan" />
@endsection

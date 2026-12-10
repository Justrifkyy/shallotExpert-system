@extends('layouts.admin')

@section('title', 'Ubah Nilai CF | Admin Sistem Pakar')
@section('judul', 'Kelola Nilai CF')

@section('content')
    <div class="card admin-form-card" style="max-width: 820px;">
        <h2>Ubah Nilai CF untuk {{ $gejala->kode }} ({{ $gejala->nama }})</h2>

        <form method="POST" action="{{ route('admin.nilai-cf.update', $gejala) }}"
              data-confirm
              data-confirm-type="warning"
              data-confirm-title="Simpan Perubahan Nilai CF {{ $gejala->kode }}?"
              data-confirm-message="Perubahan nilai MB dan MD untuk gejala {{ $gejala->kode }} ({{ $gejala->nama }}) akan langsung diperbarui. Kolom MB yang dikosongkan akan menghapus relasi penyakit tersebut."
              data-confirm-ok="Ya, Simpan Perubahan">
            @csrf
            @method('PUT')

            <input type="hidden" name="gejala_id" value="{{ $gejala->id }}">

            <p class="form-helper" style="margin-bottom: 12px;">
                Isi nilai MB dan MD (0 sampai 1) untuk penyakit yang berkaitan. Kosongkan MB untuk menghapus relasi gejala-penyakit.
            </p>

            <div class="table-wrap">
                <table class="data" id="tabel-form-cf">
                    <thead>
                        <tr>
                            <th>Penyakit</th>
                            <th style="width: 140px;">MB (0 – 1)</th>
                            <th style="width: 140px;">MD (0 – 1)</th>
                            <th style="width: 140px;">CF Pakar (MB - MD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penyakit as $p)
                            @php
                                $rel = $existing->get($p->id);
                                $defaultMb = $rel ? $rel->mb : '';
                                $defaultMd = $rel ? $rel->md : 0;
                                $mbVal = old("nilai.{$p->id}.mb", $defaultMb);
                                $mdVal = old("nilai.{$p->id}.md", $defaultMd);
                            @endphp
                            <tr class="cf-row" data-pid="{{ $p->id }}">
                                <td>
                                    <strong>{{ $p->kode }}</strong> — {{ $p->nama }}
                                    @error("nilai.{$p->id}.mb") <p class="form-error">{{ $message }}</p> @enderror
                                    @error("nilai.{$p->id}.md") <p class="form-error">{{ $message }}</p> @enderror
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="1"
                                           name="nilai[{{ $p->id }}][mb]"
                                           value="{{ $mbVal }}"
                                           class="form-control input-mb"
                                           placeholder="Kosong">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="1"
                                           name="nilai[{{ $p->id }}][md]"
                                           value="{{ $mdVal }}"
                                           class="form-control input-md">
                                </td>
                                <td>
                                    <input type="text" class="form-control input-cf-preview" readonly
                                           value="{{ $rel ? number_format((float) $rel->cf_pakar, 2, '.', '') : '—' }}"
                                           style="background: var(--surface-muted); font-weight: 700; text-align: center;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('admin.nilai-cf.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const rows = Array.from(document.querySelectorAll('tr.cf-row'));

            function updateRow(row) {
                const mbInput = row.querySelector('.input-mb');
                const mdInput = row.querySelector('.input-md');
                const preview = row.querySelector('.input-cf-preview');

                if (mbInput.value === '') {
                    preview.value = '—';
                    return;
                }

                const mb = parseFloat(mbInput.value) || 0;
                const md = parseFloat(mdInput.value) || 0;
                const cf = Math.round((mb - md) * 100) / 100;
                preview.value = cf.toFixed(2);
            }

            rows.forEach(row => {
                row.querySelector('.input-mb').addEventListener('input', () => updateRow(row));
                row.querySelector('.input-md').addEventListener('input', () => updateRow(row));
                updateRow(row);
            });
        })();
    </script>
@endsection

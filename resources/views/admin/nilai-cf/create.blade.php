@extends('layouts.admin')

@section('title', 'Tambah Nilai CF | Admin Sistem Pakar')
@section('judul', 'Tambah Nilai CF')

@section('content')
    <div class="card admin-form-card" style="max-width: 820px;">
        <h2>Tambah / Atur Nilai CF per Gejala</h2>

        <form method="POST" action="{{ route('admin.nilai-cf.store') }}"
              data-confirm
              data-confirm-type="success"
              data-confirm-title="Simpan Nilai CF?"
              data-confirm-message="Nilai MB dan MD yang Anda masukkan akan disimpan ke basis pengetahuan."
              data-confirm-ok="Ya, Simpan">
            @csrf

            <div class="form-group">
                <label for="gejala_id">Pilih Gejala</label>
                <select id="gejala_id" name="gejala_id" class="form-control" required>
                    <option value="">-- Pilih Gejala --</option>
                    @foreach ($gejala as $g)
                        <option value="{{ $g->id }}" @selected((int) old('gejala_id') === (int) $g->id)>
                            {{ $g->kode }} — {{ $g->nama }}
                        </option>
                    @endforeach
                </select>
                @error('gejala_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <p class="form-helper" style="margin-bottom: 12px;">
                Isi nilai MB dan MD (0 sampai 1) untuk penyakit yang berkaitan. Kosongkan MB bila gejala tidak memiliki relasi dengan penyakit tersebut.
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
                                $mbVal = old("nilai.{$p->id}.mb", '');
                                $mdVal = old("nilai.{$p->id}.md", '0');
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
                                    <input type="text" class="form-control input-cf-preview" readonly value="—"
                                           style="background: var(--surface-muted); font-weight: 700; text-align: center;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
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

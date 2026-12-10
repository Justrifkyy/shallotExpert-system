@extends('layouts.admin')

@section('title', 'Tambah Aturan | Admin Sistem Pakar')
@section('judul', 'Tambah Aturan')

@section('content')
    <div class="card admin-form-card">
        <h2>Tambah Data Aturan (Rule)</h2>

        <div class="rule-preview" id="live-rule-preview">
            IF ... THEN ...
        </div>

        <form method="POST" action="{{ route('admin.aturan.store') }}"
              data-confirm
              data-confirm-type="success"
              data-confirm-title="Simpan Aturan Baru?"
              data-confirm-message="Pastikan kombinasi gejala (IF), penyakit (THEN), dan bobot aturan sudah tepat sebelum disimpan."
              data-confirm-ok="Ya, Simpan Aturan">
            @csrf

            <div class="form-group">
                <label for="kode">Kode Aturan</label>
                <input type="text" id="kode" name="kode" class="form-control"
                       value="{{ old('kode', $nextKode) }}" placeholder="R26 (otomatis bila kosong)" maxlength="10">
                @error('kode') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            @php
                $oldGejalaIds = collect(old('gejala_ids', []))->map(fn ($id) => (int) $id)->all();
            @endphp

            <div class="form-group">
                <label>Gejala (IF ... AND ...) — Pilih minimal 2 gejala</label>
                <div class="checkbox-grid" id="aturan-gejala-grid">
                    @foreach ($gejala as $g)
                        <label class="checkbox-option">
                            <input type="checkbox"
                                   name="gejala_ids[]"
                                   value="{{ $g->id }}"
                                   data-kode="{{ $g->kode }}"
                                   @checked(in_array((int) $g->id, $oldGejalaIds, true))>
                            @if ($g->foto_url)
                                <img src="{{ $g->foto_url }}" alt="{{ $g->kode }}" class="chip-thumb" loading="lazy">
                            @endif
                            <span><strong>{{ $g->kode }}</strong> — {{ $g->nama }}</span>
                        </label>
                    @endforeach
                </div>
                @error('gejala_ids') <p class="form-error">{{ $message }}</p> @enderror
                @error('gejala_ids.*') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="penyakit_id">Penyakit (THEN)</label>
                <select id="penyakit_id" name="penyakit_id" class="form-control" required>
                    <option value="">-- Pilih Penyakit --</option>
                    @foreach ($penyakit as $p)
                        <option value="{{ $p->id }}"
                                data-kode="{{ $p->kode }}"
                                @selected((int) old('penyakit_id') === (int) $p->id)>
                            {{ $p->kode }} — {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
                @error('penyakit_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="bobot">Bobot Aturan (CF Pakar Rule: 0,1 – 1,0)</label>
                <input type="number" id="bobot" name="bobot" class="form-control"
                       value="{{ old('bobot', '0.6') }}" min="0.1" max="1" step="0.1" required>
                <p class="form-helper">Dipakai pada perhitungan CF_rule = min(CF_user gejala) &times; Bobot Rule.</p>
                @error('bobot') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="is_active">Status Aturan</label>
                <select id="is_active" name="is_active" class="form-control">
                    <option value="1" @selected((string) old('is_active', '1') === '1')>Aktif (Digunakan saat diagnosis)</option>
                    <option value="0" @selected((string) old('is_active', '1') === '0')>Nonaktif (Disembunyikan dari inferensi)</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('admin.aturan.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const preview = document.getElementById('live-rule-preview');
            const checkboxes = Array.from(document.querySelectorAll('#aturan-gejala-grid input[type="checkbox"]'));
            const selectPenyakit = document.getElementById('penyakit_id');

            function updatePreview() {
                const selectedKode = checkboxes
                    .filter(c => c.checked)
                    .map(c => c.dataset.kode);
                const selectedOption = selectPenyakit.options[selectPenyakit.selectedIndex];
                const penyakitKode = selectedOption && selectedOption.dataset.kode ? selectedOption.dataset.kode : '...';
                const ifPart = selectedKode.length > 0 ? selectedKode.join(' AND ') : '...';
                preview.textContent = 'IF ' + ifPart + ' THEN ' + penyakitKode;
            }

            checkboxes.forEach(c => c.addEventListener('change', updatePreview));
            selectPenyakit.addEventListener('change', updatePreview);
            updatePreview();
        })();
    </script>
@endsection

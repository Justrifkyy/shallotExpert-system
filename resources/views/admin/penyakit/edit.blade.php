@extends('layouts.admin')

@section('title', 'Ubah Penyakit | Admin Sistem Pakar')
@section('judul', 'Ubah Penyakit')

@section('content')
    <div class="card admin-form-card">
        <h2>Ubah Data Penyakit ({{ $penyakit->kode }})</h2>

        <form method="POST" action="{{ route('admin.penyakit.update', $penyakit) }}" enctype="multipart/form-data"
              data-confirm
              data-confirm-type="warning"
              data-confirm-title="Simpan Perubahan Penyakit?"
              data-confirm-message="Perubahan pada data penyakit {{ $penyakit->kode }} ({{ $penyakit->nama }}) akan langsung tampil di halaman informasi dan hasil diagnosa petani."
              data-confirm-ok="Ya, Simpan Perubahan">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode">Kode Penyakit</label>
                <input type="text" id="kode" name="kode" class="form-control"
                       value="{{ old('kode', $penyakit->kode) }}" maxlength="10" required>
                @error('kode') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Penyakit</label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="{{ old('nama', $penyakit->nama) }}" maxlength="100" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama_ilmiah">Nama Ilmiah</label>
                <input type="text" id="nama_ilmiah" name="nama_ilmiah" class="form-control"
                       value="{{ old('nama_ilmiah', $penyakit->nama_ilmiah) }}" maxlength="150">
                <p class="form-helper">Contoh: Alternaria porri</p>
                @error('nama_ilmiah') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" maxlength="500">{{ old('deskripsi', $penyakit->deskripsi) }}</textarea>
                <p class="form-helper">Tampil di kolom Deskripsi Singkat pada tabel.</p>
                @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="penyebab">Penyebab</label>
                <textarea id="penyebab" name="penyebab" class="form-control">{{ old('penyebab', $penyakit->penyebab) }}</textarea>
                <p class="form-helper">Tampil di halaman Informasi Penyakit (user).</p>
                @error('penyebab') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="solusi">Solusi Penanganan</label>
                <textarea id="solusi" name="solusi" class="form-control" required>{{ old('solusi', $penyakit->solusi) }}</textarea>
                @error('solusi') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="foto">Ganti Foto Penyakit (Opsional — diunggah ke Cloudinary)</label>
                <div style="margin-bottom: 8px;">
                    <img src="{{ $penyakit->foto_url }}" alt="{{ $penyakit->nama }}" class="result-disease-thumb" style="width: 84px; height: 84px;">
                </div>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/png,image/jpeg,image/webp">
                <p class="form-helper">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 5 MB.</p>
                @error('foto') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('admin.penyakit.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

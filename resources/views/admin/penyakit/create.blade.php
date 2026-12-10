@extends('layouts.admin')

@section('title', 'Tambah Penyakit | Admin Sistem Pakar')
@section('judul', 'Tambah Penyakit')

@section('content')
    <div class="card admin-form-card">
        <h2>Tambah Data Penyakit</h2>

        <form method="POST" action="{{ route('admin.penyakit.store') }}" enctype="multipart/form-data"
              data-confirm
              data-confirm-type="success"
              data-confirm-title="Simpan Data Penyakit Baru?"
              data-confirm-message="Pastikan kode, nama penyakit, dan solusi penanganan sudah sesuai sebelum disimpan ke basis pengetahuan."
              data-confirm-ok="Ya, Simpan">
            @csrf

            <div class="form-group">
                <label for="kode">Kode Penyakit</label>
                <input type="text" id="kode" name="kode" class="form-control"
                       value="{{ old('kode', $nextKode) }}" placeholder="P7" maxlength="10" required>
                @error('kode') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Penyakit</label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="{{ old('nama') }}" maxlength="100" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama_ilmiah">Nama Ilmiah</label>
                <input type="text" id="nama_ilmiah" name="nama_ilmiah" class="form-control"
                       value="{{ old('nama_ilmiah') }}" maxlength="150" placeholder="Contoh: Alternaria porri">
                <p class="form-helper">Contoh: Alternaria porri</p>
                @error('nama_ilmiah') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" maxlength="500">{{ old('deskripsi') }}</textarea>
                <p class="form-helper">Tampil di kolom Deskripsi Singkat pada tabel.</p>
                @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="penyebab">Penyebab</label>
                <textarea id="penyebab" name="penyebab" class="form-control">{{ old('penyebab') }}</textarea>
                <p class="form-helper">Tampil di halaman Informasi Penyakit (user).</p>
                @error('penyebab') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="solusi">Solusi Penanganan</label>
                <textarea id="solusi" name="solusi" class="form-control" required>{{ old('solusi') }}</textarea>
                @error('solusi') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="foto">Foto Penyakit (Opsional — diunggah ke Cloudinary)</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/png,image/jpeg,image/webp">
                <p class="form-helper">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</p>
                @error('foto') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('admin.penyakit.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

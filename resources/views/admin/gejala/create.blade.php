@extends('layouts.admin')

@section('title', 'Tambah Gejala | Admin Sistem Pakar')
@section('judul', 'Tambah Gejala')

@section('content')
    <div class="card admin-form-card">
        <h2>Tambah Data Gejala</h2>

        <form method="POST" action="{{ route('admin.gejala.store') }}" enctype="multipart/form-data"
              data-confirm
              data-confirm-type="success"
              data-confirm-title="Simpan Data Gejala Baru?"
              data-confirm-message="Gejala baru akan ditambahkan ke daftar pilihan konsultasi petani."
              data-confirm-ok="Ya, Simpan">
            @csrf

            <div class="form-group">
                <label for="kode">Kode Gejala</label>
                <input type="text" id="kode" name="kode" class="form-control"
                       value="{{ old('kode', $nextKode) }}" placeholder="G14" maxlength="10" required>
                @error('kode') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Gejala</label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="{{ old('nama') }}" maxlength="150" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="pertanyaan">Kalimat Pertanyaan (Opsional)</label>
                <input type="text" id="pertanyaan" name="pertanyaan" class="form-control"
                       value="{{ old('pertanyaan') }}" maxlength="200"
                       placeholder="Contoh: Apakah daun memiliki bercak berwarna ungu?">
                @error('pertanyaan') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="foto">Foto Gejala (Opsional — diunggah ke Cloudinary)</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/png,image/jpeg,image/webp">
                <p class="form-helper">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</p>
                @error('foto') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

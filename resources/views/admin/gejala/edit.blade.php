@extends('layouts.admin')

@section('title', 'Ubah Gejala | Admin Sistem Pakar')
@section('judul', 'Ubah Gejala')

@section('content')
    <div class="card admin-form-card">
        <h2>Ubah Data Gejala ({{ $gejala->kode }})</h2>

        <form method="POST" action="{{ route('admin.gejala.update', $gejala) }}" enctype="multipart/form-data"
              data-confirm
              data-confirm-type="warning"
              data-confirm-title="Simpan Perubahan Gejala?"
              data-confirm-message="Perubahan pada gejala {{ $gejala->kode }} ({{ $gejala->nama }}) akan langsung diperbarui pada form konsultasi."
              data-confirm-ok="Ya, Simpan Perubahan">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode">Kode Gejala</label>
                <input type="text" id="kode" name="kode" class="form-control"
                       value="{{ old('kode', $gejala->kode) }}" maxlength="10" required>
                @error('kode') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Gejala</label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="{{ old('nama', $gejala->nama) }}" maxlength="150" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="pertanyaan">Kalimat Pertanyaan (Opsional)</label>
                <input type="text" id="pertanyaan" name="pertanyaan" class="form-control"
                       value="{{ old('pertanyaan', $gejala->pertanyaan) }}" maxlength="200">
                @error('pertanyaan') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="foto">Ganti Foto Gejala (Opsional — diunggah ke Cloudinary)</label>
                @if ($gejala->foto_url)
                    <div style="margin-bottom: 8px;">
                        <img src="{{ $gejala->foto_url }}" alt="{{ $gejala->kode }}" class="result-disease-thumb" style="width: 84px; height: 84px;">
                    </div>
                @endif
                <input type="file" id="foto" name="foto" class="form-control" accept="image/png,image/jpeg,image/webp">
                <p class="form-helper">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 5 MB.</p>
                @error('foto') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

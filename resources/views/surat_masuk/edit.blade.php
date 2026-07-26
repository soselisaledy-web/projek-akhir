@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')
<div class="row">
    <!-- Bagian Form (Kiri) -->
    <div class="col-md-8 mb-4">
        <div class="card card-soft p-3 shadow-sm border-0">
            <h5 class="mb-3">Form Edit Surat</h5>
            <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Nomor Surat</label>
                    <input type="text" name="no_surat" value="{{ old('no_surat', $suratMasuk->no_surat) }}" class="form-control @error('no_surat') is-invalid @enderror" required>
                    @error('no_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat) }}" class="form-control @error('tanggal_surat') is-invalid @enderror" required>
                    @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Pengirim</label>
                    <input type="text" name="pengirim" value="{{ old('pengirim', $suratMasuk->pengirim) }}" class="form-control @error('pengirim') is-invalid @enderror" required>
                    @error('pengirim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Perihal</label>
                    <textarea name="perihal" class="form-control @error('perihal') is-invalid @enderror" rows="3" required>{{ old('perihal', $suratMasuk->perihal) }}</textarea>
                    @error('perihal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ganti File</label>
                    <small class="text-muted d-block mb-2">(Kosongkan jika tidak ingin mengganti file)</small>
                    <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('file') is-invalid @enderror">
                    @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    @if($suratMasuk->file)
                        <div class="mt-3 p-2 bg-light rounded border">
                            <span class="text-muted small d-block">Nama File Saat Ini:</span>
                            <!-- Menggunakan route preview agar aman saat diklik -->
                            <a href="{{ route('surat-masuk.preview', $suratMasuk->id) }}" target="_blank" class="fw-bold text-decoration-none">
                                <i class="bi bi-file-earmark-text"></i> {{ basename($suratMasuk->file) }}
                            </a>
                        </div>
                    @endif
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian Preview File (Kanan) -->
    <div class="col-md-4">
        <div class="card card-soft p-3 shadow-sm border-0 sticky-top" style="top: 20px;">
            <h5 class="mb-3">Preview File Lama</h5>
            
            @if($suratMasuk->file)
                @php
                    $extension = strtolower(pathinfo($suratMasuk->file, PATHINFO_EXTENSION));
                    $filename = basename($suratMasuk->file);
                @endphp

                <div class="text-center bg-light border rounded p-2">
                    @if($extension === 'pdf')
                        <!-- Preview Mini untuk PDF -->
                        <iframe src="{{ route('suratMasuk.preview', $filename) }}" class="w-100 rounded" style="height: 400px; border: none;"></iframe>
                    @elseif(in_array($extension, ['jpg', 'jpeg', 'png']))
                        <!-- Preview Mini untuk Gambar -->
                        <img src="{{ asset('storage/' . $suratMasuk->file) }}" class="img-fluid rounded shadow-sm" alt="Preview Gambar">
                    @else
                        <div class="alert alert-warning mb-0">Format file tidak dapat dipreview.</div>
                    @endif
                </div>
                
                <div class="mt-3 d-grid">
                    <a href="{{ route('surat-masuk.preview', $suratMasuk->id) }}" target="_blank" class="btn btn-info text-white btn-sm">
                        Buka Preview Penuh
                    </a>
                </div>
            @else
                <div class="alert alert-secondary text-center">
                    Belum ada file yang diunggah.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
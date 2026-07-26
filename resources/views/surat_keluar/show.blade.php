@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Detail Surat Keluar</h4>
        <div>
            <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary">Kembali</a>
            
            @if($suratKeluar->file)
                <a href="{{ route('surat-keluar.download', $suratKeluar->id) }}" class="btn btn-success">
                    Download File Asli
                </a>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Atribut Surat</h5>
        </div>
        <div class="card-body">
            @php
                // Pengecekan aman jika seandainya surat tidak memiliki file
                $extension = $suratKeluar->file ? strtolower(pathinfo($suratKeluar->file, PATHINFO_EXTENSION)) : '';
                $filename = $suratKeluar->file ? basename($suratKeluar->file) : '';
            @endphp

            <!-- Menampilkan Gambar Kecil di Atas (Hanya jika gambar) -->
            @if($suratKeluar->file && in_array($extension, ['jpg', 'jpeg', 'png']))
                <div class="mb-4">
                    <label class="form-label fw-bold">Thumbnail File:</label><br>
                    <img src="{{ asset('storage/' . $suratKeluar->file) }}" alt="Thumbnail Surat" class="img-thumbnail" style="max-height: 150px;">
                </div>
            @endif

            <!-- Form Detail Atribut (Read-Only) -->
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">No Surat</label>
                    <input type="text" class="form-control" value="{{ $suratKeluar->no_surat }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Surat</label>
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($suratKeluar->tanggal_surat)->format('d-m-Y') }}" disabled>
                </div>
                <div class="col-md-6">
                    <!-- Untuk Surat Keluar, kita pakai "Tujuan" -->
                    <label class="form-label">Tujuan</label> 
                    <input type="text" class="form-control" value="{{ $suratKeluar->tujuan }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Perihal</label>
                    <input type="text" class="form-control" value="{{ $suratKeluar->perihal }}" disabled>
                </div>
            </div>
        </div>
    </div>

    <!-- Tampilan Preview File Penuh di Bawah -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Preview Dokumen</h5>
        </div>
        <div class="card-body text-center bg-light">
            @if($suratKeluar->file)
                @if($extension === 'pdf')
                    <!-- Menggunakan route previewRaw yang merender file PDF asli -->
                    <iframe src="{{ route('suratKeluar.previewRaw', $filename) }}" width="100%" height="700px" style="border: none;"></iframe>
                @elseif(in_array($extension, ['jpg', 'jpeg', 'png']))
                    <img src="{{ asset('storage/' . $suratKeluar->file) }}" alt="Preview Surat" class="img-fluid border" style="max-height: 700px;">
                @else
                    <div class="alert alert-warning mb-0">
                        Format file tidak didukung untuk preview. Silakan klik tombol Download di atas.
                    </div>
                @endif
            @else
                <div class="alert alert-secondary mb-0">
                    Tidak ada file yang dilampirkan pada surat ini.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
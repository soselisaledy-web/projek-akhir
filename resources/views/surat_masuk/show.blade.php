@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Detail Surat Masuk</h4>
        <div>
            <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('surat-masuk.download', $surat->id) }}" class="btn btn-success">
                Download File Asli
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Atribut Surat</h5>
        </div>
        <div class="card-body">
            @php
                $extension = strtolower(pathinfo($surat->file, PATHINFO_EXTENSION));
                $filename = basename($surat->file);
            @endphp

            <!-- Menampilkan Gambar Kecil di Atas (Hanya jika gambar) -->
            @if(in_array($extension, ['jpg', 'jpeg', 'png']))
                <div class="mb-4">
                    <label class="form-label fw-bold">Thumbnail File:</label><br>
                    <img src="{{ asset('storage/' . $surat->file) }}" alt="Thumbnail Surat" class="img-thumbnail" style="max-height: 150px;">
                </div>
            @endif

            <!-- Form Detail Atribut (Read-Only) -->
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">No Surat</label>
                    <input type="text" class="form-control" value="{{ $surat->no_surat }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Surat</label>
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pengirim</label>
                    <input type="text" class="form-control" value="{{ $surat->pengirim }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Perihal</label>
                    <input type="text" class="form-control" value="{{ $surat->perihal }}" disabled>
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
            @if($extension === 'pdf')
                <iframe src="{{ route('suratMasuk.preview', $filename) }}" width="100%" height="700px" style="border: none;"></iframe>
            @elseif(in_array($extension, ['jpg', 'jpeg', 'png']))
                <img src="{{ asset('storage/' . $surat->file) }}" alt="Preview Surat" class="img-fluid border" style="max-height: 700px;">
            @else
                <div class="alert alert-warning">
                    Format file tidak didukung untuk preview. Silakan klik tombol Download di atas.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
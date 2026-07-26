@extends('layouts.app')

@section('title', 'Preview Dokumen')

@section('content')
<div class="container-fluid py-3">
    <!-- Header: Judul dan Tombol -->
    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-white rounded shadow-sm">
        <h5 class="mb-0">Preview Surat: {{ $suratKeluar->no_surat }}</h5>
        <div>
            <!-- Tombol Tutup Tab (Opsional, pakai JS karena dibuka di tab baru) -->
            <button type="button" class="btn btn-secondary me-2" onclick="window.close()">Tutup Preview</button>
            
            <!-- Tombol Download -->
            <a href="{{ route('surat-keluar.download', $suratKeluar->id) }}" class="btn btn-success">
                ↓ Download File
            </a>
        </div>
    </div>

    <!-- Area Dokumen -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0 text-center bg-dark rounded">
            @php
                $extension = strtolower(pathinfo($suratKeluar->file, PATHINFO_EXTENSION));
                $fileUrl = asset('storage/' . $suratKeluar->file);
            @endphp

            @if($extension === 'pdf')
                <iframe src="{{ $fileUrl }}" width="100%" height="800px" style="border: none; border-radius: 5px;"></iframe>
            @elseif(in_array($extension, ['jpg', 'jpeg', 'png']))
                <img src="{{ $fileUrl }}" alt="Preview Surat" class="img-fluid m-3 rounded" style="max-height: 850px; object-fit: contain;">
            @else
                <div class="alert alert-warning m-4">
                    Format file tidak didukung untuk preview. Silakan unduh file untuk melihatnya.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
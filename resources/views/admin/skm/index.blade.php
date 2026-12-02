@extends('layouts.admin')

@section('title', 'Poster Infografis SKM')
@section('heading', 'Poster Infografis SKM')
@section('breadcrumb', 'Infografis SKM')

@section('content')
<div class="grid grid-2" style="grid-template-columns: 1fr 1.6fr; align-items: start;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-upload"></i> Upload Poster SKM</h2>
        </div>
        <form action="{{ route('admin.skm.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Keterangan / Periode Poster</label>
                <input type="text" name="title" class="form-input" placeholder="Contoh: Hasil SKM Semester II Tahun 2026">
            </div>
            <div class="form-group">
                <label class="form-label">File Gambar Poster (Rasio Portrait / A4) *</label>
                <input type="file" name="image" class="form-input" accept="image/*" required>
                <p class="form-hint">Format: JPG, PNG, WEBP. Maksimal 4MB. Disarankan rasio portrait (210x297).</p>
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Slide</label>
                <input type="number" name="sort_order" class="form-input" value="0" min="0">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                <i class="fa-solid fa-cloud-arrow-up"></i> Unggah Poster
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-images"></i> Daftar Poster Aktif di Beranda</h2>
        </div>
        @if($infographics->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-chart-pie"></i>
                <p>Belum ada poster SKM diunggah. Saat ini menampilkan gambar default.</p>
            </div>
        @else
            <div class="grid grid-3">
                @foreach($infographics as $item)
                    <div style="border:1px solid var(--line); border-radius:12px; overflow:hidden; background:#fff;">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="width:100%; aspect-ratio:210/297; object-fit:cover;">
                        <div style="padding:12px;">
                            <div style="font-size:13px; font-weight:600; margin-bottom:8px;">{{ $item->title }}</div>
                            <form action="{{ route('admin.skm.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus poster ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width:100%; justify-content:center;">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
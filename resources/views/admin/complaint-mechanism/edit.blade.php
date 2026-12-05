@extends('layouts.admin')

@section('title', 'Kelola Mekanisme Pengaduan')
@section('heading', 'Mekanisme Pengaduan')
@section('breadcrumb', 'Mekanisme Pengaduan')

@section('content')
<div class="grid grid-2" style="align-items: start;">
    {{-- KOLOM KIRI: FORM EDIT TEKS & UPLOAD PDF --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Edit Konten & Dokumen Mekanisme Pengaduan</span>
            </div>
            <a href="{{ route('complaint-mechanism') }}" target="_blank" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Lihat Halaman Publik</span>
            </a>
        </div>

        <form action="{{ route('admin.complaint-mechanism.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="title">Judul Seksi <span style="color: var(--danger);">*</span></label>
                <input type="text"
                       id="title"
                       name="title"
                       class="form-input"
                       value="{{ old('title', $mechanism->title) }}"
                       required>
            </div>

            <div class="form-group">
                <label class="form-label" for="subtitle">Subjudul Banner Atas</label>
                <input type="text"
                       id="subtitle"
                       name="subtitle"
                       class="form-input"
                       value="{{ old('subtitle', $mechanism->subtitle) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="lead_text">Kalimat Pengantar Utama <span style="color: var(--danger);">*</span></label>
                <input type="text"
                       id="lead_text"
                       name="lead_text"
                       class="form-input"
                       value="{{ old('lead_text', $mechanism->lead_text) }}"
                       required>
            </div>

            <div class="form-group">
                <label class="form-label" for="points">Poin-Poin Mekanisme Pengaduan <span style="color: var(--danger);">*</span></label>
                <textarea id="points"
                          name="points"
                          class="form-input"
                          style="min-height: 180px; line-height: 1.65;"
                          required>{{ old('points', $mechanism->points) }}</textarea>
                <div class="form-hint">
                    Tulis satu poin per baris (tekan Enter untuk membuat poin baru).
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Upload Dokumen PDF SOP Mekanisme Pengaduan</label>
                <label class="file-upload" for="pdf-file-input">
                    <input type="file"
                           id="pdf-file-input"
                           name="pdf_file"
                           accept="application/pdf">
                    <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i>
                    <p><span class="highlight">Klik untuk memilih file PDF</span> (Maksimal 15 MB)</p>
                    <p id="selected-pdf-name" style="margin-top: 4px; font-weight: 600; color: var(--primary-color);"></p>
                </label>
                <div class="form-hint">
                    File PDF yang diunggah akan langsung ditampilkan dalam PDF Viewer interaktif di halaman publik.
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 8px;">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
        </form>
    </div>

    {{-- KOLOM KANAN: PRATINJAU DOKUMEN PDF SAAT INI --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-regular fa-file-pdf"></i>
                <span>Pratinjau Dokumen PDF</span>
            </div>
            @if (!empty($mechanism->pdf_file))
                <a href="{{ asset('storage/' . ltrim($mechanism->pdf_file, '/')) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-up-right-from-square"></i>
                    <span>Buka PDF</span>
                </a>
            @endif
        </div>

        @if (!empty($mechanism->pdf_file))
            <div style="border: 1px solid var(--line); border-radius: var(--radius-sm); overflow: hidden;">
                <iframe src="{{ asset('storage/' . ltrim($mechanism->pdf_file, '/')) }}#toolbar=1&view=FitH"
                        style="width: 100%; height: 580px; border: none; display: block;">
                </iframe>
            </div>
        @else
            <div class="empty-state">
                <i class="fa-regular fa-file-pdf"></i>
                <p style="font-weight: 600; color: var(--ink); margin-bottom: 4px;">Belum Ada File PDF Diunggah</p>
                <p style="font-size: 12.5px;">Silakan unggah dokumen PDF SOP Mekanisme Pengaduan pada form di samping.</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('pdf-file-input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const label = document.getElementById('selected-pdf-name');
        if (label) label.textContent = 'File PDF dipilih: ' + file.name;
    });
</script>
@endsection
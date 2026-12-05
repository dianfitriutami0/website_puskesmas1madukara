@extends('layouts.admin')

@section('title', 'Kelola Alur Pengaduan')
@section('heading', 'Alur Pengaduan (Ukuran A4)')
@section('breadcrumb', 'Alur Pengaduan')

@section('content')
<div class="grid grid-2" style="align-items: start;">
    {{-- KOLOM KIRI: FORM UPLOAD & EDIT --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-diagram-project"></i>
                <span>Pengaturan Dokumen Alur Pengaduan</span>
            </div>
            <a href="{{ route('complaint-flow') }}" target="_blank" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Lihat Halaman Publik</span>
            </a>
        </div>

        <form action="{{ route('admin.complaint-flow.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="title">Judul Halaman <span style="color: var(--danger);">*</span></label>
                <input type="text"
                       id="title"
                       name="title"
                       class="form-input"
                       value="{{ old('title', $flow->title) }}"
                       placeholder="Contoh: Alur Pengaduan Masyarakat"
                       required>
            </div>

            <div class="form-group">
                <label class="form-label" for="subtitle">Subjudul / Keterangan Singkat</label>
                <input type="text"
                       id="subtitle"
                       name="subtitle"
                       class="form-input"
                       value="{{ old('subtitle', $flow->subtitle) }}"
                       placeholder="Keterangan singkat di bawah judul halaman...">
            </div>

            <div class="form-group">
                <label class="form-label">Upload Gambar Alur Pengaduan (Rasio Kertas A4)</label>
                <label class="file-upload" for="flow-image-input">
                    <input type="file"
                           id="flow-image-input"
                           name="image"
                           accept="image/png,image/jpeg,image/webp">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <p><span class="highlight">Klik untuk memilih file gambar</span> (JPG, PNG, WEBP)</p>
                    <p id="selected-file-name" style="margin-top: 4px; font-weight: 600; color: var(--primary-color);"></p>
                </label>
                <div class="form-hint">
                    Maksimal ukuran file 5 MB. Gunakan gambar berorientasi potret ukuran standar kertas A4 (210 × 297 mm atau 2480 × 3508 px) agar pas tanpa terpotong.
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Catatan / Penjelasan Tambahan (Opsional)</label>
                <textarea id="description"
                          name="description"
                          class="form-input"
                          placeholder="Tuliskan penjelasan tambahan di bawah dokumen A4 jika diperlukan...">{{ old('description', $flow->description) }}</textarea>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

    {{-- KOLOM KANAN: PRATINJAU KERTAS UKURAN A4 --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-regular fa-file-image"></i>
                <span>Pratinjau Kertas A4 (210 × 297 mm)</span>
            </div>
            <span class="badge badge-primary">Potret A4</span>
        </div>

        <div style="background: var(--bg-light); padding: 20px; border-radius: var(--radius-sm); border: 1px solid var(--line); display: flex; justify-content: center;">
            <div style="width: 100%; max-width: 360px; aspect-ratio: 210 / 297; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
                @if (!empty($flow->image))
                    <img id="flow-preview-img"
                         src="{{ asset('storage/' . ltrim($flow->image, '/')) }}"
                         alt="Pratinjau Alur Pengaduan"
                         style="width: 100%; height: 100%; object-fit: contain;">
                @else
                    <img id="flow-preview-img"
                         src=""
                         alt="Pratinjau Alur Pengaduan"
                         style="display: none; width: 100%; height: 100%; object-fit: contain;">
                    <div id="flow-preview-empty" class="empty-state" style="padding: 24px;">
                        <i class="fa-regular fa-file-lines"></i>
                        <p style="font-weight: 600; color: var(--ink); margin-bottom: 4px;">Belum Ada Gambar A4</p>
                        <p style="font-size: 12px;">Silakan unggah poster/bagan alur pengaduan pada formulir di samping.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('flow-image-input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;

        const nameLabel = document.getElementById('selected-file-name');
        if (nameLabel) nameLabel.textContent = 'File dipilih: ' + file.name;

        const img = document.getElementById('flow-preview-img');
        const empty = document.getElementById('flow-preview-empty');
        img.src = URL.createObjectURL(file);
        img.style.display = 'block';
        if (empty) empty.style.display = 'none';
    });
</script>
@endsection
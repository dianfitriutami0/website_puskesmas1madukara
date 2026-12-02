@extends('layouts.admin')

@section('title', 'Mutu Pelayanan')
@section('heading', 'Mutu Pelayanan')
@section('breadcrumb', 'Mutu Pelayanan')

@php
    $rawImg = $settings['mutu_pelayanan_image']
        ?? ($quality->image ?? $quality->gambar ?? null);

    $previewImg = !empty($rawImg)
        ? asset('storage/' . ltrim($rawImg, '/'))
        : asset('images/sertifikat-akreditasi-madukara1.jpg');

    $description = $settings['mutu_pelayanan_desc']
        ?? ($quality->description ?? 'UPTD PUSKESMAS MADUKARA 1 MENDAPAT PENGAKUAN SEBAGAI FASILITAS PELAYANAN KESEHATAN YANG TELAH MEMENUHI STANDAR AKREDITASI PARIPURNA');

    $caption = $settings['mutu_pelayanan_caption']
        ?? ($quality->caption ?? 'Sertifikat Akreditasi Paripurna UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara');
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-medal"></i> Pengaturan Mutu Pelayanan &amp; Sertifikat Akreditasi</h2>
    </div>

    <form action="{{ route('admin.service-qualities.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-2" style="align-items: start; gap: 24px;">
            <div>
                <div class="form-group">
                    <label class="form-label">Teks Keterangan Mutu Pelayanan *</label>
                    <textarea name="description" class="form-input" rows="3" required>{{ old('description', $description) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Unggah Gambar Sertifikat Akreditasi (Rasio Disarankan 7 : 5)</label>
                    <input type="file" name="image" id="mutu-file-input" class="form-input" accept="image/jpeg,image/png,image/webp">
                    <small style="color: #64748b; display: block; margin-top: 6px;">
                        Format: JPG, PNG, atau WEBP (Maksimal 5 MB). Kosongkan jika tidak ingin mengganti gambar saat ini.
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan / Caption di Bawah Sertifikat</label>
                    <input type="text" name="caption" class="form-input" value="{{ old('caption', $caption) }}">
                </div>

                <div style="margin-top: 18px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan Mutu Pelayanan
                    </button>
                </div>
            </div>

            <div>
                <label class="form-label">Pratinjau Sertifikat Saat Ini (Rasio 7 : 5)</label>
                <div style="aspect-ratio: 7 / 5; border-radius: 14px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); background: #fff;">
                    <img id="mutu-preview-img" src="{{ $previewImg }}" alt="Pratinjau Sertifikat Akreditasi" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('mutu-file-input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('mutu-preview-img').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
@extends('layouts.admin')

@section('title', 'Maklumat Pelayanan')
@section('heading', 'Maklumat Pelayanan')
@section('breadcrumb', 'Maklumat Pelayanan')

@php
    $rawImg = $settings['maklumat_pelayanan_image']
        ?? ($charter->image ?? $charter->gambar ?? null);

    $previewImg = !empty($rawImg)
        ? asset('storage/' . ltrim($rawImg, '/'))
        : asset('images/maklumat-pelayanan-madukara1.jpg');

    $caption = $settings['maklumat_pelayanan_caption']
        ?? ($charter->caption ?? 'Maklumat Pelayanan UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara');
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-award"></i> Pengaturan Gambar Maklumat Pelayanan</h2>
    </div>

    <form action="{{ route('admin.service-charters.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-2" style="align-items: start; gap: 24px;">
            <div>
                <div class="form-group">
                    <label class="form-label">Unggah Gambar Maklumat Pelayanan (Rasio Disarankan 4 : 5)</label>
                    <input type="file" name="image" id="maklumat-file-input" class="form-input" accept="image/jpeg,image/png,image/webp">
                    <small style="color: #64748b; display: block; margin-top: 6px;">
                        Format: JPG, PNG, atau WEBP (Maksimal 5 MB). Kosongkan jika tidak ingin mengganti gambar saat ini.
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan / Caption Gambar</label>
                    <input type="text" name="caption" class="form-input" value="{{ old('caption', $caption) }}" placeholder="Maklumat Pelayanan UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara">
                </div>

                <div style="margin-top: 18px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan Maklumat Pelayanan
                    </button>
                </div>
            </div>

            <div>
                <label class="form-label">Pratinjau Gambar Saat Ini (Rasio 4 : 5)</label>
                <div style="max-width: 340px; aspect-ratio: 4 / 5; border-radius: 14px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); background: #fff;">
                    <img id="maklumat-preview-img" src="{{ $previewImg }}" alt="Pratinjau Maklumat Pelayanan" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('maklumat-file-input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('maklumat-preview-img').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
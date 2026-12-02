@extends('layouts.admin')

@section('title', 'Standar Layanan')
@section('heading', 'Standar Layanan')
@section('breadcrumb', 'Standar Layanan')

@php
    $coverPreview = !empty($cover['image'])
        ? asset('storage/' . ltrim($cover['image'], '/'))
        : asset('images/standar-pelayanan-publik-cover.png');
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-medical"></i> Pengaturan Poster Standar Layanan (Ukuran A4)</h2>
    </div>

    <form action="{{ route('admin.service-standards.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- SAMPUL UTAMA: STANDAR PELAYANAN PUBLIK (TIDAK MASUK DROPDOWN) --}}
        <div style="border: 2px solid #a7f3d0; border-radius: 16px; padding: 22px; background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%); margin-bottom: 28px;">
            <div style="display: inline-block; background: #047857; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 999px; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 12px;">
                Poster Utama (Tampil Sebelum Pelayanan Pendaftaran)
            </div>

            <div class="grid grid-2" style="align-items: start; gap: 22px;">
                <div>
                    <div class="form-group">
                        <label class="form-label">Judul Poster Utama *</label>
                        <input type="text" name="cover[title]" class="form-input" value="{{ old('cover.title', $cover['title']) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Keterangan Singkat</label>
                        <textarea name="cover[description]" class="form-input" rows="2">{{ old('cover.description', $cover['description']) }}</textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Unggah Poster Sampul Ukuran A4 (JPG / PNG / WEBP, Maks 6 MB)</label>
                        <input type="file"
                               name="cover[image]"
                               class="form-input std-file-input"
                               data-preview="preview-cover"
                               accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div>
                    <label class="form-label">Pratinjau Poster Sampul A4</label>
                    <div style="max-width: 220px; aspect-ratio: 210 / 297; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; background: #ffffff; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);">
                        <img id="preview-cover"
                             src="{{ $coverPreview }}"
                             alt="Pratinjau Poster Sampul"
                             style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    </div>
                </div>
            </div>
        </div>

        {{-- 9 UNIT STANDAR LAYANAN (MASUK KE DROPDOWN) --}}
        <div style="display: flex; flex-direction: column; gap: 22px;">
            @foreach ($standards as $idx => $std)
                @php
                    $previewUrl = !empty($std['image'])
                        ? asset('storage/' . ltrim($std['image'], '/'))
                        : null;
                @endphp

                <div style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; background: #f8fafc;">
                    <input type="hidden" name="items[{{ $idx }}][slug]" value="{{ $std['slug'] }}">

                    <div class="grid grid-2" style="align-items: start; gap: 22px;">
                        <div>
                            <div style="font-weight: 700; font-size: 15px; color: #047857; margin-bottom: 12px;">
                                {{ $idx + 1 }}. {{ $std['nama'] }}
                            </div>

                            <div class="form-group">
                                <label class="form-label">Judul Standar Layanan</label>
                                <input type="text" name="items[{{ $idx }}][nama]" class="form-input" value="{{ old("items.$idx.nama", $std['nama']) }}" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Keterangan Singkat</label>
                                <textarea name="items[{{ $idx }}][description]" class="form-input" rows="2">{{ old("items.$idx.description", $std['description']) }}</textarea>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Unggah Poster Ukuran A4 (JPG / PNG / WEBP, Maks 6 MB)</label>
                                <input type="file"
                                       name="items[{{ $idx }}][image]"
                                       class="form-input std-file-input"
                                       data-preview="preview-std-{{ $idx }}"
                                       accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>

                        <div>
                            <label class="form-label">Pratinjau Poster A4</label>
                            <div style="max-width: 210px; aspect-ratio: 210 / 297; border-radius: 10px; overflow: hidden; border: 1px solid #cbd5e1; background: #ffffff; display: flex; align-items: center; justify-content: center;">
                                <img id="preview-std-{{ $idx }}"
                                     src="{{ $previewUrl ?? '' }}"
                                     alt="Pratinjau {{ $std['nama'] }}"
                                     style="width: 100%; height: 100%; object-fit: cover; {{ $previewUrl ? '' : 'display:none;' }}">
                                @if (!$previewUrl)
                                    <span id="empty-std-{{ $idx }}" style="font-size: 12px; color: #94a3b8; padding: 12px; text-align: center;">
                                        Belum ada poster A4
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Simpan Semua Standar Layanan
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.std-file-input').forEach(input => {
        input.addEventListener('change', function (e) {
            const file = e.target.files?.[0];
            if (!file) return;
            const targetId = this.getAttribute('data-preview');
            const imgEl = document.getElementById(targetId);
            const emptyEl = document.getElementById(targetId.replace('preview-', 'empty-'));
            const reader = new FileReader();
            reader.onload = function (ev) {
                if (imgEl) {
                    imgEl.src = ev.target.result;
                    imgEl.style.display = 'block';
                }
                if (emptyEl) emptyEl.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection
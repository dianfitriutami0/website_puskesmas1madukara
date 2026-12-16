@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi')
@section('heading', 'Struktur Organisasi Puskesmas')
@section('breadcrumb', 'Profil / Struktur Organisasi')

@php
    $previewStruktur = !empty($settings['struktur_organisasi_image'])
        ? asset('storage/' . $settings['struktur_organisasi_image'])
        : asset('images/struktur-organisasi-madukara1.jpg');
@endphp

@section('content')
<form action="{{ route('admin.profiles.struktur.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-sitemap"></i> Struktur Organisasi (Rasio 4 : 5)</h2>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Judul Halaman Struktur Organisasi</label>
                <input type="text" name="struktur_title" class="form-input"
                       value="{{ old('struktur_title', $settings['struktur_title'] ?? 'STRUKTUR ORGANISASI UPTD PUSKESMAS MADUKARA 1') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Teks Pembuka Bagan</label>
                <input type="text" name="struktur_intro" class="form-input"
                       value="{{ old('struktur_intro', $settings['struktur_intro'] ?? 'Berikut ini adalah Struktur Organisasi Puskesmas Madukara 1 :') }}">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Jabatan Pimpinan Tertinggi</label>
                <input type="text" name="struktur_kepala_jabatan" class="form-input"
                       value="{{ old('struktur_kepala_jabatan', $settings['struktur_kepala_jabatan'] ?? 'Kepala UPTD Puskesmas') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Nama Kepala UPTD Puskesmas</label>
                <input type="text" name="struktur_kepala_nama" class="form-input"
                       value="{{ old('struktur_kepala_nama', $settings['struktur_kepala_nama'] ?? 'drg. Erna Sri Rejeki') }}">
            </div>
        </div>

        <div class="grid grid-2" style="align-items: start; margin-top: 8px; padding-top: 14px; border-top: 1px dashed var(--line);">
            <div>
                <div class="form-group">
                    <label class="form-label">Upload Gambar Struktur Organisasi (Rasio 4 : 5)</label>
                    <input type="file" name="struktur_organisasi_image" class="form-input" accept="image/*">
                    <p class="form-hint">Format: JPG, PNG, WEBP (Maks. 5MB). Disarankan rasio <strong>4 : 5</strong> (potret).</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan Bawah Gambar</label>
                    <input type="text" name="struktur_caption" class="form-input"
                           value="{{ old('struktur_caption', $settings['struktur_caption'] ?? 'Bagan Struktur Organisasi UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara') }}">
                </div>
            </div>
            <div>
                <label class="form-label">Pratinjau Bagan Struktur Saat Ini (4 : 5)</label>
                <div style="width: 240px; max-width: 100%; aspect-ratio: 4 / 5; border-radius: 12px; overflow: hidden; border: 1px solid var(--line); background: #fff;">
                    <img src="{{ $previewStruktur }}" alt="Pratinjau Struktur Organisasi" style="width:100%; height:100%; object-fit:contain; background:#fff;">
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end;">
        <button type="submit" class="btn btn-primary" style="padding: 14px 32px; font-size: 14px;">
            <i class="fa-solid fa-save"></i> Simpan Struktur Organisasi
        </button>
    </div>
</form>
@endsection
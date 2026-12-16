@extends('layouts.admin')

@section('title', 'Edit Visi, Misi & Motto')
@section('heading', 'Visi, Misi & Motto Puskesmas')
@section('breadcrumb', 'Profil / Visi, Misi & Motto')

@php
    $defaultMission = "1. MENINGKATKAN DERAJAT KESEHATAN MASYARAKAT\n2. MENINGKATKAN KUALITAS PELAYANAN PUBLIK";

    $previewVisiMisi = !empty($settings['visi_misi_image'])
        ? asset('storage/' . $settings['visi_misi_image'])
        : asset('images/visi-misi-madukara1.jpg');
@endphp

@section('content')
<form action="{{ route('admin.profiles.visi-misi.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-bullseye"></i> Visi, Misi &amp; Motto</h2>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Judul Halaman Visi Misi</label>
                <input type="text" name="visi_misi_title" class="form-input"
                       value="{{ old('visi_misi_title', $settings['visi_misi_title'] ?? 'VISI, MISI DAN MOTTO UPTD PUSKESMAS MADUKARA 1') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Subjudul Hero Banner</label>
                <input type="text" name="visi_misi_subtitle" class="form-input"
                       value="{{ old('visi_misi_subtitle', $settings['visi_misi_subtitle'] ?? 'Komitmen arah tujuan dan nilai dasar pelayanan UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara.') }}">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">VISI *</label>
                <textarea name="vision" class="form-input" rows="3" required>{{ old('vision', $settings['vision'] ?? $profile->vision ?? 'TERWUJUDNYA MADUKARA SEHAT DAN MANDIRI') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">MOTTO *</label>
                <textarea name="motto" class="form-input" rows="3" required>{{ old('motto', $settings['motto'] ?? $profile->motto ?? 'SATU TEKAD BERIKAN PELAYANAN TERBAIK') }}</textarea>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">MISI (Pisahkan tiap poin misi dengan baris baru / Enter) *</label>
            <textarea name="mission" class="form-input" rows="4" required>{{ old('mission', $settings['mission'] ?? $profile->mission ?? $defaultMission) }}</textarea>
        </div>

        <div class="grid grid-2" style="align-items: start; margin-top: 12px; padding-top: 16px; border-top: 1px dashed var(--line);">
            <div>
                <div class="form-group">
                    <label class="form-label">Upload Poster Visi, Misi, Tata Nilai &amp; Motto</label>
                    <input type="file" name="visi_misi_image" class="form-input" accept="image/*">
                    <p class="form-hint">Format: JPG, PNG, WEBP (Maks. 5MB).</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan Poster</label>
                    <input type="text" name="visi_misi_caption" class="form-input"
                           value="{{ old('visi_misi_caption', $settings['visi_misi_caption'] ?? 'Poster Visi, Misi, Tata Nilai dan Motto UPTD Puskesmas Madukara 1') }}">
                </div>
            </div>
            <div>
                <label class="form-label">Pratinjau Poster Saat Ini</label>
                <div style="width: 220px; aspect-ratio: 3 / 4.2; border-radius: 12px; overflow: hidden; border: 1px solid var(--line); background: #fff;">
                    <img src="{{ $previewVisiMisi }}" alt="Pratinjau Poster Visi Misi" style="width:100%; height:100%; object-fit:contain; background:#fff;">
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end;">
        <button type="submit" class="btn btn-primary" style="padding: 14px 32px; font-size: 14px;">
            <i class="fa-solid fa-save"></i> Simpan Visi, Misi &amp; Motto
        </button>
    </div>
</form>
@endsection
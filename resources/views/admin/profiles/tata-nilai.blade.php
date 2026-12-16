@extends('layouts.admin')

@section('title', 'Edit Tata Nilai')
@section('heading', 'Tata Nilai Puskesmas')
@section('breadcrumb', 'Profil / Tata Nilai')

@php
    $defaultValues  = "TELITI: Bahwa setiap petugas Puskesmas cermat, memperhatikan detail dan berhati-hati dalam melaksanakan tugas\nORIENTASI PELANGGAN: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memperhatikan kebutuhan pelanggan sehingga memuaskan pelanggan\nPROFESIONAL: Bahwa setiap petugas Puskesmas menguasai ilmu pada bidangnya dan bekerja sesuai standar\nSANTUN: Bahwa setiap petugas Puskesmas halus dan baik budi bahasa serta tingkah laku (Minimal memberikan salam, senyum dan sapa)\nMANTAP: Bahwa setiap petugas Puskesmas memiliki keteguhan hati dalam memberikan pelayanan\nAMAN: Bahwa setiap petugas Puskesmas aman dan terlindungi dalam memberikan pelayanan, aman dan terlindungi dari bahaya dan resiko\nRAPIH: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memiliki pembiasaan resik/rawat terhadap alat dan daerah kerja sehingga terjaga dalam kondisi yang baik\nTERENCANA: Bahwa setiap petugas Puskesmas dalam melaksanakan kegiatan dilakukan dengan perencanaan yang baik";
@endphp

@section('content')
<form action="{{ route('admin.profiles.tata-nilai.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-gem"></i> Tata Nilai — TOP SMART</h2>
        </div>

        <div class="form-group">
            <label class="form-label">TATA NILAI — TOP SMART (Format: NAMA NILAI: Deskripsi per baris) *</label>
            <textarea name="values" class="form-input" rows="12" required>{{ old('values', $settings['values'] ?? $profile->values ?? $defaultValues) }}</textarea>
            <p class="form-hint">Gunakan format <code>NAMA NILAI: Keterangan</code> pada setiap baris agar otomatis tampil menjadi kartu Tata Nilai interaktif.</p>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end;">
        <button type="submit" class="btn btn-primary" style="padding: 14px 32px; font-size: 14px;">
            <i class="fa-solid fa-save"></i> Simpan Tata Nilai
        </button>
    </div>
</form>
@endsection
@extends('layouts.admin')

@section('title', '3 Tombol Beranda')
@section('heading', '3 Tombol Akses Cepat (Di Bawah Carousel)')
@section('breadcrumb', 'Beranda / 3 Tombol')

@section('content')
<form action="{{ route('admin.quick-buttons.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-bolt"></i> Pengaturan 3 Tombol Akses Cepat</h2>
        </div>
        <div class="grid grid-3">
            <div>
                <h4 style="margin-bottom:12px; color:var(--primary-color);">Tombol 1 (Pendaftaran Online)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa1_badge" class="form-input" value="{{ $settings['qa1_badge'] ?? 'Antrean Digital' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa1_title" class="form-input" value="{{ $settings['qa1_title'] ?? 'Pendaftaran Online' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa1_desc" class="form-input" value="{{ $settings['qa1_desc'] ?? 'Ambil nomor antrean poli dari rumah via aplikasi Mobile JKN.' }}"></div>
                <div class="form-group">
    <label class="form-label">Link Tujuan</label>
    <input type="text" name="qa1_url" class="form-input" placeholder="Kosongkan jika belum ada link" value="{{ $settings['qa1_url'] ?? '' }}">
</div>
            </div>
            <div>
                <h4 style="margin-bottom:12px; color:#2563eb;">Tombol 2 (Jadwal Klaster)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa2_badge" class="form-input" value="{{ $settings['qa2_badge'] ?? 'Integrasi Layanan Primer' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa2_title" class="form-input" value="{{ $settings['qa2_title'] ?? 'Jadwal Pelayanan Klaster' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa2_desc" class="form-input" value="{{ $settings['qa2_desc'] ?? 'Cek jadwal poli dan pelayanan kesehatan sesuai klaster.' }}"></div>
                <div class="form-group"><label class="form-label">Link Tujuan</label><input type="text" name="qa2_url" class="form-input" value="{{ $settings['qa2_url'] ?? '#jam-pelayanan' }}"></div>
            </div>
            <div>
                <h4 style="margin-bottom:12px; color:#dc2626;">Tombol 3 (Gawat Darurat)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa3_badge" class="form-input" value="{{ $settings['qa3_badge'] ?? 'Siaga 24 Jam' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa3_title" class="form-input" value="{{ $settings['qa3_title'] ?? 'Layanan Gawat Darurat' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa3_desc" class="form-input" value="{{ $settings['qa3_desc'] ?? 'Unit Gawat Darurat, Persalinan & Ambulans siap 24 Jam.' }}"></div>
                <div class="form-group"><label class="form-label">Link Tujuan</label><input type="text" name="qa3_url" class="form-input" value="{{ $settings['qa3_url'] ?? '#kontak' }}"></div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end;">
        <button type="submit" class="btn btn-primary" style="padding:14px 32px; font-size:14px;">
            <i class="fa-solid fa-save"></i> Simpan 3 Tombol Beranda
        </button>
    </div>
</form>
@endsection
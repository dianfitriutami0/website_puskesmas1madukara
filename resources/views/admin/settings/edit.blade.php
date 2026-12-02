@extends('layouts.admin')

@section('title', 'Pengaturan Beranda, Kontak & Link')
@section('heading', 'Pengaturan Beranda, Kontak & Tautan')
@section('breadcrumb', 'Pengaturan Beranda')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- 1. Tautan Survei & Pengaduan (Bagian Bawah Beranda) --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-bullhorn"></i> Tautan Survei Kepuasan &amp; Pengaduan (3 Kolom Bawah)</h2>
        </div>
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">URL SP4N LAPOR!</label>
                <input type="url" name="span_lapor_url" class="form-input" value="{{ $settings['span_lapor_url'] ?? 'https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link Google Form Survei Kepuasan Masyarakat (SKM)</label>
                <input type="url" name="skm_form_url" class="form-input" value="{{ $settings['skm_form_url'] ?? '' }}" placeholder="https://forms.gle/...">
            </div>
            <div class="form-group">
                <label class="form-label">Judul Tombol SKM</label>
                <input type="text" name="skm_btn_title" class="form-input" value="{{ $settings['skm_btn_title'] ?? 'Survey Kepuasan Masyarakat' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Subjudul Tombol SKM (Periode Bulan)</label>
                <input type="text" name="skm_btn_sub" class="form-input" value="{{ $settings['skm_btn_sub'] ?? 'Bulan November • Isi Sekarang' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link Form Pengaduan &amp; Saran</label>
                <input type="url" name="aduan_form_url" class="form-input" value="{{ $settings['aduan_form_url'] ?? '' }}" placeholder="https://forms.gle/...">
            </div>
            <div class="form-group">
                <label class="form-label">Link Form / Kanal Lapor Korupsi (WBS)</label>
                <input type="url" name="wbs_form_url" class="form-input" value="{{ $settings['wbs_form_url'] ?? 'https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara' }}">
            </div>
        </div>
    </div>

    {{-- 2. Kartu Akses Cepat (3 Kartu di Bawah Slider) --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-bolt"></i> 3 Kartu Akses Cepat (Bawah Slider Utama)</h2>
        </div>
        <div class="grid grid-3">
            <div>
                <h4 style="margin-bottom:12px; color:var(--primary-color);">Kartu 1 (Pendaftaran Online)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa1_badge" class="form-input" value="{{ $settings['qa1_badge'] ?? 'Antrean Digital' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa1_title" class="form-input" value="{{ $settings['qa1_title'] ?? 'Pendaftaran Online' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa1_desc" class="form-input" value="{{ $settings['qa1_desc'] ?? 'Ambil nomor antrean poli dari rumah via aplikasi Mobile JKN.' }}"></div>
                <div class="form-group"><label class="form-label">Link Tujuan</label><input type="text" name="qa1_url" class="form-input" value="{{ $settings['qa1_url'] ?? '#panduan-jkn' }}"></div>
            </div>
            <div>
                <h4 style="margin-bottom:12px; color:#2563eb;">Kartu 2 (Jadwal Klaster)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa2_badge" class="form-input" value="{{ $settings['qa2_badge'] ?? 'Integrasi Layanan Primer' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa2_title" class="form-input" value="{{ $settings['qa2_title'] ?? 'Jadwal Pelayanan Klaster' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa2_desc" class="form-input" value="{{ $settings['qa2_desc'] ?? 'Cek jadwal poli dan pelayanan kesehatan sesuai klaster.' }}"></div>
                <div class="form-group"><label class="form-label">Link Tujuan</label><input type="text" name="qa2_url" class="form-input" value="{{ $settings['qa2_url'] ?? '#jam-pelayanan' }}"></div>
            </div>
            <div>
                <h4 style="margin-bottom:12px; color:#dc2626;">Kartu 3 (Gawat Darurat)</h4>
                <div class="form-group"><label class="form-label">Badge</label><input type="text" name="qa3_badge" class="form-input" value="{{ $settings['qa3_badge'] ?? 'Siaga 24 Jam' }}"></div>
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="qa3_title" class="form-input" value="{{ $settings['qa3_title'] ?? 'Layanan Gawat Darurat' }}"></div>
                <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="qa3_desc" class="form-input" value="{{ $settings['qa3_desc'] ?? 'Unit Gawat Darurat, Persalinan & Ambulans siap 24 Jam.' }}"></div>
                <div class="form-group"><label class="form-label">Link Tujuan</label><input type="text" name="qa3_url" class="form-input" value="{{ $settings['qa3_url'] ?? '#kontak' }}"></div>
            </div>
        </div>
    </div>

    {{-- 3. Identitas, Kontak, Sosial Media & Peta --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-address-book"></i> Kontak, Sosial Media &amp; Peta Lokasi</h2>
        </div>
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Nama Puskesmas</label>
                <input type="text" name="puskesmas_name" class="form-input" value="{{ $settings['puskesmas_name'] ?? 'Puskesmas Madukara 1' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-input" value="{{ $settings['phone'] ?? '(0286) 5986981' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Email Resmi</label>
                <input type="email" name="email" class="form-input" value="{{ $settings['email'] ?? 'puskesmas.madukara1@gmail.com' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link WhatsApp (contoh: https://wa.me/6281396916426)</label>
                <input type="url" name="whatsapp" class="form-input" value="{{ $settings['whatsapp'] ?? 'https://wa.me/6281396916426' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Teks Nomor WhatsApp di Footer</label>
                <input type="text" name="whatsapp_display" class="form-input" value="{{ $settings['whatsapp_display'] ?? '+62 813-9691-6426' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link Instagram</label>
                <input type="url" name="instagram_url" class="form-input" value="{{ $settings['instagram_url'] ?? 'https://instagram.com/puskesmadukara1' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link Channel YouTube</label>
                <input type="url" name="youtube_url" class="form-input" value="{{ $settings['youtube_url'] ?? 'https://youtube.com/@puskesmadukara1chanel740' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link TikTok</label>
                <input type="url" name="tiktok_url" class="form-input" value="{{ $settings['tiktok_url'] ?? 'https://tiktok.com/@puskesmasmadukara1' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Link Facebook</label>
                <input type="url" name="facebook_url" class="form-input" value="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=100090966219896' }}">
            </div>
            <div class="form-group">
                <label class="form-label">URL Embed Google Maps (src dari iframe)</label>
                <input type="url" name="maps_embed_url" class="form-input" value="{{ $settings['maps_embed_url'] ?? config('puskesmas.maps_embed_url') }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="address" class="form-input" rows="2">{{ $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482' }}</textarea>
        </div>
    </div>

    {{-- 4. Upload Logo Instansi --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-image"></i> Upload Logo Instansi (Header &amp; Footer)</h2>
        </div>
        <div class="grid grid-4">
            <div class="form-group">
                <label class="form-label">Logo Puskesmas</label>
                <input type="file" name="logo_puskesmas" class="form-input" accept="image/*">
                @if(!empty($settings['logo_puskesmas']))
                    <img src="{{ asset('storage/' . $settings['logo_puskesmas']) }}" class="thumb" style="margin-top:8px;">
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Logo Kemenkes</label>
                <input type="file" name="logo_kemenkes" class="form-input" accept="image/*">
                @if(!empty($settings['logo_kemenkes']))
                    <img src="{{ asset('storage/' . $settings['logo_kemenkes']) }}" class="thumb" style="margin-top:8px;">
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Logo Kab. Banjarnegara</label>
                <input type="file" name="logo_kabupaten" class="form-input" accept="image/*">
                @if(!empty($settings['logo_kabupaten']))
                    <img src="{{ asset('storage/' . $settings['logo_kabupaten']) }}" class="thumb" style="margin-top:8px;">
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Logo SP4N LAPOR!</label>
                <input type="file" name="logo_span_lapor" class="form-input" accept="image/*">
                @if(!empty($settings['logo_span_lapor']))
                    <img src="{{ asset('storage/' . $settings['logo_span_lapor']) }}" class="thumb" style="margin-top:8px;">
                @endif
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end;">
        <button type="submit" class="btn btn-primary" style="padding:14px 32px; font-size:14px;">
            <i class="fa-solid fa-save"></i> Simpan Semua Pengaturan
        </button>
    </div>
</form>
@endsection
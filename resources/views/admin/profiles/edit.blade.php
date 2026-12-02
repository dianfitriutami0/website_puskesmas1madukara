@extends('layouts.admin')

@section('title', 'Edit Profil Puskesmas')
@section('heading', 'Profil & Visi Misi Puskesmas')
@section('breadcrumb', 'Profil Puskesmas')

@php
    $defaultDesa = "Desa Madukara\nDesa Pekauman\nDesa Penawangan\nDesa Limbangan\nDesa Talunamba\nDesa Clapar\nDesa Pagelak\nDesa Kutayasa\nDesa Gununggiana\nDesa Pakelen\nDesa Karanganyar";

    $defaultMission = "1. MENINGKATKAN DERAJAT KESEHATAN MASYARAKAT\n2. MENINGKATKAN KUALITAS PELAYANAN PUBLIK";

    $defaultValues  = "TELITI: Bahwa setiap petugas Puskesmas cermat, memperhatikan detail dan berhati-hati dalam melaksanakan tugas\nORIENTASI PELANGGAN: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memperhatikan kebutuhan pelanggan sehingga memuaskan pelanggan\nPROFESIONAL: Bahwa setiap petugas Puskesmas menguasai ilmu pada bidangnya dan bekerja sesuai standar\nSANTUN: Bahwa setiap petugas Puskesmas halus dan baik budi bahasa serta tingkah laku (Minimal memberikan salam, senyum dan sapa)\nMANTAP: Bahwa setiap petugas Puskesmas memiliki keteguhan hati dalam memberikan pelayanan\nAMAN: Bahwa setiap petugas Puskesmas aman dan terlindungi dalam memberikan pelayanan, aman dan terlindungi dari bahaya dan resiko\nRAPIH: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memiliki pembiasaan resik/rawat terhadap alat dan daerah kerja sehingga terjaga dalam kondisi yang baik\nTERENCANA: Bahwa setiap petugas Puskesmas dalam melaksanakan kegiatan dilakukan dengan perencanaan yang baik";

    $previewPeta = !empty($settings['peta_wilayah_image'])
        ? asset('storage/' . $settings['peta_wilayah_image'])
        : asset('images/peta-wilayah-madukara1.jpg');

    $previewVisiMisi = !empty($settings['visi_misi_image'])
        ? asset('storage/' . $settings['visi_misi_image'])
        : asset('images/visi-misi-madukara1.jpg');

    $previewStruktur = !empty($settings['struktur_organisasi_image'])
        ? asset('storage/' . $settings['struktur_organisasi_image'])
        : asset('images/struktur-organisasi-madukara1.jpg');
@endphp

@section('content')
<form action="{{ route('admin.profiles.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- 1. Header & Narasi Utama Profil --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-hospital"></i> Gambaran Umum Profil Puskesmas</h2>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Judul Halaman Profil *</label>
                <input type="text" name="profil_title" class="form-input"
                       value="{{ old('profil_title', $settings['profil_title'] ?? 'PROFIL UPTD PUSKESMAS MADUKARA 1') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Subjudul Hero Banner</label>
                <input type="text" name="profil_subtitle" class="form-input"
                       value="{{ old('profil_subtitle', $settings['profil_subtitle'] ?? 'Puskesmas Rawat Inap & Mampu PONED yang melayani masyarakat di wilayah Kecamatan Madukara, Kabupaten Banjarnegara.') }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Paragraf 1 (Lokasi & Jarak dari Pusat Kota) *</label>
            <textarea name="profil_p1" class="form-input" rows="3" required>{{ old('profil_p1', $settings['profil_p1'] ?? 'UPTD Puskesmas Madukara 1 merupakan satu dari dua puskesmas di wilayah kecamatan Madukara, yang merupakan salah satu kecamatan di Kabupaten/Kota Banjarnegara, yang terletak di sebelah Timur pusat kota yang berjarak 10 KM dengan jarak tempuh ± 15 menit menggunakan kendaraan roda empat.') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Paragraf 2 (Penetapan Rawat Inap, PONED & Izin Operasional) *</label>
            <textarea name="profil_p2" class="form-input" rows="3" required>{{ old('profil_p2', $settings['profil_p2'] ?? 'UPTD Puskesmas Madukara 1 ditetapkan menjadi Puskesmas Rawat Inap yang berdasar Surat Keputusan Bupati/Walikota Banjarnegara Nomor 440/365 tahun 2020 tentang penetapan Puskesmas menjadi Puskesmas perawatan dan Puskesmas mampu menyelenggarakan PONED berdasarkan Surat Keputusan Bupati/Walikota Banjarnegara Nomor 188/8443/Tahun 2019 dengan ijin operasional Puskesmas Nomor 503/25/NakerPMTSP/2023.') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Paragraf 3 (Letak Geografis & Koordinat) *</label>
            <textarea name="profil_p3" class="form-input" rows="2" required>{{ old('profil_p3', $settings['profil_p3'] ?? 'Secara geografis wilayah kerja Puskesmas Madukara 1 berada di Kecamatan Madukara, Kabupaten/Kota Banjarnegara, terletak di daerah pedesaan Madukara (koordinat Latitude 70.22’ – 70.23’ dan Longitude 1090.44’ – 1090.45’).') }}</textarea>
        </div>
    </div>

    {{-- 2. Kartu Ringkasan Statistik (4 Kartu Atas) --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-chart-simple"></i> 4 Kartu Ringkasan Data Utama</h2>
        </div>
        <div class="grid grid-4">
            <div class="form-group">
                <label class="form-label">Status Pelayanan</label>
                <input type="text" name="stat_status" class="form-input" value="{{ old('stat_status', $settings['stat_status'] ?? 'Rawat Inap & PONED') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Jarak dari Pusat Kota</label>
                <input type="text" name="stat_jarak" class="form-input" value="{{ old('stat_jarak', $settings['stat_jarak'] ?? '10 KM (± 15 Menit)') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Luas Wilayah Kerja</label>
                <input type="text" name="stat_luas" class="form-input" value="{{ old('stat_luas', $settings['stat_luas'] ?? '26,1 Km²') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Wilayah Administratif</label>
                <input type="text" name="stat_desa_count" class="form-input" value="{{ old('stat_desa_count', $settings['stat_desa_count'] ?? '11 Desa Binaan') }}">
            </div>
        </div>
    </div>

    {{-- 3. Dasar Hukum, SK & Koordinat --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-file-shield"></i> Panel Dasar Hukum &amp; Koordinat Geografis</h2>
        </div>
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Nomor SK Puskesmas Rawat Inap</label>
                <input type="text" name="sk_rawat_inap" class="form-input" value="{{ old('sk_rawat_inap', $settings['sk_rawat_inap'] ?? 'Nomor 440/365 Tahun 2020') }}">
                <input type="text" name="sk_rawat_inap_desc" class="form-input" style="margin-top:8px;" value="{{ old('sk_rawat_inap_desc', $settings['sk_rawat_inap_desc'] ?? 'SK Bupati Banjarnegara tentang penetapan Puskesmas menjadi Puskesmas Perawatan.') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor SK Penyelenggara PONED</label>
                <input type="text" name="sk_poned" class="form-input" value="{{ old('sk_poned', $settings['sk_poned'] ?? 'Nomor 188/8443/Tahun 2019') }}">
                <input type="text" name="sk_poned_desc" class="form-input" style="margin-top:8px;" value="{{ old('sk_poned_desc', $settings['sk_poned_desc'] ?? 'SK Bupati Banjarnegara sebagai Puskesmas mampu menyelenggarakan PONED.') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor Izin Operasional Puskesmas</label>
                <input type="text" name="izin_operasional" class="form-input" value="{{ old('izin_operasional', $settings['izin_operasional'] ?? 'Nomor 503/25/NakerPMTSP/2023') }}">
                <input type="text" name="izin_ops_desc" class="form-input" style="margin-top:8px;" value="{{ old('izin_ops_desc', $settings['izin_ops_desc'] ?? 'Legalitas resmi penyelenggaraan pelayanan kesehatan masyarakat.') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Titik Koordinat Geografis</label>
                <input type="text" name="koordinat" class="form-input" value="{{ old('koordinat', $settings['koordinat'] ?? 'Lat: 70.22’ – 70.23’ | Long: 1090.44’ – 1090.45’') }}">
                <input type="text" name="koordinat_desc" class="form-input" style="margin-top:8px;" value="{{ old('koordinat_desc', $settings['koordinat_desc'] ?? 'Wilayah pedesaan Kecamatan Madukara, Kab. Banjarnegara.') }}">
            </div>
        </div>
    </div>

    {{-- 4. Upload Gambar Peta Wilayah Kerja (Rasio 1.414:1 / ISO A) --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-map"></i> Peta Wilayah Kerja (Rasio 1,41 : 1 / ISO A)</h2>
        </div>
        <div class="grid grid-2" style="align-items: start;">
            <div>
                <div class="form-group">
                    <label class="form-label">Upload Gambar Peta Wilayah Kerja</label>
                    <input type="file" name="peta_wilayah_image" class="form-input" accept="image/*">
                    <p class="form-hint">Format: JPG, PNG, WEBP (Maks. 5MB). Akan ditampilkan dalam bingkai lanskap rasio 1,41 : 1 di samping daftar desa.</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan / Judul Peta</label>
                    <input type="text" name="peta_wilayah_caption" class="form-input"
                           value="{{ old('peta_wilayah_caption', $settings['peta_wilayah_caption'] ?? 'Peta Wilayah Kerja Puskesmas Madukara 1 Kabupaten Banjarnegara') }}">
                </div>
            </div>
            <div>
                <label class="form-label">Pratinjau Peta Saat Ini</label>
                <div style="width: 300px; max-width: 100%; aspect-ratio: 1.414 / 1; border-radius: 12px; overflow: hidden; border: 1px solid var(--line); background: #fff;">
                    <img src="{{ $previewPeta }}" alt="Pratinjau Peta" style="width:100%; height:100%; object-fit:contain; background:#fff;">
                </div>
            </div>
        </div>
    </div>

    {{-- 5. Batas Wilayah, Luas Wilayah & Daftar Desa --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-map-location-dot"></i> Batas Wilayah, Luas Wilayah &amp; Daftar Desa</h2>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Sebelah Utara</label>
                <textarea name="batas_utara" class="form-input" rows="2">{{ old('batas_utara', $settings['batas_utara'] ?? 'Wilayah Kerja UPTD Puskesmas Karangkobar di Kecamatan Karangkobar dan UPTD Puskesmas Banjarmangu di Kecamatan Banjarmangu.') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Sebelah Timur</label>
                <textarea name="batas_timur" class="form-input" rows="2">{{ old('batas_timur', $settings['batas_timur'] ?? 'Wilayah Kerja UPTD Puskesmas Pagentan di Kecamatan Pagentan.') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Sebelah Barat</label>
                <textarea name="batas_barat" class="form-input" rows="2">{{ old('batas_barat', $settings['batas_barat'] ?? 'Wilayah Kerja UPTD Puskesmas Banjarmangu di Kecamatan Banjarmangu.') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Sebelah Selatan</label>
                <textarea name="batas_selatan" class="form-input" rows="2">{{ old('batas_selatan', $settings['batas_selatan'] ?? 'Wilayah Kerja UPTD Puskesmas Sigaluh 1 di Kecamatan Sigaluh dan UPTD Puskesmas Banjarnegara 1 di Kecamatan Banjarnegara.') }}</textarea>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Total Luas Wilayah (Km²)</label>
                <input type="text" name="luas_km" class="form-input" value="{{ old('luas_km', $settings['luas_km'] ?? '26,1 Km²') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Rincian Luas Wilayah (Ha)</label>
                <input type="text" name="luas_ha" class="form-input" value="{{ old('luas_ha', $settings['luas_ha'] ?? '4.820.151 Ha') }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Daftar Desa Wilayah Kerja (Pisahkan setiap desa dengan baris baru / Enter) *</label>
            <textarea name="daftar_desa" class="form-input" rows="8" required>{{ old('daftar_desa', $settings['daftar_desa'] ?? $defaultDesa) }}</textarea>
            <p class="form-hint">Tulis 1 nama desa per baris. Nomor urut (1, 2, 3, dst.) dan jumlah desa akan otomatis menyesuaikan di halaman publik.</p>
        </div>
    </div>

    {{-- 6. Visi, Misi, Motto & Tata Nilai --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-bullseye"></i> Visi, Misi, Motto &amp; Tata Nilai (TOP SMART)</h2>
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
                <textarea name="vision" class="form-input" rows="3">{{ old('vision', $settings['vision'] ?? $profile->vision ?? 'TERWUJUDNYA MADUKARA SEHAT DAN MANDIRI') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">MOTTO *</label>
                <textarea name="motto" class="form-input" rows="3">{{ old('motto', $settings['motto'] ?? $profile->motto ?? 'SATU TEKAD BERIKAN PELAYANAN TERBAIK') }}</textarea>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">MISI (Pisahkan tiap poin misi dengan baris baru / Enter) *</label>
            <textarea name="mission" class="form-input" rows="4">{{ old('mission', $settings['mission'] ?? $profile->mission ?? $defaultMission) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">TATA NILAI — TOP SMART (Format: NAMA NILAI: Deskripsi per baris)</label>
            <textarea name="values" class="form-input" rows="8">{{ old('values', $settings['values'] ?? $profile->values ?? $defaultValues) }}</textarea>
            <p class="form-hint">Gunakan format <code>NAMA NILAI: Keterangan</code> pada setiap baris agar otomatis tampil menjadi kartu Tata Nilai interaktif.</p>
        </div>

        <div class="grid grid-2" style="align-items: start; margin-top: 12px; padding-top: 16px; border-top: 1px dashed var(--line);">
            <div>
                <div class="form-group">
                    <label class="form-label">Upload Poster Visi, Misi, Tata Nilai &amp; Motto</label>
                    <input type="file" name="visi_misi_image" class="form-input" accept="image/*">
                    <p class="form-hint">Format: JPG, PNG, WEBP (Maks. 5MB). Poster ini akan ditampilkan secara penuh dan bisa diperbesar oleh pengunjung.</p>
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

    {{-- 7. Struktur Organisasi (Rasio 4:5) --}}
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
                    <p class="form-hint">Format: JPG, PNG, WEBP (Maks. 5MB). Disarankan rasio <strong>4 : 5</strong> (potret). Pengunjung dapat memperbesar maupun mengunduh bagan ini.</p>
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
            <i class="fa-solid fa-save"></i> Simpan Perubahan Profil
        </button>
    </div>
</form>
@endsection
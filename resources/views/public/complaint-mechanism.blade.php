@php
    $settings      = $settings ?? \App\Models\SiteSetting::allAsArray();
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $title         = $mechanism->title ?? 'Mekanisme Pengaduan';
    $subtitle      = $mechanism->subtitle ?? 'Tata cara dan prosedur penyampaian keluhan, kritik, saran, serta masukan masyarakat di UPTD Puskesmas Madukara 1.';
    $leadText      = $mechanism->lead_text ?? 'Berikut Merupakan Mekanisme Pengaduan Keluhan, Kritik, Saran dan Masukan di UPTD Puskesmas Madukara 1';

    $defaultPoints = implode("\n", [
        'Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, Saran melalui secara langsung maupun tidak langsung',
        'Secara Langsung yaitu Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, dan Saran kepada Pegawai Puskesmas Madukara 1',
        'Secara Tidak Langsung Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, dan Saran melalui media yang sudah di sediakan, seperti Kotak Saran, Instagram, Email, Facebook, dan Whatsapp.',
    ]);

    $rawPoints = trim((string) ($mechanism->points ?? '')) !== '' ? $mechanism->points : $defaultPoints;
    $pointList = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawPoints))));

    $pdfUrl = !empty($mechanism->pdf_file)
        ? asset('storage/' . ltrim($mechanism->pdf_file, '/'))
        : null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ $namaPuskesmas }}</title>

    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #047857;
            --primary-dark: #065f46;
            --accent-color: #ffcc00;
            --teal: #0f766e;
            --sky: #0ea5e9;
            --ink: #0f172a;
            --muted: #64748b;
            --bg-light: #f8fafc;
            --mint: #ecfdf5;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #ffffff; color: #333; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }

        /* HEADER & NAVBAR (SERAGAM) */
        .top-left .social-icon { transition: all 0.25s ease; }
        .top-left .social-icon.wa:hover { color: #25D366; background-color: rgba(37, 211, 102, 0.1); }
        .top-left .social-icon.ig:hover { color: #E4405F; background-color: rgba(228, 64, 95, 0.1); }
        .top-left .social-icon.yt:hover { color: #FF0000; background-color: rgba(255, 0, 0, 0.1); }
        .top-left .social-icon.tt:hover { color: #000000; background-color: rgba(0, 0, 0, 0.08); }
        .top-left .social-icon.fb:hover { color: #1877F2; background-color: rgba(24, 119, 242, 0.1); }

        .header-wrapper { position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }
        .top-bar { background-color: #ffffff; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; height: 40px; font-size: 13px; color: #444444; border-bottom: 1px solid #e0e0e0; }
        .top-left { display: flex; align-items: center; gap: 8px; }
        .top-left > i { color: var(--teal); }
        .top-left .divider { color: #cccccc; margin: 0 4px; }
        .top-left .social-icon { color: #555555; font-size: 14px; text-decoration: none; width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
        .top-right { display: flex; align-items: center; gap: 8px; font-weight: 500; }
        .status-dot { width: 8px; height: 8px; border-radius: 50%; background-color: #cccccc; display: inline-block; }
        .navbar { background: linear-gradient(90deg, var(--primary-color), var(--primary-dark)); display: flex; justify-content: space-between; align-items: center; padding: 0 5%; height: 75px; position: relative; }
        .logo { display: flex; align-items: center; color: white; text-decoration: none; font-family: 'League Spartan', sans-serif; font-weight: 800; font-size: 18px; line-height: 1.1; text-transform: uppercase; gap: 12px; }
        .logo img { height: 48px; width: auto; }
        .mobile-status-bar, .mobile-toggle { display: none; }
        .nav-menu { display: flex; list-style: none; align-items: center; height: 100%; }
        .nav-item { position: relative; height: 100%; }
        .nav-item > a { color: white; text-decoration: none; padding: 0 16px; font-size: 14px; font-weight: 500; display: flex; height: 100%; align-items: center; }
        .nav-item:hover > a { background-color: rgba(0, 0, 0, 0.18); color: var(--accent-color); }
        .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background-color: white; min-width: 230px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); list-style: none; border-top: var(--accent-color) 4px solid; border-radius: 0 0 8px 8px; overflow: hidden; }
        .nav-item.dd-right .dropdown-menu { left: auto; right: 0; }
        .dropdown-menu li a { color: #333; padding: 12px 20px; text-decoration: none; display: block; font-size: 13.5px; border-bottom: 1px solid #f0f0f0; }
        .dropdown-menu li a:hover { background-color: var(--mint); color: var(--primary-color); padding-left: 24px; }
        .nav-item:hover .dropdown-menu { display: block; }
        .nav-icon { font-size: 11px; margin-left: 6px; }

        @media (max-width: 992px) {
            .top-bar { display: none; }
            .mobile-toggle { display: flex; background: rgba(255,255,255,0.15); border: none; color: #fff; font-size: 20px; width: 44px; height: 44px; border-radius: 8px; align-items: center; justify-content: center; cursor: pointer; }
            .nav-menu { display: none; position: fixed; top: 75px; left: 0; right: 0; bottom: 0; background: #fff; flex-direction: column; align-items: stretch; height: auto; overflow-y: auto; }
            .nav-menu.active { display: flex; }
            .mobile-status-bar { display: flex; justify-content: space-between; align-items: center; padding: 12px 18px; background: var(--mint); font-size: 13px; border-bottom: 1px solid #d1fae5; }
            .nav-item { height: auto; border-bottom: 1px solid #f1f5f9; }
            .nav-item > a { color: var(--ink); padding: 14px 18px; justify-content: space-between; }
            .dropdown-menu { position: static; box-shadow: none; border-top: none; background: #f8fafc; }
            .nav-item:hover .dropdown-menu { display: none; }
            .nav-item.open .dropdown-menu { display: block; }
        }

        /* HERO BANNER */
        .page-hero {
            position: relative;
            background: linear-gradient(95deg, #047857 0%, #065f46 58%, #074446 100%);
            color: #ffffff;
            padding: 44px 5% 54px;
            overflow: hidden;
        }
        .page-hero::after {
            content: '';
            position: absolute;
            top: -90px;
            right: -80px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }
        .page-hero-inner {
            max-width: 1180px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        .breadcrumb-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.12);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: rgba(255, 255, 255, 0.9);
        }
        .breadcrumb-nav a {
            color: #fde047;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .page-hero h1 {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(24px, 3.2vw, 36px);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .page-hero p {
            max-width: 680px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.65;
        }

        /* SECTION KONTEN MEKANISME PENGADUAN */
        .mech-section {
            padding: 46px 5% 80px;
            background: #ffffff;
        }
        .mech-container {
            max-width: 1180px;
            margin: 0 auto;
        }
        .section-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 24px;
        }
        .section-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            color: #047857;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 5px 13px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .section-heading {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(24px, 2.8vw, 32px);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.15;
        }
        .heading-bar {
            width: 44px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 999px;
            margin: 8px 0 14px;
        }

        /* KOTAK PENJELASAN POIN MEKANISME */
        .mech-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 5px solid var(--primary-color);
            border-radius: 16px;
            padding: 26px 30px;
            margin-bottom: 34px;
        }
        .mech-lead {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 14px;
            line-height: 1.6;
        }
        .mech-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .mech-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 14px;
            color: #334155;
            line-height: 1.7;
        }
        .mech-list li i {
            color: var(--primary-color);
            margin-top: 4px;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* DOKUMEN PDF VIEWER (EMBEDDED SEPERTI GAMBAR) */
        .doc-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-doc {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-doc.primary {
            background: #047857;
            color: #ffffff;
            border: 1px solid #047857;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.2);
        }
        .btn-doc.primary:hover { background: #065f46; }
        .btn-doc.outline {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
        }
        .btn-doc.outline:hover { background: #f8fafc; }

        .pdf-viewer-shell {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.1);
            background: #323639;
        }
        .pdf-viewer-topbar {
            background: #323639;
            color: #f1f5f9;
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            border-bottom: 1px solid #475569;
            font-size: 13px;
        }
        .pdf-viewer-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        .pdf-viewer-title i { color: #f87171; font-size: 16px; }
        .pdf-frame {
            width: 100%;
            height: 820px;
            border: none;
            display: block;
            background: #525659;
        }
        @media (max-width: 768px) {
            .pdf-frame { height: 560px; }
            .mech-card { padding: 20px 18px; }
        }

        .empty-pdf {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            padding: 56px 24px;
            text-align: center;
            color: var(--muted);
        }
        .empty-pdf i { font-size: 42px; color: var(--primary-color); margin-bottom: 12px; }

        /* FOOTER */
.footer {
    background: linear-gradient(135deg, #047857 0%, #064e3b 60%, #022c22 100%);
    color: #ffffff; padding: 48px 5% 18px; font-size: 13px; position: relative; overflow: hidden;
}
.footer::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--accent-color), var(--sky), var(--accent-color)); }
.footer-container { display: flex; justify-content: space-between; gap: 30px; max-width: 1400px; margin: 0 auto; flex-wrap: wrap; }
.footer-col { flex: 1 1 210px; }
.footer-col h3 { font-family: 'League Spartan', sans-serif; font-size: 15px; font-weight: 800; letter-spacing: 0.8px; margin-bottom: 12px; color: var(--accent-color); text-transform: uppercase; display: inline-block; }
.footer-col h3::after { content: ''; display: block; width: 25px; height: 2px; background-color: var(--accent-color); margin-top: 4px; border-radius: 2px; }
.footer-col h3.sub-heading { margin-top: 18px; }

/* PERBAIKAN UKURAN & POSISI LOGO FOOTER */
.footer-logo-group {
    display: flex;
    align-items: center;
    gap: 22px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.footer-logo-group img {
    height: 64px;
    width: auto; /* Biarkan lebar menyesuaikan proporsi asli gambar */
    object-fit: contain;
    transition: transform 0.25s ease;
    transform-origin: center;
}
/* 1. Logo Kemenkes (diperbesar karena padding PNG-nya luas) */
.footer-logo-group img:nth-child(1) {
    transform: scale(1.25);
}
.footer-logo-group img:nth-child(1):hover {
    transform: scale(1.33);
}
/* 2. Logo Kabupaten Banjarnegara (sedikit diperkecil karena bentuknya tinggi) */
.footer-logo-group img:nth-child(2) {
    transform: scale(0.92);
}
.footer-logo-group img:nth-child(2):hover {
    transform: scale(1.0);
}
/* 3. Logo Puskesmas (ukuran standar) */
.footer-logo-group img:nth-child(3) {
    transform: scale(1.02);
}
.footer-logo-group img:nth-child(3):hover {
    transform: scale(1.1);
}

.footer-title { font-size: 20px; font-weight: 800; line-height: 1.25; margin-bottom: 8px; color: #ffffff; }
.footer-sub-title { font-size: 14px; letter-spacing: 1px; font-weight: 600; color: rgba(255, 255, 255, 0.8); }
.footer-address { font-size: 13.5px; margin-top: 8px; color: rgba(255, 255, 255, 0.75); line-height: 1.6; }
.footer-contact-item { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; word-break: break-all; transition: transform 0.2s ease; }
.footer-contact-item:hover { transform: translateX(4px); }
.footer-contact-item a, .footer-contact-item span { color: rgba(255, 255, 255, 0.85); text-decoration: none; transition: color 0.2s ease; font-size: 12.5px; }
.footer-contact-item a:hover { color: #ffffff; }
.footer-contact-item i {
    background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18); min-width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center; color: var(--accent-color); font-size: 12px; transition: all 0.3s ease;
}
.footer-contact-item:hover i { background: var(--accent-color); color: #022c22; box-shadow: 0 0 10px rgba(255, 204, 0, 0.5); }
.footer-links { list-style: none; }
.footer-links li { margin-bottom: 6px; }
.footer-links a { color: rgba(255, 255, 255, 0.75); text-decoration: none; transition: all 0.25s ease; font-size: 12.5px; display: inline-block; }
.footer-links a:hover { color: var(--accent-color); transform: translateX(5px); }
.footer-links a::before { content: '›'; margin-right: 6px; color: var(--accent-color); font-weight: bold; opacity: 0.6; transition: opacity 0.2s; }
.footer-links a:hover::before { opacity: 1; }
.visitor-stats { list-style: none; background: rgba(0, 0, 0, 0.18); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 12px 14px; }
.visitor-stats li { display: flex; justify-content: space-between; margin-bottom: 6px; border-bottom: 1px dashed rgba(255, 255, 255, 0.12); padding-bottom: 4px; font-size: 12px; color: rgba(255, 255, 255, 0.8); }
.visitor-stats li:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
.visitor-stats .val { color: var(--accent-color); font-weight: 700; font-family: 'Courier New', Courier, monospace; letter-spacing: 0.5px; }
.footer-bottom { border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: 28px; padding-top: 14px; text-align: center; font-size: 11.5px; color: rgba(255, 255, 255, 0.6); }
.footer-bottom a { color: rgba(255, 255, 255, 0.45); text-decoration: none; margin-left: 10px; }
.footer-bottom a:hover { color: #fff; }
    </style>
</head>
<body>
    @include('partials.public-navbar')

    <main>
        {{-- HERO BANNER ATAS --}}
        <section class="page-hero">
            <div class="page-hero-inner">
                <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Pengaduan</span>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Mekanisme Pengaduan</span>
                </nav>
                <h1>MEKANISME PENGADUAN {{ strtoupper($namaPuskesmas) }}</h1>
                <p>{{ $subtitle }}</p>
            </div>
        </section>

        {{-- KONTEN MEKANISME PENGADUAN + DOKUMEN PDF --}}
        <section class="mech-section">
            <div class="mech-container">
                <div class="section-top-bar">
                    <div>
                        <span class="section-pill">
                            <i class="fa-solid fa-clipboard-check"></i> PENGADUAN
                        </span>
                        <h2 class="section-heading">{{ $title }}</h2>
                        <div class="heading-bar"></div>
                    </div>

                    @if ($pdfUrl)
                        <div class="doc-actions">
                            <a href="{{ $pdfUrl }}" target="_blank" rel="noopener" class="btn-doc primary">
                                <i class="fa-solid fa-up-right-from-square"></i> Buka Layar Penuh
                            </a>
                            <a href="{{ $pdfUrl }}" download class="btn-doc outline">
                                <i class="fa-solid fa-download"></i> Unduh Dokumen PDF
                            </a>
                        </div>
                    @endif
                </div>

                {{-- POIN-POIN MEKANISME PENGADUAN --}}
                <div class="mech-card">
                    <p class="mech-lead">{{ $leadText }}</p>
                    <ul class="mech-list">
                        @foreach ($pointList as $point)
                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- PENAMPIL DOKUMEN PDF (SOP / MEKANISME ADUAN) --}}
                @if ($pdfUrl)
                    <div class="pdf-viewer-shell">
                        <div class="pdf-viewer-topbar">
                            <div class="pdf-viewer-title">
                                <i class="fa-solid fa-file-pdf"></i>
                                <span>Dokumen SOP Mekanisme Pengaduan — {{ $namaPuskesmas }}</span>
                            </div>
                            <span style="font-size: 12px; color: #cbd5e1;">
                                Gunakan bilah alat di bawah untuk navigasi halaman, zoom, atau cetak dokumen
                            </span>
                        </div>
                        <iframe src="{{ $pdfUrl }}#toolbar=1&navpanes=1&view=FitH"
                                class="pdf-frame"
                                title="Dokumen Mekanisme Pengaduan">
                        </iframe>
                    </div>
                @else
                    <div class="empty-pdf">
                        <i class="fa-regular fa-file-pdf"></i>
                        <h3 style="color:#0f172a; margin-bottom:6px;">Dokumen PDF Mekanisme Pengaduan Belum Diunggah</h3>
                        <p style="font-size:13.5px;">Admin dapat mengunggah file PDF SOP Mekanisme Pengaduan melalui Dashboard Admin.</p>
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('partials.public-footer')

    <script>
        const mobileToggle = document.getElementById('mobile-toggle');
        const navMenu = document.getElementById('nav-menu');
        const headerWrapper = document.getElementById('header-wrapper');

        mobileToggle?.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            const icon = mobileToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-xmark');
        });

        document.querySelectorAll('.dropdown-toggle').forEach(item => {
            item.querySelector(':scope > a').addEventListener('click', (e) => {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    item.classList.toggle('open');
                }
            });
        });

        function syncHeaderPadding() {
            if (headerWrapper) document.body.style.paddingTop = headerWrapper.offsetHeight + 'px';
        }
        window.addEventListener('load', syncHeaderPadding);
        window.addEventListener('resize', syncHeaderPadding);
        syncHeaderPadding();

        function updateJamPelayanan() {
            const sekarang = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
            const hari = sekarang.getDay();
            const totalMenit = sekarang.getHours() * 60 + sekarang.getMinutes();
            const jam0730 = 7 * 60 + 30, jam1030 = 10 * 60 + 30, jam1100 = 11 * 60, jam1200 = 12 * 60;

            let buka = false;
            if (hari >= 1 && hari <= 4) buka = totalMenit >= jam0730 && totalMenit < jam1200;
            else if (hari === 5) buka = totalMenit >= jam0730 && totalMenit < jam1030;
            else if (hari === 6) buka = totalMenit >= jam0730 && totalMenit < jam1100;

            const color = buka ? '#10b981' : '#ef4444';
            const textStatus = buka ? 'Buka (Jam Kerja)' : 'Tutup (Luar Jam Kerja)';

            const dotD = document.getElementById('status-dot-desktop');
            const textD = document.getElementById('status-text-desktop');
            if (dotD && textD) {
                dotD.style.backgroundColor = color;
                textD.innerText = textStatus;
            }

            const dotM = document.getElementById('status-dot-mobile');
            const textM = document.getElementById('status-text-mobile');
            if (dotM && textM) {
                dotM.style.backgroundColor = color;
                textM.innerText = textStatus;
                textM.style.color = color;
            }
        }
        updateJamPelayanan();
        setInterval(updateJamPelayanan, 60000);
    </script>
</body>
</html>
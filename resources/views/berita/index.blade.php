@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $featuredNews = $news->first();
    $otherNews = $news->currentPage() === 1 ? $news->skip(1) : $news;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - {{ $namaPuskesmas }}</title>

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
            --line: #e2e8f0;
            --bg-light: #f8fafc;
            --mint: #ecfdf5;
            --ease: cubic-bezier(.22, 1, .36, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: var(--bg-light); color: #333; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }

        /* HEADER & FOOTER BASE STYLES (SERAGAM) */
        .header-wrapper {
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
            background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .top-bar {
            background-color: #ffffff; display: flex; justify-content: space-between; align-items: center;
            padding: 0 5%; height: 40px; font-size: 13px; color: #444444; border-bottom: 1px solid #e0e0e0;
        }
        .top-left { display: flex; align-items: center; gap: 8px; }
        .top-left > i { color: var(--teal); }
        .top-left .divider { color: #cccccc; margin: 0 4px; user-select: none; }
        .top-left .social-icon {
            color: #555555; font-size: 14px; text-decoration: none; margin: 0 2px;
            display: inline-flex; align-items: center; justify-content: center;
            width: 24px; height: 24px; border-radius: 50%; transition: all 0.25s ease;
        }
        .top-left .social-icon.wa:hover { color: #25D366; background-color: rgba(37, 211, 102, 0.1); }
        .top-left .social-icon.ig:hover { color: #E4405F; background-color: rgba(228, 64, 95, 0.1); }
        .top-left .social-icon.yt:hover { color: #FF0000; background-color: rgba(255, 0, 0, 0.1); }
        .top-left .social-icon.tt:hover { color: #000000; background-color: rgba(0, 0, 0, 0.08); }
        .top-left .social-icon.fb:hover { color: #1877F2; background-color: rgba(24, 119, 242, 0.1); }
        .top-right { display: flex; align-items: center; gap: 8px; font-weight: 500; }
        .status-dot { width: 8px; height: 8px; border-radius: 50%; background-color: #cccccc; display: inline-block; }

        .navbar {
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 5%; height: 75px; position: relative;
        }
        .logo {
            display: flex; align-items: center; color: white; text-decoration: none;
            font-family: 'League Spartan', sans-serif; font-weight: 800; font-size: 18px;
            line-height: 1.1; text-transform: uppercase; gap: 12px;
        }
        .logo img { height: 48px; width: auto; }
        .mobile-status-bar, .mobile-search { display: none; }
        .mobile-toggle {
            display: none; background: rgba(255, 255, 255, 0.15); border: none; color: white; font-size: 20px;
            cursor: pointer; width: 44px; height: 44px; border-radius: 8px; align-items: center; justify-content: center;
        }
        .nav-menu { display: flex; list-style: none; align-items: center; height: 100%; }
        .nav-item { position: relative; height: 100%; }
        .nav-item > a {
            color: white; text-decoration: none; padding: 0 16px; font-size: 14px; font-weight: 500;
            display: flex; height: 100%; align-items: center; transition: all 0.2s;
        }
        .nav-item:hover > a { background-color: rgba(0, 0, 0, 0.18); color: var(--accent-color); }
        .dropdown-menu {
            display: none; position: absolute; top: 100%; left: 0; background-color: white; min-width: 230px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); list-style: none;
            border-top: var(--accent-color) 4px solid; border-radius: 0 0 8px 8px; overflow: hidden;
        }
        .nav-item.dd-right .dropdown-menu { left: auto; right: 0; }
        .dropdown-menu li a {
            color: #333; padding: 12px 20px; text-decoration: none; display: block; font-size: 13.5px;
            border-bottom: 1px solid #f0f0f0; transition: background 0.2s, padding 0.2s;
        }
        .dropdown-menu li a:hover { background-color: var(--mint); color: var(--primary-color); padding-left: 24px; }
        .nav-item:hover .dropdown-menu { display: block; }
        .nav-icon { font-size: 11px; margin-left: 6px; transition: transform 0.2s; }
        .nav-item:hover .nav-icon { transform: rotate(180deg); }
        .search-btn {
            background-color: white; color: var(--primary-color); border: none; width: 38px; height: 38px;
            border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;
            margin-left: 12px; transition: all 0.2s;
        }
        .search-btn:hover { background-color: var(--accent-color); }
        .mobile-search { padding: 12px 16px; border-bottom: 1px solid #eef2f5; }
        .mobile-search-box { display: flex; background: #f1f5f9; border-radius: 8px; padding: 6px 12px; align-items: center; }
        .mobile-search-box input { border: none; background: transparent; width: 100%; padding: 6px 8px; font-size: 14px; outline: none; }

        @media (max-width: 992px) {
            .top-bar { display: none; }
            .mobile-toggle { display: flex; }
            .nav-menu {
                display: none; position: fixed; top: 75px; left: 0; right: 0; bottom: 0;
                background: #fff; flex-direction: column; align-items: stretch; height: auto;
                overflow-y: auto; padding-bottom: 30px;
            }
            .nav-menu.active { display: flex; }
            .mobile-status-bar {
                display: flex; justify-content: space-between; align-items: center;
                padding: 12px 18px; background: var(--mint); font-size: 13px; border-bottom: 1px solid #d1fae5;
            }
            .mobile-search { display: block; }
            .nav-item { height: auto; border-bottom: 1px solid #f1f5f9; }
            .nav-item > a { color: var(--ink); padding: 14px 18px; justify-content: space-between; }
            .dropdown-menu { position: static; box-shadow: none; border-top: none; background: #f8fafc; }
            .nav-item:hover .dropdown-menu { display: none; }
            .nav-item.open .dropdown-menu { display: block; }
            .search-btn { display: none; }
        }

        /* HERO BERITA */
        .page-hero {
            position: relative;
            background:
                radial-gradient(circle at 86% 18%, rgba(14, 165, 233, 0.35), transparent 48%),
                linear-gradient(135deg, #047857 0%, #065f46 55%, #022c22 100%);
            color: #ffffff;
            padding: 46px 5% 62px;
            overflow: hidden;
        }
        .page-hero-container {
            max-width: 1140px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
        }
        .breadcrumb-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.12);
            padding: 4px 13px;
            border-radius: 999px;
            margin-bottom: 14px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .breadcrumb-nav a { color: #fef08a; text-decoration: none; font-weight: 600; }
        .page-hero h1 {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(26px, 3.6vw, 40px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 8px;
        }
        .page-hero p {
            max-width: 620px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.6;
        }

        /* SEARCH BAR */
        .news-search-form {
            display: flex;
            align-items: center;
            background: #ffffff;
            border-radius: 12px;
            padding: 6px 6px 6px 14px;
            box-shadow: 0 12px 28px rgba(2, 44, 34, 0.25);
            width: 100%;
            max-width: 380px;
        }
        .news-search-form i { color: var(--muted); font-size: 14px; }
        .news-search-form input {
            border: none;
            outline: none;
            padding: 8px 10px;
            font-size: 13.5px;
            width: 100%;
            color: var(--ink);
        }
        .news-search-form button {
            background: var(--primary-color);
            color: #ffffff;
            border: none;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .news-search-form button:hover { background: var(--primary-dark); }

        /* KONTEN BERITA */
        .news-section {
            padding: 46px 5% 80px;
        }
        .news-container {
            max-width: 1140px;
            margin: 0 auto;
        }

        /* FEATURED NEWS CARD */
        .featured-card {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.07);
            margin-bottom: 42px;
            transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease);
        }
        .featured-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 54px rgba(4, 120, 87, 0.14);
            border-color: #a7f3d0;
        }
        .featured-thumb {
            position: relative;
            min-height: 330px;
            background: #e2e8f0;
            overflow: hidden;
        }
        .featured-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s var(--ease);
        }
        .featured-card:hover .featured-thumb img { transform: scale(1.04); }
        .featured-badge {
            position: absolute;
            top: 18px;
            left: 18px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.3);
        }
        .featured-body {
            padding: 34px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .news-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 12px;
            font-weight: 500;
        }
        .news-meta i { color: var(--primary-color); }
        .featured-title {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(22px, 2.5vw, 28px);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.25;
            margin-bottom: 12px;
        }
        .featured-title a { color: inherit; text-decoration: none; transition: color 0.2s; }
        .featured-title a:hover { color: var(--primary-color); }
        .featured-excerpt {
            font-size: 14px;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 22px;
        }
        .btn-read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            background: var(--mint);
            color: var(--primary-dark);
            border: 1px solid #a7f3d0;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-read-more:hover {
            background: var(--primary-color);
            color: #ffffff;
            border-color: var(--primary-color);
            transform: translateX(3px);
        }

        @media (max-width: 860px) {
            .featured-card { grid-template-columns: 1fr; }
            .featured-thumb { min-height: 230px; }
            .featured-body { padding: 24px; }
        }

        /* GRID BERITA LAINNYA */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }
        @media (max-width: 960px) { .news-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 620px) { .news-grid { grid-template-columns: 1fr; } }

        .news-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease), border-color 0.3s ease;
        }
        .news-card:hover {
            transform: translateY(-5px);
            border-color: #a7f3d0;
            box-shadow: 0 18px 38px rgba(4, 120, 87, 0.13);
        }
        .news-card-img {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f1f5f9;
        }
        .news-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s var(--ease);
        }
        .news-card:hover .news-card-img img { transform: scale(1.06); }
        .news-date-chip {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.94);
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        }
        .news-card-body {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .news-card-title {
            font-family: 'League Spartan', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.3;
            margin-bottom: 10px;
        }
        .news-card-title a { color: inherit; text-decoration: none; transition: color 0.2s; }
        .news-card-title a:hover { color: var(--primary-color); }
        .news-card-excerpt {
            font-size: 13px;
            color: #64748b;
            line-height: 1.65;
            margin-bottom: 18px;
            flex: 1;
        }
        .news-card-link {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .news-card-link:hover { color: var(--primary-dark); gap: 9px; }

        /* EMPTY STATE */
        .empty-news {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 20px;
            padding: 60px 24px;
            text-align: center;
            color: var(--muted);
        }
        .empty-news i { font-size: 40px; color: var(--primary-color); margin-bottom: 12px; }

        /* PAGINATION */
        .pagination-wrap { margin-top: 38px; display: flex; justify-content: center; }

        /* FOOTER */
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
.footer-bottom a:hover { color: #fff; }    </style>
</head>

<body>
    @include('partials.public-navbar')

    <main>
        {{-- HERO BANNER BERITA --}}
<section class="page-hero">
    <div class="page-hero-container">
        <div>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                <span>Informasi</span>
                <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                <span>Berita</span>
            </nav>
            <h1>BERITA &amp; INFORMASI TERKINI</h1>
            <p>Kabar kegiatan pelayanan kesehatan, penyuluhan masyarakat, serta pengumuman resmi dari {{ $namaPuskesmas }}.</p>
        </div>

        <form action="{{ route('news.index', [], false) }}" method="GET" class="news-search-form">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari judul atau isi berita..."
                   aria-label="Cari berita">
            @if (request()->filled('q'))
                <a href="{{ route('news.index', [], false) }}"
                   title="Hapus pencarian"
                   style="color:#94a3b8; padding:0 8px; text-decoration:none; font-size:14px;">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
            <button type="submit">Cari</button>
        </form>
    </div>
</section>

{{-- DAFTAR BERITA --}}
<section class="news-section">
    <div class="news-container">
        @php
            $activeKeyword = trim((string) request('q', ''));
            $isSearching   = $activeKeyword !== '';
        @endphp

        {{-- BANNER INFORMASI HASIL PENCARIAN --}}
        @if ($isSearching)
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; background:#ecfdf5; border:1px solid #a7f3d0; padding:14px 20px; border-radius:14px; margin-bottom:28px;">
                <span style="font-size:13.5px; color:#065f46;">
                    <i class="fa-solid fa-magnifying-glass" style="margin-right:6px;"></i>
                    Ditemukan <strong>{{ $news->total() }}</strong> berita untuk kata kunci: <strong>"{{ $activeKeyword }}"</strong>
                </span>
                <a href="{{ route('news.index', [], false) }}" style="font-size:13px; font-weight:700; color:#047857; text-decoration:none; background:#fff; padding:6px 14px; border-radius:8px; border:1px solid #a7f3d0;">
                    <i class="fa-solid fa-rotate-left"></i> Tampilkan Semua Berita
                </a>
            </div>
        @endif

        @if ($news->count() === 0)
            <div class="empty-news">
                <i class="fa-regular fa-newspaper"></i>
                <h3 style="color:#0f172a; margin-bottom:6px;">
                    {{ $isSearching ? 'Berita Tidak Ditemukan' : 'Belum Ada Berita' }}
                </h3>
                <p style="margin-bottom:16px;">
                    {{ $isSearching
                        ? 'Tidak ada berita yang cocok dengan kata kunci "' . $activeKeyword . '".'
                        : 'Belum ada artikel berita yang dipublikasikan saat ini.' }}
                </p>
                @if ($isSearching)
                    <a href="{{ route('news.index', [], false) }}" class="btn-read-more">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Semua Berita
                    </a>
                @endif
            </div>
        @else
            {{-- BERITA UTAMA (FEATURED) HANYA SAAT TIDAK SEDANG MENCARI & DI HALAMAN 1 --}}
            @if (!$isSearching && $featuredNews && $news->currentPage() === 1)
                @php
                    $featImg = !empty($featuredNews->image)
                        ? asset('storage/' . ltrim($featuredNews->image, '/'))
                        : 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1000&q=80';
                    $featDate = \Carbon\Carbon::parse($featuredNews->published_at ?? $featuredNews->created_at)
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i') . ' WIB';
                @endphp
                <article class="featured-card">
                    <a href="{{ route('news.show', $featuredNews->slug) }}" class="featured-thumb">
                        <img src="{{ $featImg }}" alt="{{ $featuredNews->title }}">
                        <span class="featured-badge"><i class="fa-solid fa-bolt"></i> Berita Terbaru</span>
                    </a>
                    <div class="featured-body">
                        <div class="news-meta">
                            <span><i class="fa-regular fa-calendar"></i> {{ $featDate }}</span>
                            <span><i class="fa-solid fa-hospital"></i> {{ $namaPuskesmas }}</span>
                        </div>
                        <h2 class="featured-title">
                            <a href="{{ route('news.show', $featuredNews->slug) }}">{{ $featuredNews->title }}</a>
                        </h2>
                        <p class="featured-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featuredNews->excerpt ?: $featuredNews->content), 190) }}
                        </p>
                        <a href="{{ route('news.show', $featuredNews->slug) }}" class="btn-read-more">
                            Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @endif

            {{-- GRID BERITA (JIKA SEDANG MENCARI, TAMPILKAN SEMUA HASIL DI GRID) --}}
            @php
                $gridItems = ($isSearching || $news->currentPage() > 1) ? $news : $otherNews;
            @endphp

            <div class="news-grid">
                @foreach ($gridItems as $item)
                    @php
                        $thumbImg = !empty($item->image)
                            ? asset('storage/' . ltrim($item->image, '/'))
                            : 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=800&q=80';
                        $itemDate = \Carbon\Carbon::parse($item->published_at ?? $item->created_at)
                            ->timezone('Asia/Jakarta')
                            ->translatedFormat('d M Y • H:i') . ' WIB';
                    @endphp
                    <article class="news-card">
                        <a href="{{ route('news.show', $item->slug) }}" class="news-card-img">
                            <img src="{{ $thumbImg }}" alt="{{ $item->title }}">
                            <span class="news-date-chip"><i class="fa-regular fa-calendar"></i> {{ $itemDate }}</span>
                        </a>
                        <div class="news-card-body">
                            <h3 class="news-card-title">
                                <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="news-card-excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?: $item->content), 125) }}
                            </p>
                            <a href="{{ route('news.show', $item->slug) }}" class="news-card-link">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($news->hasPages())
                <div class="pagination-wrap">
                    {{ $news->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
    </main>

    @include('partials.public-footer')

    <script>
        const mobileToggle = document.getElementById('mobile-toggle');
        const navMenu = document.getElementById('nav-menu');
        const headerWrapper = document.getElementById('header-wrapper');

        function closeMobileMenu() {
            navMenu.classList.remove('active');
            const icon = mobileToggle.querySelector('i');
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
            document.body.style.overflow = '';
        }

        mobileToggle?.addEventListener('click', () => {
            const opening = !navMenu.classList.contains('active');
            if (opening) {
                navMenu.classList.add('active');
                const icon = mobileToggle.querySelector('i');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
                document.body.style.overflow = 'hidden';
            } else {
                closeMobileMenu();
            }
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
            if (dotD && textD) { dotD.style.backgroundColor = color; textD.innerText = textStatus; }

            const dotM = document.getElementById('status-dot-mobile');
            const textM = document.getElementById('status-text-mobile');
            if (dotM && textM) { dotM.style.backgroundColor = color; textM.innerText = textStatus; textM.style.color = color; }
        }
        updateJamPelayanan();
        setInterval(updateJamPelayanan, 60000);
    </script>
</body>
</html>
@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';

    $petaWilayahImg = !empty($settings['peta_wilayah_image'])
        ? asset('storage/' . $settings['peta_wilayah_image'])
        : asset('images/peta-wilayah-madukara1.jpg');

    $petaCaption = $settings['peta_wilayah_caption'] ?? 'Peta Wilayah Kerja Puskesmas Madukara 1 Kabupaten Banjarnegara';

    $defaultDesa = "Desa Madukara\nDesa Pekauman\nDesa Penawangan\nDesa Limbangan\nDesa Talunamba\nDesa Clapar\nDesa Pagelak\nDesa Kutayasa\nDesa Gununggiana\nDesa Pakelen\nDesa Karanganyar";
    $rawDesa = $settings['daftar_desa'] ?? $defaultDesa;
    $desaList = array_values(array_filter(array_map('trim', preg_split('/\R+/', $rawDesa))));
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - {{ $namaPuskesmas }}</title>

    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>

    <style>
        /* =========================================================
           DESIGN TOKENS
        ========================================================= */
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
            --radius: 20px;
            --shadow-sm: 0 2px 10px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 12px 30px rgba(4, 120, 87, 0.12);
            --shadow-lg: 0 22px 50px rgba(4, 120, 87, 0.2);
            --ease: cubic-bezier(.22, 1, .36, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: var(--bg-light); color: #333; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }

        /* =========================================================
           HEADER (TOP BAR + NAVBAR SAMA DENGAN WELCOME)
        ========================================================= */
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
        .top-left .social-icon.wa:hover { color: #25D366; background-color: rgba(37, 211, 102, 0.1); transform: translateY(-2px); }
        .top-left .social-icon.ig:hover { color: #E4405F; background-color: rgba(228, 64, 95, 0.1); transform: translateY(-2px); }
        .top-left .social-icon.yt:hover { color: #FF0000; background-color: rgba(255, 0, 0, 0.1); transform: translateY(-2px); }
        .top-left .social-icon.tt:hover { color: #000000; background-color: rgba(0, 0, 0, 0.08); transform: translateY(-2px); }
        .top-left .social-icon.fb:hover { color: #1877F2; background-color: rgba(24, 119, 242, 0.1); transform: translateY(-2px); }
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
            cursor: pointer; width: 44px; height: 44px; border-radius: 8px;
            align-items: center; justify-content: center; transition: all 0.2s;
        }
        .mobile-toggle:active { transform: scale(0.95); }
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
        .mobile-search-box i { color: #888; }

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

        /* =========================================================
           ANIMASI REVEAL
        ========================================================= */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .75s var(--ease), transform .75s var(--ease); transition-delay: var(--d, 0ms); }
        .reveal.in { opacity: 1; transform: none; }

        /* =========================================================
           HERO BANNER HALAMAN PROFIL
        ========================================================= */
        .page-hero {
            position: relative;
            background: radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.35), transparent 50%),
                        linear-gradient(135deg, #047857 0%, #065f46 55%, #022c22 100%);
            color: #ffffff;
            padding: 54px 5% 80px;
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            right: -80px;
            bottom: -120px;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: rgba(255, 204, 0, 0.08);
            pointer-events: none;
        }
        .page-hero-container {
            max-width: 1240px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .breadcrumb-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(6px);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .breadcrumb-nav a { color: #fef08a; text-decoration: none; font-weight: 600; }
        .breadcrumb-nav a:hover { text-decoration: underline; }
        .breadcrumb-nav span { color: rgba(255, 255, 255, 0.85); }

        .page-hero h1 {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(26px, 3.8vw, 42px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 10px;
            letter-spacing: -0.01em;
        }
        .page-hero p {
            max-width: 720px;
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.65;
        }

        /* =========================================================
           STATISTIK RINGKAS (4 KARTU MENGAMBANG)
        ========================================================= */
        .profile-stats-wrap {
            max-width: 1240px;
            margin: -44px auto 0;
            padding: 0 5%;
            position: relative;
            z-index: 10;
        }
        .profile-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
        @media (max-width: 992px) {
            .profile-stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .profile-stats-grid { grid-template-columns: 1fr; }
        }
        .stat-pill-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease);
        }
        .stat-pill-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: #6ee7b7;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 19px;
            flex-shrink: 0;
        }
        .stat-icon.green { background: #ecfdf5; color: #047857; }
        .stat-icon.blue { background: #eff6ff; color: #2563eb; }
        .stat-icon.amber { background: #fffbeb; color: #d97706; }
        .stat-icon.teal { background: #f0fdfa; color: #0f766e; }
        .stat-info span {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .stat-info strong {
            display: block;
            font-size: 16.5px;
            font-weight: 800;
            color: var(--ink);
            margin-top: 2px;
        }

        /* =========================================================
           KONTEN UTAMA PROFIL
        ========================================================= */
        .profile-main-section {
            padding: 42px 5% 72px;
        }
        .profile-container {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px 34px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
        }
        @media (max-width: 640px) {
            .profile-card { padding: 22px 18px; }
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--primary-color);
            background: rgba(4, 120, 87, 0.09);
            padding: 5px 13px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .card-heading {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(21px, 2.5vw, 27px);
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 16px;
            line-height: 1.25;
        }
        .card-heading::after {
            content: '';
            display: block;
            width: 48px;
            height: 3.5px;
            border-radius: 4px;
            margin-top: 8px;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
        }

        /* Narasi Gambaran Umum & Legalitas */
        .overview-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .overview-grid { grid-template-columns: 1fr; }
        }
        .prose-text p {
            font-size: 14px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 14px;
            text-align: justify;
        }
        .prose-text p:last-child { margin-bottom: 0; }
        .prose-text strong { color: var(--ink); font-weight: 600; }

        /* Box Legalitas & Koordinat */
        .legal-panel {
            background: linear-gradient(160deg, #f0fdf4 0%, #f8fafc 100%);
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .legal-panel h3 {
            font-size: 15px;
            font-weight: 800;
            color: #064e3b;
            display: flex;
            align-items: center;
            gap: 9px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #86efac;
        }
        .legal-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            background: #ffffff;
            padding: 11px 13px;
            border-radius: 11px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.03);
        }
        .legal-item i {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--mint);
            color: var(--primary-color);
            display: grid;
            place-items: center;
            font-size: 13px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .legal-item small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary-color);
            letter-spacing: 0.04em;
        }
        .legal-item strong {
            display: block;
            font-size: 13px;
            color: var(--ink);
            margin: 1px 0;
        }
        .legal-item span {
            display: block;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.4;
        }

        /* Grid Batas Wilayah & Luas Wilayah */
        .geo-split-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.65fr;
            gap: 24px;
            align-items: stretch;
        }
        @media (max-width: 960px) {
            .geo-split-grid { grid-template-columns: 1fr; }
        }
        .boundaries-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        @media (max-width: 600px) {
            .boundaries-grid { grid-template-columns: 1fr; }
        }
        .boundary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 15px 17px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s var(--ease);
        }
        .boundary-box:hover {
            background: #ffffff;
            border-color: #34d399;
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }
        .boundary-dir {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            padding: 3.5px 11px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .boundary-box p {
            font-size: 13px;
            color: #334155;
            line-height: 1.55;
            font-weight: 500;
        }

        /* Kartu Luas Wilayah */
        .area-highlight-card {
            background: linear-gradient(145deg, #047857 0%, #0f766e 60%, #0369a1 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 24px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(4, 120, 87, 0.2);
        }
        .area-highlight-card::after {
            content: '\f5a0';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: -14px;
            bottom: -22px;
            font-size: 110px;
            color: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }
        .area-metric {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(6px);
            border-radius: 13px;
            padding: 14px 16px;
            margin-top: 12px;
        }
        .area-metric small {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #fef08a;
            font-weight: 700;
        }
        .area-metric strong {
            display: block;
            font-family: 'League Spartan', sans-serif;
            font-size: 28px;
            font-weight: 800;
            margin-top: 3px;
        }
        .area-metric span {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* =========================================================
           PETA WILAYAH (RASIO 1.414 : 1 / ISO A) + DAFTAR DESA COMPACT
        ========================================================= */
        .territory-split-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.95fr;
            gap: 26px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .territory-split-grid {
                grid-template-columns: 1fr;
            }
        }

        .map-landscape-card {
            background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 10px 24px rgba(4, 120, 87, 0.09);
            transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease);
        }
        .map-landscape-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }
        .map-landscape-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 1.414 / 1;
            border-radius: 11px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            cursor: zoom-in;
            display: block;
            padding: 0;
        }
        .map-landscape-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
            transition: transform 0.5s var(--ease);
        }
        .map-landscape-frame:hover img {
            transform: scale(1.025);
        }
        .map-zoom-badge {
            position: absolute;
            right: 10px;
            bottom: 10px;
            background: rgba(4, 120, 87, 0.92);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
            backdrop-filter: blur(4px);
            transition: background 0.25s ease;
        }
        .map-landscape-frame:hover .map-zoom-badge {
            background: var(--primary-dark);
        }
        .map-landscape-caption {
            margin-top: 9px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            line-height: 1.4;
        }

        /* Daftar 11 Desa (Compact, Teks & Padding Proporsional) */
        .desa-intro {
            font-size: 13.5px;
            color: #475569;
            margin-bottom: 12px;
            line-height: 1.6;
        }
        .desa-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        @media (max-width: 480px) {
            .desa-grid { grid-template-columns: 1fr; }
        }
        .desa-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.25s var(--ease);
        }
        .desa-item:hover {
            background: var(--mint);
            border-color: #34d399;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(4, 120, 87, 0.08);
        }
        .desa-num {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .desa-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.25;
        }

        /* Lightbox Zoom Peta */
        .map-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(2, 44, 34, 0.92);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .map-lightbox.open {
            display: flex;
        }
        .map-lb-box {
            max-width: min(94vw, 1060px);
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .map-lb-box img {
            max-width: 100%;
            max-height: 82vh;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .map-lb-caption {
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            margin-top: 12px;
            text-align: center;
        }
        .map-lb-close {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-size: 17px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: all 0.25s ease;
        }
        .map-lb-close:hover {
            background: var(--primary-color);
            transform: scale(1.08);
        }

        /* =========================================================
           FOOTER (SAMA PERSIS DENGAN WELCOME.BLADE.PHP)
        ========================================================= */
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
        .footer-logo-group { display: flex; align-items: center; gap: 22px; margin-bottom: 14px; flex-wrap: wrap; }
        .footer-logo-group img { height: 72px; width: auto; filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2)); transition: transform 0.3s ease; }
        .footer-logo-group img:hover { transform: scale(1.08); }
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
    {{-- ================= HEADER (SAMA PERSIS DENGAN WELCOME.BLADE.PHP) ================= --}}
    <header class="header-wrapper" id="header-wrapper">
        <div class="top-bar">
            <div class="top-left">
                <i class="fa-solid fa-phone"></i>
                <span>{{ $settings['phone'] ?? '(0286) 5986981' }}</span>
                <span class="divider">|</span>
                <i class="fa-solid fa-envelope"></i>
                <span>{{ $settings['email'] ?? 'puskesmas.madukara1@gmail.com' }}</span>
                <span class="divider">|</span>
                <a href="{{ $settings['whatsapp'] ?? 'https://wa.me/6281396916426' }}" target="_blank" rel="noopener" title="WhatsApp" class="social-icon wa"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="{{ $settings['instagram_url'] ?? 'https://instagram.com/puskesmadukara1' }}" target="_blank" rel="noopener" title="Instagram" class="social-icon ig"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ $settings['youtube_url'] ?? 'https://youtube.com/@puskesmadukara1chanel740' }}" target="_blank" rel="noopener" title="YouTube" class="social-icon yt"><i class="fa-brands fa-youtube"></i></a>
                <a href="{{ $settings['tiktok_url'] ?? 'https://tiktok.com/@puskesmasmadukara1' }}" target="_blank" rel="noopener" title="TikTok" class="social-icon tt"><i class="fa-brands fa-tiktok"></i></a>
                <a href="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/profile.php?id=100090966219896' }}" target="_blank" rel="noopener" title="Facebook" class="social-icon fb"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
            <div class="top-right">
                <span id="status-dot-desktop" class="status-dot"></span>
                <span id="status-text-desktop">Memeriksa jam kerja...</span>
            </div>
        </div>
        <nav class="navbar">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ $logoPuskesmas }}" alt="Logo Puskesmas">
                <div>PUSKESMAS<br>MADUKARA 1</div>
            </a>

            <button class="mobile-toggle" id="mobile-toggle" aria-label="Menu Utama"><i class="fa-solid fa-bars"></i></button>

            <ul class="nav-menu" id="nav-menu">
                <li class="mobile-status-bar">
                    <span><i class="fa-solid fa-clock" style="color:var(--primary-color);"></i> Jam Pelayanan:</span>
                    <div>
                        <span id="status-dot-mobile" class="status-dot"></span>
                        <span id="status-text-mobile" style="font-weight: 600;">-</span>
                    </div>
                </li>

                <li class="mobile-search">
                    <div class="mobile-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Cari layanan atau berita...">
                    </div>
                </li>

                <li class="nav-item"><a href="{{ route('home') }}">Beranda</a></li>

                <li class="nav-item dropdown-toggle">
                    <a href="javascript:void(0)"><span>Tentang Kami</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('profile') }}">Profil</a></li>
                        <li><a href="{{ route('vision-mission') }}">Visi Misi dan Motto</a></li>
                        <li><a href="{{ route('vision-mission') }}#tata-nilai">Tata Nilai</a></li>
                        <li><a href="{{ route('organization-structure') }}">Struktur Organisasi</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown-toggle">
                    <a href="javascript:void(0)"><span>Layanan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('service-types.index') }}#jam-pelayanan">Jam Pelayanan</a></li>
                        <li><a href="{{ route('service-types.index') }}#jenis-pelayanan">Jenis Pelayanan</a></li>
                        <li><a href="{{ route('service-charter') }}">Maklumat Pelayanan</a></li>
                        <li><a href="{{ route('service-quality') }}">Mutu Pelayanan</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown-toggle">
                    <a href="javascript:void(0)"><span>Standar Layanan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('service-standards.index') }}#pendaftaran">Pelayanan Pendaftaran</a></li>
                        <li><a href="{{ route('service-standards.index') }}#pemeriksaan-umum">Pelayanan Pemeriksaan Umum</a></li>
                        <li><a href="{{ route('service-standards.index') }}#tindakan-umum">Pelayanan Tindakan Umum</a></li>
                        <li><a href="{{ route('service-standards.index') }}#kia">Pelayanan Kesehatan Ibu dan Anak</a></li>
                        <li><a href="{{ route('service-standards.index') }}#imunisasi">Pelayanan Imunisasi</a></li>
                        <li><a href="{{ route('service-standards.index') }}#gigi">Pelayanan Gigi dan Mulut</a></li>
                        <li><a href="{{ route('service-standards.index') }}#laboratorium">Pelayanan Laboratorium</a></li>
                        <li><a href="{{ route('service-standards.index') }}#kasir">Pelayanan Kasir</a></li>
                        <li><a href="{{ route('service-standards.index') }}#farmasi">Pelayanan Obat dan Kefarmasian</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown-toggle dd-right">
                    <a href="javascript:void(0)"><span>Informasi</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('news.index') }}">Berita &amp; Kegiatan</a></li>
                        <li><a href="{{ route('home') }}#galeri">Kilasan Kegiatan</a></li>
                        <li><a href="{{ route('home') }}#lokasi">Lokasi Puskesmas</a></li>
                        <li><a href="#kontak">Kontak Kami</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown-toggle dd-right">
                    <a href="javascript:void(0)"><span>Pengaduan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('home') }}#pengaduan-survei">SP4N Lapor</a></li>
                        <li><a href="{{ route('home') }}#pengaduan-survei">WBS Puskesmas <br> Madukara 1</a></li>
                        <li><a href="{{ route('home') }}#pengaduan-survei">Alur Pengaduan</a></li>
                        <li><a href="{{ route('home') }}#pengaduan-survei">Mekanisme Pengaduan</a></li>
                    </ul>
                </li>

                <li>
                    <button class="search-btn" title="Cari Informasi"><i class="fa-solid fa-magnifying-glass"></i></button>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        {{-- HERO BANNER PROFIL --}}
        <section class="page-hero">
            <div class="page-hero-container">
                <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Tentang Kami</span>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Profil</span>
                </nav>
                <h1>{{ $settings['profil_title'] ?? 'PROFIL UPTD PUSKESMAS MADUKARA 1' }}</h1>
                <p>{{ $settings['profil_subtitle'] ?? 'Puskesmas Rawat Inap & Mampu PONED yang melayani masyarakat di wilayah Kecamatan Madukara, Kabupaten Banjarnegara.' }}</p>
            </div>
        </section>

        {{-- KARTU RINGKASAN DATA UTAMA --}}
        <div class="profile-stats-wrap">
            <div class="profile-stats-grid">
                <div class="stat-pill-card reveal" style="--d: 0ms;">
                    <div class="stat-icon green"><i class="fa-solid fa-hospital"></i></div>
                    <div class="stat-info">
                        <span>Status Pelayanan</span>
                        <strong>{{ $settings['stat_status'] ?? 'Rawat Inap & PONED' }}</strong>
                    </div>
                </div>
                <div class="stat-pill-card reveal" style="--d: 80ms;">
                    <div class="stat-icon blue"><i class="fa-solid fa-route"></i></div>
                    <div class="stat-info">
                        <span>Jarak dari Pusat Kota</span>
                        <strong>{{ $settings['stat_jarak'] ?? '10 KM (± 15 Menit)' }}</strong>
                    </div>
                </div>
                <div class="stat-pill-card reveal" style="--d: 160ms;">
                    <div class="stat-icon amber"><i class="fa-solid fa-map"></i></div>
                    <div class="stat-info">
                        <span>Luas Wilayah Kerja</span>
                        <strong>{{ $settings['stat_luas'] ?? '26,1 Km²' }}</strong>
                    </div>
                </div>
                <div class="stat-pill-card reveal" style="--d: 240ms;">
                    <div class="stat-icon teal"><i class="fa-solid fa-house-chimney-medical"></i></div>
                    <div class="stat-info">
                        <span>Wilayah Administratif</span>
                        <strong>{{ $settings['stat_desa_count'] ?? count($desaList) . ' Desa Binaan' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- KONTEN UTAMA PROFIL --}}
        <section class="profile-main-section">
            <div class="profile-container">

                {{-- 1. GAMBARAN UMUM & LEGALITAS --}}
                <div class="profile-card reveal">
                    <span class="section-badge"><i class="fa-solid fa-building-columns"></i> Gambaran Umum &amp; Legalitas</span>
                    <h2 class="card-heading">{{ $settings['profil_title'] ?? 'Profil UPTD Puskesmas Madukara 1' }}</h2>

                    <div class="overview-grid">
                        <div class="prose-text">
                            <p>{!! nl2br(e($settings['profil_p1'] ?? 'UPTD Puskesmas Madukara 1 merupakan satu dari dua puskesmas di wilayah kecamatan Madukara, yang merupakan salah satu kecamatan di Kabupaten/Kota Banjarnegara, yang terletak di sebelah Timur pusat kota yang berjarak 10 KM dengan jarak tempuh ± 15 menit menggunakan kendaraan roda empat.')) !!}</p>
                            <p>{!! nl2br(e($settings['profil_p2'] ?? 'UPTD Puskesmas Madukara 1 ditetapkan menjadi Puskesmas Rawat Inap yang berdasar Surat Keputusan Bupati/Walikota Banjarnegara Nomor 440/365 tahun 2020 tentang penetapan Puskesmas menjadi Puskesmas perawatan dan Puskesmas mampu menyelenggarakan PONED berdasarkan Surat Keputusan Bupati/Walikota Banjarnegara Nomor 188/8443/Tahun 2019 dengan ijin operasional Puskesmas Nomor 503/25/NakerPMTSP/2023.')) !!}</p>
                            <p>{!! nl2br(e($settings['profil_p3'] ?? 'Secara geografis wilayah kerja Puskesmas Madukara 1 berada di Kecamatan Madukara, Kabupaten/Kota Banjarnegara, terletak di daerah pedesaan Madukara (koordinat Latitude 70.22’ – 70.23’ dan Longitude 1090.44’ – 1090.45’).')) !!}</p>
                        </div>

                        <div class="legal-panel">
                            <h3><i class="fa-solid fa-file-shield"></i> Dasar Hukum &amp; Geografis</h3>

                            <div class="legal-item">
                                <i class="fa-solid fa-bed-pulse"></i>
                                <div>
                                    <small>SK Puskesmas Rawat Inap</small>
                                    <strong>{{ $settings['sk_rawat_inap'] ?? 'Nomor 440/365 Tahun 2020' }}</strong>
                                    <span>{{ $settings['sk_rawat_inap_desc'] ?? 'SK Bupati Banjarnegara tentang penetapan Puskesmas menjadi Puskesmas Perawatan.' }}</span>
                                </div>
                            </div>

                            <div class="legal-item">
                                <i class="fa-solid fa-baby-carriage"></i>
                                <div>
                                    <small>SK Penyelenggara PONED</small>
                                    <strong>{{ $settings['sk_poned'] ?? 'Nomor 188/8443/Tahun 2019' }}</strong>
                                    <span>{{ $settings['sk_poned_desc'] ?? 'SK Bupati Banjarnegara sebagai Puskesmas mampu menyelenggarakan PONED.' }}</span>
                                </div>
                            </div>

                            <div class="legal-item">
                                <i class="fa-solid fa-certificate"></i>
                                <div>
                                    <small>Izin Operasional Puskesmas</small>
                                    <strong>{{ $settings['izin_operasional'] ?? 'Nomor 503/25/NakerPMTSP/2023' }}</strong>
                                    <span>{{ $settings['izin_ops_desc'] ?? 'Legalitas resmi penyelenggaraan pelayanan kesehatan masyarakat.' }}</span>
                                </div>
                            </div>

                            <div class="legal-item">
                                <i class="fa-solid fa-location-crosshairs"></i>
                                <div>
                                    <small>Titik Koordinat Geografis</small>
                                    <strong>{{ $settings['koordinat'] ?? 'Lat: 70.22’ – 70.23’ | Long: 1090.44’ – 1090.45’' }}</strong>
                                    <span>{{ $settings['koordinat_desc'] ?? 'Wilayah pedesaan Kecamatan Madukara, Kab. Banjarnegara.' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. BATAS WILAYAH & LUAS WILAYAH --}}
                <div class="profile-card reveal">
                    <span class="section-badge"><i class="fa-solid fa-compass"></i> Kondisi Geografis</span>
                    <h2 class="card-heading">Batas-Batas &amp; Luas Wilayah Kerja</h2>

                    <div class="geo-split-grid">
                        <div>
                            <p style="font-size: 13.5px; color: var(--muted); margin-bottom: 14px;">
                                Adapun batas-batas wilayah kerja UPTD Puskesmas Madukara 1 adalah sebagai berikut:
                            </p>
                            <div class="boundaries-grid">
                                <div class="boundary-box">
                                    <span class="boundary-dir"><i class="fa-solid fa-arrow-up"></i> Sebelah Utara</span>
                                    <p>{{ $settings['batas_utara'] ?? 'Wilayah Kerja UPTD Puskesmas Karangkobar di Kecamatan Karangkobar dan UPTD Puskesmas Banjarmangu di Kecamatan Banjarmangu.' }}</p>
                                </div>
                                <div class="boundary-box">
                                    <span class="boundary-dir"><i class="fa-solid fa-arrow-right"></i> Sebelah Timur</span>
                                    <p>{{ $settings['batas_timur'] ?? 'Wilayah Kerja UPTD Puskesmas Pagentan di Kecamatan Pagentan.' }}</p>
                                </div>
                                <div class="boundary-box">
                                    <span class="boundary-dir"><i class="fa-solid fa-arrow-left"></i> Sebelah Barat</span>
                                    <p>{{ $settings['batas_barat'] ?? 'Wilayah Kerja UPTD Puskesmas Banjarmangu di Kecamatan Banjarmangu.' }}</p>
                                </div>
                                <div class="boundary-box">
                                    <span class="boundary-dir"><i class="fa-solid fa-arrow-down"></i> Sebelah Selatan</span>
                                    <p>{{ $settings['batas_selatan'] ?? 'Wilayah Kerja UPTD Puskesmas Sigaluh 1 di Kecamatan Sigaluh dan UPTD Puskesmas Banjarnegara 1 di Kecamatan Banjarnegara.' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="area-highlight-card">
                            <div>
                                <span style="display:inline-block; font-size:10.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; background:rgba(255,255,255,.18); padding:4px 11px; border-radius:999px; margin-bottom:9px;">
                                    Data Teritorial
                                </span>
                                <h3 style="font-family:'League Spartan',sans-serif; font-size:22px; font-weight:800; line-height:1.2;">
                                    Luas Wilayah Kerja Puskesmas
                                </h3>
                                <p style="font-size:12.5px; color:rgba(255,255,255,.85); margin-top:6px; line-height:1.55;">
                                    Cakupan wilayah pelayanan kesehatan primer di Kecamatan Madukara.
                                </p>
                            </div>

                            <div>
                                <div class="area-metric">
                                    <small>Total Luas Wilayah</small>
                                    <strong>{{ $settings['luas_km'] ?? '26,1 Km²' }}</strong>
                                    <span>Terdiri dari: <strong>{{ $settings['luas_ha'] ?? '4.820.151 Ha' }}</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. PETA WILAYAH (RASIO 1.414:1 / ISO A) & WILAYAH ADMINISTRATIF (11 DESA) --}}
                <div class="profile-card reveal">
                    <span class="section-badge"><i class="fa-solid fa-map-location-dot"></i> Peta &amp; Wilayah Administratif</span>
                    <h2 class="card-heading">Peta Wilayah Kerja &amp; {{ count($desaList) }} Desa Binaan</h2>

                    <div class="territory-split-grid">
                        {{-- Kolom Kiri: Peta Wilayah Kerja Rasio 1.414:1 (ISO A) --}}
                        <div class="map-landscape-card">
                            <button type="button" class="map-landscape-frame" id="open-map-lightbox" aria-label="Perbesar Peta Wilayah Kerja">
                                <img src="{{ $petaWilayahImg }}" alt="{{ $petaCaption }}">
                                <span class="map-zoom-badge">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar Peta
                                </span>
                            </button>
                            <p class="map-landscape-caption">{{ $petaCaption }}</p>
                        </div>

                        {{-- Kolom Kanan: Daftar 11 Desa (Compact) --}}
                        <div>
                            <p class="desa-intro">
                                UPTD Puskesmas Madukara 1 secara administratif mempunyai wilayah kerja yang terdiri dari <strong>{{ count($desaList) }} (sebelas) desa</strong>, yaitu:
                            </p>

                            <div class="desa-grid">
                                @foreach ($desaList as $index => $desa)
                                    <div class="desa-item">
                                        <span class="desa-num">{{ $index + 1 }}</span>
                                        <span class="desa-name">{{ $desa }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    {{-- LIGHTBOX ZOOM PETA WILAYAH --}}
    <div class="map-lightbox" id="map-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <button type="button" class="map-lb-close" id="close-map-lightbox" aria-label="Tutup Peta">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="map-lb-box">
            <img src="{{ $petaWilayahImg }}" alt="{{ $petaCaption }}">
            <div class="map-lb-caption">{{ $petaCaption }}</div>
        </div>
    </div>

    {{-- ===================== FOOTER (SAMA PERSIS DENGAN WELCOME.BLADE.PHP) ===================== --}}
    <footer class="footer" id="kontak">
        <div class="footer-container">

            <div class="footer-col">
                <div class="footer-logo-group">
                    <img src="{{ !empty($settings['logo_kemenkes']) ? asset('storage/' . $settings['logo_kemenkes']) : 'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/dc/Logo_Kementerian_Kesehatan_Republik_Indonesia_%282024_rev%29.png/1920px-Logo_Kementerian_Kesehatan_Republik_Indonesia_%282024_rev%29.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail&_=20240522130432' }}" alt="Logo Kemenkes">
                    <img src="{{ !empty($settings['logo_kabupaten']) ? asset('storage/' . $settings['logo_kabupaten']) : 'https://upload.wikimedia.org/wikipedia/commons/f/f9/Lambang_Kabupaten_Banjarnegara.gif' }}" alt="Logo Banjarnegara">
                    <img src="{{ $logoPuskesmas }}" alt="Logo Puskesmas">
                </div>
                <p class="footer-title">
                    <strong>PUSKESMAS MADUKARA 1</strong><br>
                    <span class="footer-sub-title">KABUPATEN BANJARNEGARA</span>
                </p>
                <p class="footer-address">{{ $alamat }}</p>
            </div>

            <div class="footer-col">
                <h3>HUBUNGI KAMI</h3>
                <div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>{{ $settings['phone'] ?? '(0286) 5986981' }}</span></div>
                <div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>{{ $settings['email'] ?? 'puskesmas.madukara1@gmail.com' }}</span></div>
                <div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><a href="{{ $settings['whatsapp'] ?? 'https://wa.me/6281234567890' }}" target="_blank" rel="noopener">{{ $settings['whatsapp_display'] ?? '+62 812-3456-7890' }}</a></div>

                <h3 class="sub-heading">SOSIAL MEDIA</h3>
                <div class="footer-contact-item"><i class="fa-brands fa-instagram"></i><a href="{{ $settings['instagram_url'] ?? 'https://instagram.com/puskesmasmadukara1' }}" target="_blank" rel="noopener">&#64;puskesmasmadukara1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-youtube"></i><a href="{{ $settings['youtube_url'] ?? 'https://youtube.com' }}" target="_blank" rel="noopener">Puskesmas Madukara 1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-tiktok"></i><a href="{{ $settings['tiktok_url'] ?? 'https://tiktok.com' }}" target="_blank" rel="noopener">&#64;puskesmasmadukara1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-facebook-f"></i><a href="{{ $settings['facebook_url'] ?? 'https://facebook.com' }}" target="_blank" rel="noopener">Puskesmas Madukara 1</a></div>
            </div>

            <div class="footer-col">
                <h3>STANDAR LAYANAN</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('service-standards.index') }}#pendaftaran">Pelayanan Pendaftaran</a></li>
                    <li><a href="{{ route('service-standards.index') }}#pemeriksaan-umum">Pelayanan Pemeriksaan Umum</a></li>
                    <li><a href="{{ route('service-standards.index') }}#tindakan-umum">Pelayanan Tindakan Umum</a></li>
                    <li><a href="{{ route('service-standards.index') }}#kia">Pelayanan Kesehatan Ibu dan Anak</a></li>
                    <li><a href="{{ route('service-standards.index') }}#imunisasi">Pelayanan Imunisasi</a></li>
                    <li><a href="{{ route('service-standards.index') }}#gigi">Pelayanan Gigi dan Mulut</a></li>
                    <li><a href="{{ route('service-standards.index') }}#laboratorium">Pelayanan Laboratorium</a></li>
                    <li><a href="{{ route('service-standards.index') }}#kasir">Pelayanan Kasir</a></li>
                    <li><a href="{{ route('service-standards.index') }}#farmasi">Pelayanan Obat dan Kefarmasian</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>PENGUNJUNG</h3>
                <ul class="visitor-stats">
                    <li><span>Hari Ini:</span> <span class="val">32</span></li>
                    <li><span>Kemarin:</span> <span class="val">120</span></li>
                    <li><span>Bulan Ini:</span> <span class="val">750</span></li>
                    <li><span>Total:</span> <span class="val">25,240</span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Puskesmas Madukara 1 Kabupaten Banjarnegara. All Rights Reserved.
                <a href="{{ route('login') }}">Admin</a></p>
        </div>
    </footer>

    <script>
        // ---------- Menu mobile ----------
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

        mobileToggle.addEventListener('click', () => {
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

        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        dropdownToggles.forEach(item => {
            item.querySelector(':scope > a').addEventListener('click', (e) => {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    dropdownToggles.forEach(other => { if (other !== item) other.classList.remove('open'); });
                    item.classList.toggle('open');
                }
            });
        });

        document.querySelectorAll('.nav-menu a[href]').forEach(a => {
            a.addEventListener('click', () => {
                if (window.innerWidth <= 992 && !a.closest('.dropdown-toggle > a') && a.getAttribute('href') !== 'javascript:void(0)') {
                    closeMobileMenu();
                }
            });
        });

        function syncHeaderPadding() {
            document.body.style.paddingTop = headerWrapper.offsetHeight + 'px';
        }
        window.addEventListener('load', syncHeaderPadding);
        window.addEventListener('resize', syncHeaderPadding);
        syncHeaderPadding();

        // ---------- Status jam pelayanan ----------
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

        // ---------- Lightbox Peta Wilayah ----------
        (function () {
            const openBtn = document.getElementById('open-map-lightbox');
            const closeBtn = document.getElementById('close-map-lightbox');
            const lb = document.getElementById('map-lightbox');
            if (!openBtn || !lb) return;

            function openLb() {
                lb.classList.add('open');
                lb.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeLb() {
                lb.classList.remove('open');
                lb.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            openBtn.addEventListener('click', openLb);
            closeBtn.addEventListener('click', closeLb);
            lb.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && lb.classList.contains('open')) closeLb();
            });
        })();

        // ---------- Reveal on scroll ----------
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('in'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            els.forEach(el => io.observe(el));
        })();
    </script>
</body>
</html>
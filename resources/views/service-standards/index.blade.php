@php
    $settings  = $settings  ?? \App\Models\SiteSetting::allAsArray();
    $cover     = $cover     ?? \App\Support\ServiceStandards::cover();
    $standards = $standards ?? \App\Support\ServiceStandards::all();

    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';

    $waNumberDisplay = $settings['whatsapp_display'] ?? '+62 813-9691-6426';
    $waLink          = $settings['whatsapp'] ?? 'https://wa.me/6281396916426';

    $coverImgUrl = !empty($cover['image'])
        ? (str_starts_with($cover['image'], 'http') ? $cover['image'] : asset('storage/' . ltrim($cover['image'], '/')))
        : asset('images/standar-pelayanan-publik-cover.png');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Standar Layanan - {{ $namaPuskesmas }}</title>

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
            --ease: cubic-bezier(.22, 1, .36, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: var(--bg-light); color: #333; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }

        /* =========================================================
           HEADER (TOP BAR + NAVBAR)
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

        /* =========================================================
           ANIMASI REVEAL
        ========================================================= */
        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .7s var(--ease), transform .7s var(--ease); }
        .reveal.in { opacity: 1; transform: none; }

        /* =========================================================
           HERO BANNER
        ========================================================= */
        .page-hero {
            position: relative;
            background:
                radial-gradient(circle at 86% 18%, rgba(14, 165, 233, 0.38), transparent 48%),
                radial-gradient(circle at 12% 90%, rgba(255, 204, 0, 0.14), transparent 42%),
                linear-gradient(135deg, #047857 0%, #065f46 55%, #022c22 100%);
            color: #ffffff;
            padding: 48px 5% 66px;
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            right: -70px;
            bottom: -110px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(255, 204, 0, 0.08);
            pointer-events: none;
        }
        .page-hero-container {
            max-width: 1120px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .breadcrumb-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(6px);
            padding: 4px 13px;
            border-radius: 999px;
            margin-bottom: 14px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .breadcrumb-nav a { color: #fef08a; text-decoration: none; font-weight: 600; }
        .breadcrumb-nav span { color: rgba(255, 255, 255, 0.85); }
        .page-hero h1 {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(24px, 3.4vw, 38px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 8px;
        }
        .page-hero p {
            max-width: 740px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.6;
        }

        /* =========================================================
           BAR NAVIGASI CEPAT ANTAR STANDAR LAYANAN
        ========================================================= */
        .quick-pills-wrap {
            max-width: 1120px;
            margin: -28px auto 0;
            padding: 0 5%;
            position: relative;
            z-index: 15;
        }
        .quick-pills-bar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid #d1fae5;
            border-radius: 18px;
            padding: 14px 18px;
            box-shadow: 0 14px 32px rgba(4, 120, 87, 0.12);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .quick-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: var(--ink);
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.25s var(--ease);
        }
        .quick-pill i {
            color: var(--primary-color);
            font-size: 11.5px;
        }
        .quick-pill:hover,
        .quick-pill.active {
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 6px 14px rgba(4, 120, 87, 0.24);
            transform: translateY(-1px);
        }
        .quick-pill:hover i,
        .quick-pill.active i {
            color: var(--accent-color);
        }

        /* =========================================================
           KONTEN UTAMA (SAMPUL UTAMA + 9 POSTER A4 EYECATCHING)
        ========================================================= */
        .standards-section {
            position: relative;
            padding: 44px 5% 84px;
            background:
                radial-gradient(circle at 8% 12%, rgba(16, 185, 129, 0.06), transparent 34%),
                radial-gradient(circle at 92% 45%, rgba(14, 165, 233, 0.06), transparent 36%),
                var(--bg-light);
        }
        .standards-container {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 44px;
        }

        /* Kartu Unit & Sampul yang Lebih Eyecatching */
        .standard-card {
            scroll-margin-top: 132px;
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 32px 34px 36px;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .standard-card:hover {
            border-color: #a7f3d0;
            box-shadow: 0 18px 42px rgba(4, 120, 87, 0.1);
        }
        .standard-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
            opacity: 0.85;
        }
        /* Variasi Kartu Sampul Utama di Paling Atas */
        .standard-card.is-cover {
            background: linear-gradient(165deg, #ffffff 0%, #f0fdf4 65%, #fffbeb 100%);
            border: 1.5px solid #a7f3d0;
            box-shadow: 0 18px 46px rgba(4, 120, 87, 0.12);
        }
        .standard-card.is-cover::before {
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color), var(--sky));
        }
        @media (max-width: 640px) {
            .standard-card { padding: 24px 18px 28px; }
        }

        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }
        .section-header-left {
            max-width: 720px;
        }
        .badge-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--primary-color);
            background: rgba(4, 120, 87, 0.1);
            padding: 4px 12px;
            border-radius: 999px;
        }
        .unit-number-pill {
            display: inline-flex;
            align-items: center;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .section-heading {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(23px, 2.7vw, 31px);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
        }
        .section-heading::after {
            content: '';
            display: block;
            width: 52px;
            height: 3.5px;
            border-radius: 4px;
            margin-top: 8px;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
        }
        .section-subdesc {
            font-size: 14px;
            font-weight: 400;
            color: #475569;
            margin-top: 12px;
            line-height: 1.65;
        }

        .standard-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-std {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s var(--ease);
            border: 1px solid transparent;
        }
        .btn-std.zoom {
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.22);
        }
        .btn-std.zoom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(4, 120, 87, 0.3);
        }
        .btn-std.download {
            background: #ffffff;
            color: var(--primary-dark);
            border-color: #a7f3d0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .btn-std.download:hover {
            background: var(--mint);
            border-color: #34d399;
            transform: translateY(-2px);
        }

        /* Poster Ukuran A4 (Rasio 210 / 297 = 1 : 1.414) */
        .poster-a4-stage {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .poster-a4-trigger {
            position: relative;
            width: 100%;
            max-width: 740px;
            aspect-ratio: 210 / 297;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 0;
            cursor: zoom-in;
            display: block;
            border-radius: 18px;
            overflow: hidden;
            box-shadow:
                0 22px 50px rgba(4, 120, 87, 0.14),
                0 6px 18px rgba(15, 23, 42, 0.07);
            transition: transform 0.38s var(--ease), box-shadow 0.38s var(--ease), border-color 0.38s ease;
        }
        .poster-a4-trigger:hover {
            transform: translateY(-5px) scale(1.006);
            border-color: #34d399;
            box-shadow:
                0 30px 64px rgba(4, 120, 87, 0.22),
                0 10px 24px rgba(15, 23, 42, 0.11);
        }
        .poster-a4-trigger img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .zoom-hint-pill {
            position: absolute;
            right: 16px;
            bottom: 16px;
            background: rgba(4, 120, 87, 0.92);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
            backdrop-filter: blur(4px);
        }

        /* Placeholder jika admin belum mengunggah poster A4 layanan tertentu */
        .poster-a4-placeholder {
            width: 100%;
            max-width: 740px;
            aspect-ratio: 210 / 297;
            border-radius: 18px;
            border: 2px dashed #a7f3d0;
            background: linear-gradient(160deg, #ffffff 0%, #f0fdf4 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 32px;
            color: var(--muted);
        }
        .poster-a4-placeholder .ph-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: var(--mint);
            color: var(--primary-color);
            font-size: 30px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 18px rgba(4, 120, 87, 0.12);
        }
        .poster-a4-placeholder h4 {
            font-family: 'League Spartan', sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .poster-a4-placeholder p {
            font-size: 13px;
            max-width: 380px;
            line-height: 1.6;
        }

        .poster-caption {
            margin-top: 15px;
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 600;
            text-align: center;
        }

        /* Lightbox Fullscreen untuk Semua Poster */
        .std-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(2, 44, 34, 0.92);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .std-lightbox.open {
            display: flex;
        }
        .std-lb-box {
            max-width: min(94vw, 760px);
            max-height: 94vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .std-lb-box img {
            max-width: 100%;
            max-height: 86vh;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }
        .std-lb-caption {
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            margin-top: 10px;
            text-align: center;
        }
        .std-lb-close {
            position: fixed;
            top: 18px;
            right: 18px;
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
        .std-lb-close:hover {
            background: var(--primary-color);
            transform: scale(1.08);
        }

        /* =========================================================
           FOOTER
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
        .footer-logo-group img { height: 72px; width: auto; }
        .footer-title { font-size: 20px; font-weight: 800; line-height: 1.25; margin-bottom: 8px; color: #ffffff; }
        .footer-sub-title { font-size: 14px; letter-spacing: 1px; font-weight: 600; color: rgba(255, 255, 255, 0.8); }
        .footer-address { font-size: 13.5px; margin-top: 8px; color: rgba(255, 255, 255, 0.75); line-height: 1.6; }
        .footer-contact-item { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .footer-contact-item a, .footer-contact-item span { color: rgba(255, 255, 255, 0.85); text-decoration: none; font-size: 12.5px; }
        .footer-contact-item i {
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18); min-width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: var(--accent-color); font-size: 12px;
        }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 6px; }
        .footer-links a { color: rgba(255, 255, 255, 0.75); text-decoration: none; font-size: 12.5px; }
        .footer-links a:hover { color: var(--accent-color); }
        .visitor-stats { list-style: none; background: rgba(0, 0, 0, 0.18); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 12px 14px; }
        .visitor-stats li { display: flex; justify-content: space-between; margin-bottom: 6px; border-bottom: 1px dashed rgba(255, 255, 255, 0.12); padding-bottom: 4px; font-size: 12px; color: rgba(255, 255, 255, 0.8); }
        .visitor-stats li:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .visitor-stats .val { color: var(--accent-color); font-weight: 700; font-family: 'Courier New', Courier, monospace; }
        .footer-bottom { border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: 28px; padding-top: 14px; text-align: center; font-size: 11.5px; color: rgba(255, 255, 255, 0.6); }
        .footer-bottom a { color: rgba(255, 255, 255, 0.45); text-decoration: none; margin-left: 10px; }
    </style>
</head>

<body>
    {{-- HEADER --}}
    <header class="header-wrapper" id="header-wrapper">
        <div class="top-bar">
            <div class="top-left">
                <i class="fa-solid fa-phone"></i>
                <span>{{ $settings['phone'] ?? '(0286) 5986981' }}</span>
                <span class="divider">|</span>
                <i class="fa-solid fa-envelope"></i>
                <span>{{ $settings['email'] ?? 'puskesmas.madukara1@gmail.com' }}</span>
                <span class="divider">|</span>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" title="WhatsApp" class="social-icon wa"><i class="fa-brands fa-whatsapp"></i></a>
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

                {{-- Dropdown Standar Layanan hanya memuat 9 unit layanan (tanpa poster sampul utama) --}}
                <li class="nav-item dropdown-toggle">
                    <a href="javascript:void(0)"><span>Standar Layanan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                    <ul class="dropdown-menu">
                        @foreach ($standards as $std)
                            <li><a href="#{{ $std['slug'] }}">{{ $std['nama'] }}</a></li>
                        @endforeach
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
            </ul>
        </nav>
    </header>

    <main>
        {{-- HERO BANNER --}}
        <section class="page-hero">
            <div class="page-hero-container">
                <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Standar Layanan</span>
                </nav>
                <h1>STANDAR PELAYANAN UPTD PUSKESMAS MADUKARA 1</h1>
                <p>Informasi standar prosedur, persyaratan, waktu penyelesaian, dan biaya untuk seluruh unit pelayanan di UPTD Puskesmas Madukara 1.</p>
            </div>
        </section>

        {{-- QUICK JUMP PILLS KE-9 STANDAR LAYANAN --}}
        <div class="quick-pills-wrap">
            <div class="quick-pills-bar reveal">
                @foreach ($standards as $idx => $std)
                    <a href="#{{ $std['slug'] }}" class="quick-pill {{ $idx === 0 ? 'active' : '' }}" data-std-pill>
                        <i class="fa-solid {{ $std['icon'] }}"></i>
                        <span>{{ str_replace('Pelayanan ', '', $std['nama']) }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- KONTEN UTAMA: SAMPUL UTAMA + 9 POSTER A4 STANDAR LAYANAN --}}
        <section class="standards-section">
            <div class="standards-container">

                {{-- 0. SAMPUL UTAMA (TAMPIL SEBELUM PELAYANAN PENDAFTARAN & TIDAK MASUK DROPDOWN) --}}
                <article class="standard-card is-cover reveal">
                    <div class="section-header-row">
                        <div class="section-header-left">
                            <div class="badge-row">
                                <span class="section-badge"><i class="fa-solid fa-shield-heart"></i> STANDAR PELAYANAN PUBLIK</span>
                                <span class="unit-number-pill">9 UNIT LAYANAN</span>
                            </div>
                            <h2 class="section-heading">{{ $cover['title'] }}</h2>
                            @if (!empty($cover['description']))
                                <p class="section-subdesc">{{ $cover['description'] }}</p>
                            @endif
                        </div>

                        <div class="standard-actions">
                            <button type="button"
                                    class="btn-std zoom"
                                    data-open-lightbox
                                    data-img="{{ $coverImgUrl }}"
                                    data-caption="{{ $cover['title'] }}">
                                <i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar Poster
                            </button>
                            <a href="{{ $coverImgUrl }}" download class="btn-std download">
                                <i class="fa-solid fa-download"></i> Unduh Poster
                            </a>
                        </div>
                    </div>

                    <div class="poster-a4-stage">
                        <button type="button"
                                class="poster-a4-trigger"
                                data-open-lightbox
                                data-img="{{ $coverImgUrl }}"
                                data-caption="{{ $cover['title'] }}"
                                aria-label="Perbesar Poster {{ $cover['title'] }}">
                            <img src="{{ $coverImgUrl }}" alt="{{ $cover['title'] }}">
                            <span class="zoom-hint-pill">
                                <i class="fa-solid fa-expand"></i> Klik untuk Memperbesar
                            </span>
                        </button>
                        <p class="poster-caption">{{ $cover['title'] }}</p>
                    </div>
                </article>

                {{-- 1 - 9. MASING-MASING STANDAR LAYANAN UNIT (POSTER UKURAN A4) --}}
                @foreach ($standards as $idx => $std)
                    @php
                        $imgUrl = !empty($std['image'])
                            ? (str_starts_with($std['image'], 'http') ? $std['image'] : asset('storage/' . ltrim($std['image'], '/')))
                            : null;
                        $unitNum = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article id="{{ $std['slug'] }}" class="standard-card reveal" data-std-section>
                        <div class="section-header-row">
                            <div class="section-header-left">
                                <div class="badge-row">
                                    <span class="section-badge"><i class="fa-solid {{ $std['icon'] }}"></i> STANDAR LAYANAN</span>
                                    <span class="unit-number-pill">UNIT {{ $unitNum }}</span>
                                </div>
                                <h2 class="section-heading">{{ $std['nama'] }}</h2>
                                <p class="section-subdesc">{{ $std['description'] }}</p>
                            </div>

                            @if ($imgUrl)
                                <div class="standard-actions">
                                    <button type="button"
                                            class="btn-std zoom"
                                            data-open-lightbox
                                            data-img="{{ $imgUrl }}"
                                            data-caption="Standar {{ $std['nama'] }} - {{ $namaPuskesmas }}">
                                        <i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar Poster
                                    </button>
                                    <a href="{{ $imgUrl }}" download class="btn-std download">
                                        <i class="fa-solid fa-download"></i> Unduh Poster
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="poster-a4-stage">
                            @if ($imgUrl)
                                <button type="button"
                                        class="poster-a4-trigger"
                                        data-open-lightbox
                                        data-img="{{ $imgUrl }}"
                                        data-caption="Standar {{ $std['nama'] }} - {{ $namaPuskesmas }}"
                                        aria-label="Perbesar Poster {{ $std['nama'] }}">
                                    <img src="{{ $imgUrl }}" alt="Standar {{ $std['nama'] }}">
                                    <span class="zoom-hint-pill">
                                        <i class="fa-solid fa-expand"></i> Klik untuk Memperbesar
                                    </span>
                                </button>
                                <p class="poster-caption">Standar {{ $std['nama'] }} &mdash; UPTD Puskesmas Madukara 1</p>
                            @else
                                <div class="poster-a4-placeholder">
                                    <div class="ph-icon"><i class="fa-solid {{ $std['icon'] }}"></i></div>
                                    <h4>Poster Standar {{ $std['nama'] }}</h4>
                                    <p>Poster ukuran A4 untuk unit {{ $std['nama'] }} dapat diunggah melalui menu Standar Layanan di halaman admin.</p>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach

            </div>
        </section>
    </main>

    {{-- LIGHTBOX FULLSCREEN UNTUK SEMUA POSTER A4 --}}
    <div class="std-lightbox" id="std-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <button type="button" class="std-lb-close" id="close-std-lightbox" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="std-lb-box">
            <img id="std-lb-img" src="" alt="">
            <div class="std-lb-caption" id="std-lb-caption"></div>
        </div>
    </div>

    {{-- FOOTER --}}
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
                <div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><a href="{{ $waLink }}" target="_blank" rel="noopener">{{ $waNumberDisplay }}</a></div>

                <h3 class="sub-heading">SOSIAL MEDIA</h3>
                <div class="footer-contact-item"><i class="fa-brands fa-instagram"></i><a href="{{ $settings['instagram_url'] ?? 'https://instagram.com/puskesmasmadukara1' }}" target="_blank" rel="noopener">&#64;puskesmasmadukara1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-youtube"></i><a href="{{ $settings['youtube_url'] ?? 'https://youtube.com' }}" target="_blank" rel="noopener">Puskesmas Madukara 1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-tiktok"></i><a href="{{ $settings['tiktok_url'] ?? 'https://tiktok.com' }}" target="_blank" rel="noopener">&#64;puskesmasmadukara1</a></div>
                <div class="footer-contact-item"><i class="fa-brands fa-facebook-f"></i><a href="{{ $settings['facebook_url'] ?? 'https://facebook.com' }}" target="_blank" rel="noopener">Puskesmas Madukara 1</a></div>
            </div>

            <div class="footer-col">
                <h3>STANDAR LAYANAN</h3>
                <ul class="footer-links">
                    @foreach ($standards as $std)
                        <li><a href="#{{ $std['slug'] }}">{{ $std['nama'] }}</a></li>
                    @endforeach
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

        document.querySelectorAll('.dropdown-toggle').forEach(item => {
            item.querySelector(':scope > a').addEventListener('click', (e) => {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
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

        // ---------- Highlight Pill Aktif saat Klik & Scroll ----------
        (function () {
            const pills = document.querySelectorAll('[data-std-pill]');
            const sections = document.querySelectorAll('[data-std-section]');

            function setActivePill(hash) {
                if (!hash) return;
                pills.forEach(p => p.classList.toggle('active', p.getAttribute('href') === hash));
            }
            if (window.location.hash) setActivePill(window.location.hash);
            window.addEventListener('hashchange', () => setActivePill(window.location.hash));
            pills.forEach(p => p.addEventListener('click', () => setActivePill(p.getAttribute('href'))));

            if ('IntersectionObserver' in window && sections.length) {
                const spy = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setActivePill('#' + entry.target.id);
                        }
                    });
                }, { rootMargin: '-25% 0px -60% 0px' });
                sections.forEach(sec => spy.observe(sec));
            }
        })();

        // ---------- Lightbox Poster A4 ----------
        (function () {
            const lb       = document.getElementById('std-lightbox');
            const lbImg    = document.getElementById('std-lb-img');
            const lbCap    = document.getElementById('std-lb-caption');
            const closeBtn = document.getElementById('close-std-lightbox');
            if (!lb) return;

            document.querySelectorAll('[data-open-lightbox]').forEach(btn => {
                btn.addEventListener('click', () => {
                    lbImg.src = btn.getAttribute('data-img');
                    lbCap.textContent = btn.getAttribute('data-caption') || '';
                    lb.classList.add('open');
                    lb.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                });
            });

            function closeLb() {
                lb.classList.remove('open');
                lb.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            if (closeBtn) closeBtn.addEventListener('click', closeLb);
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
            }, { threshold: 0.08 });
            els.forEach(el => io.observe(el));
        })();
    </script>
</body>
</html>
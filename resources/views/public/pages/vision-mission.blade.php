@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $profile  = $profile ?? \App\Models\Profile::first();

    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';

    $visiText  = !empty($settings['vision'])
        ? $settings['vision']
        : (!empty($profile->vision) ? $profile->vision : 'TERWUJUDNYA MADUKARA SEHAT DAN MANDIRI');

    $mottoText = !empty($settings['motto'])
        ? trim($settings['motto'], " \t\n\r\0\x0B\"“”")
        : (!empty($profile->motto) ? trim($profile->motto, " \t\n\r\0\x0B\"“”") : 'SATU TEKAD BERIKAN PELAYANAN TERBAIK');

    $defaultMisi = "1. MENINGKATKAN DERAJAT KESEHATAN MASYARAKAT\n2. MENINGKATKAN KUALITAS PELAYANAN PUBLIK";
    $rawMisi     = !empty($settings['mission'])
        ? $settings['mission']
        : (!empty($profile->mission) ? $profile->mission : $defaultMisi);

    $misiLines = array_values(array_filter(array_map(function ($line) {
        return trim(preg_replace('/^\d+[\.\)\-]\s*/', '', trim($line)));
    }, preg_split('/\R+/', $rawMisi))));

    $defaultValues = "TELITI: Bahwa setiap petugas Puskesmas cermat, memperhatikan detail dan berhati-hati dalam melaksanakan tugas\nORIENTASI PELANGGAN: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memperhatikan kebutuhan pelanggan sehingga memuaskan pelanggan\nPROFESIONAL: Bahwa setiap petugas Puskesmas menguasai ilmu pada bidangnya dan bekerja sesuai standar\nSANTUN: Bahwa setiap petugas Puskesmas halus dan baik budi bahasa serta tingkah laku (Minimal memberikan salam, senyum dan sapa)\nMANTAP: Bahwa setiap petugas Puskesmas memiliki keteguhan hati dalam memberikan pelayanan\nAMAN: Bahwa setiap petugas Puskesmas aman dan terlindungi dalam memberikan pelayanan, aman dan terlindungi dari bahaya dan resiko\nRAPIH: Bahwa setiap petugas Puskesmas dalam memberikan pelayanan memiliki pembiasaan resik/rawat terhadap alat dan daerah kerja sehingga terjaga dalam kondisi yang baik\nTERENCANA: Bahwa setiap petugas Puskesmas dalam melaksanakan kegiatan dilakukan dengan perencanaan yang baik";
    $rawValues     = !empty($settings['values'])
        ? $settings['values']
        : (!empty($profile->values) ? $profile->values : $defaultValues);

    $tataNilaiList = [];
    foreach (preg_split('/\R+/', $rawValues) as $row) {
        $row = trim($row);
        if ($row === '') continue;
        if (str_contains($row, ':')) {
            [$label, $desc] = explode(':', $row, 2);
            $tataNilaiList[] = ['title' => trim($label), 'desc' => trim($desc)];
        } else {
            $tataNilaiList[] = ['title' => $row, 'desc' => ''];
        }
    }

    $posterImg = !empty($settings['visi_misi_image'])
        ? asset('storage/' . $settings['visi_misi_image'])
        : asset('images/visi-misi-madukara1.jpg');
    $posterCaption = $settings['visi_misi_caption'] ?? 'Poster Visi, Misi, Tata Nilai dan Motto UPTD Puskesmas Madukara 1';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi, Misi &amp; Motto - {{ $namaPuskesmas }}</title>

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
        .reveal { opacity: 0; transform: translateY(20px); transition: opacity .7s var(--ease), transform .7s var(--ease); transition-delay: var(--d, 0ms); }
        .reveal.in { opacity: 1; transform: none; }

        /* =========================================================
           HERO BANNER HALAMAN VISI MISI
        ========================================================= */
        .page-hero {
            position: relative;
            background: radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.35), transparent 50%),
                        linear-gradient(135deg, #047857 0%, #065f46 55%, #022c22 100%);
            color: #ffffff;
            padding: 48px 5% 74px;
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
            max-width: 1240px;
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
        .breadcrumb-nav a:hover { text-decoration: underline; }
        .breadcrumb-nav span { color: rgba(255, 255, 255, 0.85); }

        .page-hero h1 {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(24px, 3.4vw, 38px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }
        .page-hero p {
            max-width: 700px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.6;
        }

        /* =========================================================
           MOTTO RIBBON (PROPORSIONAL & ELEGAN)
        ========================================================= */
        .motto-floating-wrap {
            max-width: 1240px;
            margin: -38px auto 0;
            padding: 0 5%;
            position: relative;
            z-index: 10;
        }
        .motto-banner-card {
            background: linear-gradient(125deg, #ffffff 0%, #f0fdf4 70%, #fefce8 100%);
            border: 1px solid #a7f3d0;
            border-radius: 16px;
            padding: 16px 24px;
            box-shadow: 0 12px 28px rgba(4, 120, 87, 0.11);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            position: relative;
            overflow: hidden;
        }
        .motto-banner-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, var(--primary-color), var(--accent-color));
        }
        .motto-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .motto-icon-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: var(--accent-color);
            display: grid;
            place-items: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(4, 120, 87, 0.2);
        }
        .motto-tag {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--primary-color);
            margin-bottom: 2px;
        }
        .motto-quote {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(16px, 2vw, 21px);
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.01em;
            line-height: 1.25;
        }
        .motto-quote span {
            color: var(--primary-color);
        }

        /* =========================================================
           KONTEN UTAMA VISI, MISI, POSTER & TATA NILAI
        ========================================================= */
        .vm-section {
            padding: 34px 5% 70px;
        }
        .vm-container {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        /* Split Utama: Kiri Visi + Misi, Kanan Poster */
        .vm-main-grid {
            display: grid;
            grid-template-columns: 1.28fr 0.82fr;
            gap: 26px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .vm-main-grid {
                grid-template-columns: 1fr;
            }
        }

        .vm-left-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* Kartu Standar yang Seragam untuk VISI & MISI */
        .unified-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 26px 28px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .unified-card:hover {
            border-color: #a7f3d0;
            box-shadow: var(--shadow-md);
        }
        @media (max-width: 640px) {
            .unified-card { padding: 20px 18px; }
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
            background: rgba(4, 120, 87, 0.09);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 9px;
        }
        .card-heading {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(19px, 2.1vw, 23px);
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 14px;
            line-height: 1.25;
        }
        .card-heading::after {
            content: '';
            display: block;
            width: 42px;
            height: 3px;
            border-radius: 4px;
            margin-top: 7px;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
        }

        /* Kotak Isi VISI (Selaras dengan Kotak Misi) */
        .visi-highlight-box {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 60%, #f0f9ff 100%);
            border: 1px solid #a7f3d0;
            border-left: 4px solid var(--primary-color);
            border-radius: 14px;
            transition: all 0.3s var(--ease);
        }
        .visi-highlight-box:hover {
            transform: translateX(4px);
            background: #ffffff;
            border-color: #34d399;
            box-shadow: 0 8px 20px rgba(4, 120, 87, 0.09);
        }
        .visi-badge-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            font-size: 16px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 5px 12px rgba(4, 120, 87, 0.2);
        }
        .visi-statement-text {
            font-size: clamp(15px, 1.6vw, 17.5px);
            font-weight: 700;
            color: var(--ink);
            line-height: 1.45;
            letter-spacing: 0.01em;
        }
        .visi-sub-note {
            margin-top: 12px;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }

        /* Kotak Isi MISI (Desain Senada & Proporsional) */
        .misi-list {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }
        .misi-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 100%);
            border: 1px solid #d1fae5;
            border-left: 4px solid var(--teal);
            border-radius: 14px;
            transition: all 0.3s var(--ease);
        }
        .misi-item:hover {
            transform: translateX(4px);
            background: #ffffff;
            border-color: #34d399;
            box-shadow: 0 8px 20px rgba(4, 120, 87, 0.09);
        }
        .misi-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            font-family: 'League Spartan', sans-serif;
            font-size: 15px;
            font-weight: 800;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(4, 120, 87, 0.18);
        }
        .misi-text {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.45;
        }

        /* Kartu Poster Resmi di Kolom Kanan */
        .poster-card {
            background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            padding: 14px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease);
        }
        .poster-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }
        .poster-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4.15;
            border-radius: 13px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            cursor: zoom-in;
            display: block;
            padding: 0;
        }
        .poster-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
            transition: transform 0.5s var(--ease);
        }
        .poster-frame:hover img {
            transform: scale(1.025);
        }
        .poster-zoom-badge {
            position: absolute;
            right: 10px;
            bottom: 10px;
            background: rgba(4, 120, 87, 0.92);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            backdrop-filter: blur(4px);
        }
        .poster-caption {
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            line-height: 1.4;
        }

        /* =========================================================
           TATA NILAI (TOP SMART) — DESAIN KARTU KREATIF & INTERAKTIF
        ========================================================= */
        .tata-nilai-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px 30px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            scroll-margin-top: 130px;
        }
        @media (max-width: 640px) {
            .tata-nilai-card { padding: 20px 18px; }
        }
        .top-smart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }
        .top-smart-pills {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(135deg, #047857, #0f766e);
            padding: 7px 14px;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(4, 120, 87, 0.18);
        }
        .top-smart-pills span {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.15);
            color: var(--accent-color);
            font-family: 'League Spartan', sans-serif;
            font-size: 13px;
            font-weight: 800;
            display: grid;
            place-items: center;
        }
        .top-smart-pills .sep {
            width: 8px;
            background: transparent;
            color: rgba(255, 255, 255, 0.5);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }
        @media (max-width: 1024px) {
            .values-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .values-grid { grid-template-columns: 1fr; }
        }

        /* Palet Warna Aksen Dinamis untuk 8 Kartu TOP SMART */
        .value-box {
            --card-accent: #047857;
            --card-accent-2: #10b981;
            --card-soft: #ecfdf5;
            --card-border: #a7f3d0;

            background: linear-gradient(165deg, #ffffff 45%, var(--card-soft) 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 16px 18px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease), border-color 0.3s ease;
        }
        .value-box:nth-child(8n+1) { --card-accent: #047857; --card-accent-2: #10b981; --card-soft: #ecfdf5; --card-border: #6ee7b7; }
        .value-box:nth-child(8n+2) { --card-accent: #0284c7; --card-accent-2: #38bdf8; --card-soft: #f0f9ff; --card-border: #7dd3fc; }
        .value-box:nth-child(8n+3) { --card-accent: #4f46e5; --card-accent-2: #818cf8; --card-soft: #eef2ff; --card-border: #a5b4fc; }
        .value-box:nth-child(8n+4) { --card-accent: #e11d48; --card-accent-2: #fb7185; --card-soft: #fff1f2; --card-border: #fda4af; }
        .value-box:nth-child(8n+5) { --card-accent: #d97706; --card-accent-2: #fbbf24; --card-soft: #fffbeb; --card-border: #fcd34d; }
        .value-box:nth-child(8n+6) { --card-accent: #0d9488; --card-accent-2: #2dd4bf; --card-soft: #f0fdfa; --card-border: #5eead4; }
        .value-box:nth-child(8n+7) { --card-accent: #7c3aed; --card-accent-2: #a78bfa; --card-soft: #f5f3ff; --card-border: #c4b5fd; }
        .value-box:nth-child(8n+8) { --card-accent: #0891b2; --card-accent-2: #22d3ee; --card-soft: #ecfeff; --card-border: #67e8f9; }

        /* Garis Gradien Atas */
        .value-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-accent), var(--card-accent-2));
        }

        /* Watermark Huruf Raksasa Transparan di Pojok Kanan Bawah */
        .value-watermark {
            position: absolute;
            right: 8px;
            bottom: -14px;
            font-family: 'League Spartan', sans-serif;
            font-size: 74px;
            font-weight: 800;
            line-height: 1;
            color: var(--card-accent);
            opacity: 0.065;
            pointer-events: none;
            user-select: none;
            transition: transform 0.35s var(--ease), opacity 0.35s ease;
        }

        .value-box:hover {
            transform: translateY(-5px);
            border-color: var(--card-border);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
        }
        .value-box:hover .value-watermark {
            transform: scale(1.1) rotate(-4deg);
            opacity: 0.11;
        }

        .value-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }
        .value-letter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .value-initial {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--card-accent), var(--card-accent-2));
            color: #ffffff;
            font-family: 'League Spartan', sans-serif;
            font-size: 16px;
            font-weight: 800;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        }
        .value-box h3 {
            font-size: 13px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.25;
            letter-spacing: 0.01em;
        }
        .value-step-num {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--card-accent);
            background: #ffffff;
            border: 1px solid var(--card-border);
            padding: 2px 7px;
            border-radius: 999px;
            flex-shrink: 0;
        }
        .value-box p {
            font-size: 12.2px;
            color: #475569;
            line-height: 1.58;
            position: relative;
            z-index: 2;
        }

        /* Lightbox Zoom Poster */
        .poster-lightbox {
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
        .poster-lightbox.open {
            display: flex;
        }
        .poster-lb-box {
            max-width: min(94vw, 760px);
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .poster-lb-box img {
            max-width: 100%;
            max-height: 82vh;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .poster-lb-caption {
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            margin-top: 12px;
            text-align: center;
        }
        .poster-lb-close {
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
        .poster-lb-close:hover {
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
        {{-- HERO BANNER --}}
        <section class="page-hero">
            <div class="page-hero-container">
                <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Tentang Kami</span>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Visi Misi dan Motto</span>
                </nav>
                <h1>{{ $settings['visi_misi_title'] ?? 'VISI, MISI DAN MOTTO UPTD PUSKESMAS MADUKARA 1' }}</h1>
                <p>{{ $settings['visi_misi_subtitle'] ?? 'Komitmen arah tujuan dan nilai dasar pelayanan UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara.' }}</p>
            </div>
        </section>

        {{-- MOTTO HIGHLIGHT BANNER --}}
        <div class="motto-floating-wrap">
            <div class="motto-banner-card reveal">
                <div class="motto-left">
                    <div class="motto-icon-badge">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <span class="motto-tag">Motto Pelayanan</span>
                        <div class="motto-quote">
                            <span>&ldquo;</span> {{ $mottoText }} <span>&rdquo;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KONTEN UTAMA: VISI, MISI, POSTER & TATA NILAI --}}
        <section class="vm-section">
            <div class="vm-container">

                <div class="vm-main-grid">
                    {{-- KOLOM KIRI: VISI & MISI (DESAIN SERAGAM & PROPORSIONAL) --}}
                    <div class="vm-left-stack">
                        {{-- VISI --}}
                        <div class="unified-card reveal">
                            <span class="section-badge"><i class="fa-solid fa-eye"></i> Arah Tujuan</span>
                            <h2 class="card-heading">Visi UPTD Puskesmas Madukara 1</h2>

                            <div class="visi-highlight-box">
                                <div class="visi-badge-icon">
                                    <i class="fa-solid fa-compass"></i>
                                </div>
                                <div class="visi-statement-text">{{ $visiText }}</div>
                            </div>

                            <p class="visi-sub-note">
                                Menjadi pedoman utama seluruh jajaran UPTD Puskesmas Madukara 1 dalam mewujudkan masyarakat Kecamatan Madukara yang sehat, peduli, dan mandiri.
                            </p>
                        </div>

                        {{-- MISI --}}
                        <div class="unified-card reveal" style="--d: 90ms;">
                            <span class="section-badge"><i class="fa-solid fa-bullseye"></i> Langkah Strategis</span>
                            <h2 class="card-heading">Misi UPTD Puskesmas Madukara 1</h2>

                            <div class="misi-list">
                                @foreach ($misiLines as $idx => $misi)
                                    <div class="misi-item">
                                        <span class="misi-num">{{ $idx + 1 }}</span>
                                        <div class="misi-text">{{ $misi }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: POSTER VISI, MISI, TATA NILAI & MOTTO --}}
                    <div class="poster-card reveal" style="--d: 140ms;">
                        <button type="button" class="poster-frame" id="open-poster-lightbox" aria-label="Perbesar Poster Visi Misi">
                            <img src="{{ $posterImg }}" alt="{{ $posterCaption }}">
                            <span class="poster-zoom-badge">
                                <i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar Poster
                            </span>
                        </button>
                        <p class="poster-caption">{{ $posterCaption }}</p>
                    </div>
                </div>

                {{-- TATA NILAI (TOP SMART) --}}
                @if (!empty($tataNilaiList))
                    <div class="tata-nilai-card reveal" id="tata-nilai">
                        <div class="top-smart-header">
                            <div>
                                <span class="section-badge"><i class="fa-solid fa-star"></i> Budaya Kerja &amp; Integritas</span>
                                <h2 class="card-heading" style="margin-bottom: 0;">Tata Nilai UPTD Puskesmas Madukara 1</h2>
                            </div>
                            <div class="top-smart-pills" aria-label="TOP SMART">
                                <span>T</span><span>O</span><span>P</span>
                                <span class="sep">&bull;</span>
                                <span>S</span><span>M</span><span>A</span><span>R</span><span>T</span>
                            </div>
                        </div>

                        <div class="values-grid">
                            @foreach ($tataNilaiList as $idx => $item)
                                @php $initial = mb_strtoupper(mb_substr($item['title'], 0, 1)); @endphp
                                <div class="value-box">
                                    <span class="value-watermark" aria-hidden="true">{{ $initial }}</span>
                                    <div>
                                        <div class="value-head">
                                            <div class="value-letter-group">
                                                <span class="value-initial">{{ $initial }}</span>
                                                <h3>{{ $item['title'] }}</h3>
                                            </div>
                                            <span class="value-step-num">#{{ $idx + 1 }}</span>
                                        </div>
                                        @if (!empty($item['desc']))
                                            <p>{{ $item['desc'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </section>
    </main>

    {{-- LIGHTBOX ZOOM POSTER --}}
    <div class="poster-lightbox" id="poster-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <button type="button" class="poster-lb-close" id="close-poster-lightbox" aria-label="Tutup Poster">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="poster-lb-box">
            <img src="{{ $posterImg }}" alt="{{ $posterCaption }}">
            <div class="poster-lb-caption">{{ $posterCaption }}</div>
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

        // ---------- Lightbox Poster Visi Misi ----------
        (function () {
            const openBtn = document.getElementById('open-poster-lightbox');
            const closeBtn = document.getElementById('close-poster-lightbox');
            const lb = document.getElementById('poster-lightbox');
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
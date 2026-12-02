@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();

    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';

    $waNumberDisplay = $settings['whatsapp_display'] ?? '+62 813-9691-6426';
    $waLink          = $settings['whatsapp'] ?? 'https://wa.me/6281396916426';

    // Ambil data langsung dari App\Support\OperatingHours (satu sumber dengan Admin & Welcome)
    $rawClusters = \App\Support\OperatingHours::all();

    $subtitleMap = [
        'Klaster 2'      => 'Kesehatan Ibu, Anak & Remaja',
        'Klaster 3'      => 'Kesehatan Usia Dewasa & Lansia',
        'Klaster 4'      => 'Penanggulangan Penyakit Menular & Kesling',
        'Lintas Klaster' => 'Pelayanan Penunjang, Gawat Darurat & Rawat Inap',
    ];

    $themeMap = [
        'pink'   => 'rose',
        'rose'   => 'rose',
        'merah'  => 'rose',
        'biru'   => 'sky',
        'sky'    => 'sky',
        'oranye' => 'amber',
        'kuning' => 'amber',
        'amber'  => 'amber',
        'hijau'  => 'emerald',
        'teal'   => 'emerald',
    ];

    $defaultIconMap = [
        'Klaster 2'      => 'fa-person-breastfeeding',
        'Klaster 3'      => 'fa-user-doctor',
        'Klaster 4'      => 'fa-shield-virus',
        'Lintas Klaster' => 'fa-kit-medical',
    ];

    $klasterPelayanan = [];
    foreach ($rawClusters as $idx => $c) {
        $namaKlaster = $c['nama'] ?? ('Klaster ' . ($idx + 1));
        $slugId      = !empty($c['id']) ? \Illuminate\Support\Str::slug($c['id']) : \Illuminate\Support\Str::slug($namaKlaster);
        $warnaKey    = strtolower($c['warna'] ?? '');
        $theme       = $themeMap[$warnaKey] ?? (['rose', 'sky', 'amber', 'emerald'][$idx % 4]);
        $iconClass   = !empty($c['icon']) && $c['icon'] !== 'fa-circle'
            ? $c['icon']
            : ($defaultIconMap[$namaKlaster] ?? 'fa-stethoscope');

        $items = [];
        foreach (($c['layanan'] ?? []) as $srv) {
            $jadwalText = $srv['jadwal'] ?? '-';
            $items[] = [
                'nama'   => $srv['nama'] ?? '',
                'jadwal' => $jadwalText,
                'tipe'   => str_contains(strtolower($jadwalText), '24 jam') ? '24jam' : 'reguler',
            ];
        }

        $klasterPelayanan[] = [
            'id'       => $slugId,
            'badge'    => $namaKlaster,
            'subtitle' => $subtitleMap[$namaKlaster] ?? 'Pelayanan Kesehatan Puskesmas Madukara 1',
            'theme'    => $theme,
            'icon'     => $iconClass,
            'items'    => $items,
        ];
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jam &amp; Jenis Pelayanan - {{ $namaPuskesmas }}</title>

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
           HERO BANNER HALAMAN LAYANAN
        ========================================================= */
        .page-hero {
            position: relative;
            background: radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.35), transparent 50%),
                        linear-gradient(135deg, #047857 0%, #065f46 55%, #022c22 100%);
            color: #ffffff;
            padding: 48px 5% 68px;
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
            max-width: 720px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.6;
        }

        /* =========================================================
           FLOATING SECTION SWITCHER (JAM PELAYANAN <-> JENIS PELAYANAN)
        ========================================================= */
        .quick-nav-wrap {
            max-width: 1240px;
            margin: -30px auto 0;
            padding: 0 5%;
            position: relative;
            z-index: 15;
        }
        .quick-nav-bar {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 16px;
            padding: 10px 14px;
            box-shadow: 0 12px 28px rgba(4, 120, 87, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .quick-jump-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .quick-jump-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            color: var(--ink);
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.25s var(--ease);
        }
        .quick-jump-btn i {
            color: var(--primary-color);
            font-size: 14px;
        }
        .quick-jump-btn:hover,
        .quick-jump-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.22);
        }
        .quick-jump-btn:hover i,
        .quick-jump-btn.active i {
            color: var(--accent-color);
        }
        .live-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 8px 14px;
            border-radius: 11px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--primary-dark);
        }

        /* =========================================================
           KONTEN UTAMA
        ========================================================= */
        .service-main-section {
            padding: 36px 5% 74px;
        }
        .service-container {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 34px;
        }

        .anchor-target {
            scroll-margin-top: 132px;
        }

        .unified-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 30px 32px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
        }
        @media (max-width: 640px) {
            .unified-card { padding: 22px 18px; }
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
            font-size: clamp(21px, 2.3vw, 26px);
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 10px;
            line-height: 1.25;
        }
        .card-heading::after {
            content: '';
            display: block;
            width: 46px;
            height: 3.5px;
            border-radius: 4px;
            margin-top: 7px;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
        }
        .card-desc {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 22px;
        }

        /* =========================================================
           BAGIAN 1: JAM PELAYANAN & PENDAFTARAN
        ========================================================= */
        .hours-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.95fr 0.85fr;
            gap: 20px;
            align-items: stretch;
        }
        @media (max-width: 1024px) {
            .hours-grid { grid-template-columns: 1fr; }
        }

        .reg-hours-card {
            background: linear-gradient(155deg, #f0fdf4 0%, #ffffff 65%, #fffbeb 100%);
            border: 1.5px solid #a7f3d0;
            border-radius: 18px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .reg-hours-head {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 16px;
        }
        .reg-clock-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: var(--accent-color);
            font-size: 20px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 6px 15px rgba(4, 120, 87, 0.22);
        }
        .reg-hours-head h3 {
            font-family: 'League Spartan', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
        }
        .reg-hours-head span {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }

        .schedule-rows {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .schedule-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .schedule-row:hover {
            transform: translateX(3px);
            border-color: #34d399;
        }
        .schedule-day {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
        }
        .schedule-day i {
            color: var(--primary-color);
            font-size: 12px;
        }
        .schedule-time {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--primary-dark);
            background: var(--mint);
            border: 1px solid #a7f3d0;
            padding: 4px 10px;
            border-radius: 8px;
        }
        .schedule-row.closed .schedule-time {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }

        .emergency-24h-card {
            background: linear-gradient(150deg, #047857 0%, #065f46 60%, #0f766e 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 28px rgba(4, 120, 87, 0.2);
        }
        .emergency-24h-card::after {
            content: '\f0f9';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: -12px;
            bottom: -18px;
            font-size: 105px;
            color: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }
        .badge-24h {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: var(--accent-color);
            color: #022c22;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
            width: fit-content;
        }
        .emergency-24h-card h3 {
            font-family: 'League Spartan', sans-serif;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
        }
        .emergency-24h-card p {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .list-24h {
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
            z-index: 2;
        }
        .item-24h {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.13);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
            padding: 9px 13px;
            border-radius: 11px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .item-24h span.tag {
            font-size: 11px;
            font-weight: 800;
            color: #fef08a;
        }

        .jkn-contact-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .jkn-box {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border: 1px solid #bae6fd;
            border-radius: 14px;
            padding: 15px;
        }
        .jkn-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #0369a1;
            background: #ffffff;
            border: 1px solid #7dd3fc;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .jkn-box h4 {
            font-size: 14px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 4px;
        }
        .jkn-box p {
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }
        .wa-info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 15px;
        }
        .wa-info-box small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }
        .wa-btn-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            background: #16a34a;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 6px 14px rgba(22, 163, 74, 0.22);
            transition: all 0.25s ease;
        }
        .wa-btn-link:hover {
            background: #15803d;
            transform: translateY(-2px);
        }

        /* =========================================================
           BAGIAN 2: JENIS PELAYANAN PER KLASTER
        ========================================================= */
        .jenis-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }
        .cluster-filter-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-tab-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .filter-tab-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: var(--mint);
        }
        .filter-tab-btn.active {
            background: var(--primary-color);
            color: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 5px 14px rgba(4, 120, 87, 0.22);
        }

        .service-search-box {
            position: relative;
            width: 280px;
            max-width: 100%;
        }
        .service-search-box input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            font-size: 12.5px;
            outline: none;
            background: #f8fafc;
            transition: all 0.25s ease;
        }
        .service-search-box input:focus {
            background: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.12);
        }
        .service-search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 12.5px;
        }

        .klaster-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .klaster-grid { grid-template-columns: 1fr; }
        }

        .klaster-box {
            --k-main: #047857;
            --k-grad: linear-gradient(135deg, #047857, #0f766e);
            --k-soft: #ecfdf5;
            --k-border: #a7f3d0;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease), border-color 0.3s ease;
        }
        .klaster-box:hover {
            transform: translateY(-4px);
            border-color: var(--k-border);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
        }
        .klaster-box.rose {
            --k-main: #be185d;
            --k-grad: linear-gradient(135deg, #be185d, #db2777);
            --k-soft: #fdf2f8;
            --k-border: #fbcfe8;
        }
        .klaster-box.sky {
            --k-main: #0369a1;
            --k-grad: linear-gradient(135deg, #0369a1, #0284c7);
            --k-soft: #f0f9ff;
            --k-border: #bae6fd;
        }
        .klaster-box.amber {
            --k-main: #b45309;
            --k-grad: linear-gradient(135deg, #b45309, #d97706);
            --k-soft: #fffbeb;
            --k-border: #fde68a;
        }
        .klaster-box.emerald {
            --k-main: #047857;
            --k-grad: linear-gradient(135deg, #047857, #0f766e);
            --k-soft: #ecfdf5;
            --k-border: #a7f3d0;
        }

        .klaster-box-header {
            background: linear-gradient(135deg, var(--k-soft) 0%, #ffffff 100%);
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .klaster-title-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .klaster-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--k-grad);
            color: #ffffff;
            font-size: 17px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
        }
        .klaster-pill-title {
            display: inline-block;
            background: var(--k-grad);
            color: #ffffff;
            font-family: 'League Spartan', sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.03em;
            padding: 4px 13px;
            border-radius: 999px;
            margin-bottom: 3px;
        }
        .klaster-subtitle {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
        }
        .klaster-count {
            font-size: 11px;
            font-weight: 700;
            color: var(--k-main);
            background: #ffffff;
            border: 1px solid var(--k-border);
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .klaster-service-list {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .service-row-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.25s ease;
        }
        .service-row-item:hover {
            background: var(--k-soft);
            border-color: var(--k-border);
            transform: translateX(3px);
        }
        @media (max-width: 520px) {
            .service-row-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 7px;
            }
        }
        .service-name-wrap {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .service-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--k-main);
            flex-shrink: 0;
        }
        .service-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.35;
        }

        /* Badge Jadwal dengan Lebar Seragam & Sejajar Rapi */
        .jadwal-chip {
            display: inline-flex;
            align-items: stretch;
            width: 215px;
            border-radius: 8px;
            overflow: hidden;
            font-size: 11.5px;
            font-weight: 700;
            flex-shrink: 0;
            border: 1px solid #cbd5e1;
        }
        .jadwal-chip .lbl {
            width: 62px;
            background: #1e3a8a;
            color: #ffffff;
            padding: 5px 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .jadwal-chip .val {
            flex: 1;
            background: #fef08a;
            color: #1e293b;
            padding: 5px 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            white-space: nowrap;
        }
        .jadwal-chip.is-24h .lbl {
            background: #047857;
        }
        .jadwal-chip.is-24h .val {
            background: #dcfce7;
            color: #065f46;
        }

        .motto-strip {
            background: linear-gradient(90deg, #047857, #0f766e, #047857);
            color: #ffffff;
            text-align: center;
            padding: 15px 20px;
            border-radius: 14px;
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(14px, 1.8vw, 17px);
            font-weight: 800;
            letter-spacing: 0.05em;
            box-shadow: 0 10px 24px rgba(4, 120, 87, 0.18);
        }
        .motto-strip span {
            color: var(--accent-color);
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
                    <span>Layanan</span>
                    <i class="fa-solid fa-chevron-right" style="font-size:10px; opacity:.7;"></i>
                    <span>Jam &amp; Jenis Pelayanan</span>
                </nav>
                <h1>JAM &amp; JENIS PELAYANAN PUSKESMAS MADUKARA 1</h1>
                <p>Informasi lengkap jam pendaftaran loket, layanan gawat darurat 24 jam, pendaftaran online Mobile JKN, serta daftar jadwal pelayanan tiap klaster.</p>
            </div>
        </section>

        {{-- FLOATING QUICK JUMP BAR --}}
        <div class="quick-nav-wrap">
            <div class="quick-nav-bar reveal">
                <div class="quick-jump-group">
                    <a href="#jam-pelayanan" class="quick-jump-btn active" data-jump-link>
                        <i class="fa-solid fa-clock"></i> Jam Pelayanan
                    </a>
                    <a href="#jenis-pelayanan" class="quick-jump-btn" data-jump-link>
                        <i class="fa-solid fa-notes-medical"></i> Jenis Pelayanan
                    </a>
                </div>

                <div class="live-status-pill">
                    <span id="status-dot-card" class="status-dot"></span>
                    <span>Status Loket Saat Ini: <strong id="status-text-card">Memeriksa...</strong></span>
                </div>
            </div>
        </div>

        {{-- KONTEN UTAMA --}}
        <section class="service-main-section">
            <div class="service-container">

                {{-- =========================================================
                     BAGIAN 1: JAM PELAYANAN (#jam-pelayanan)
                ========================================================= --}}
                <div id="jam-pelayanan" class="unified-card anchor-target reveal">
                    <span class="section-badge"><i class="fa-solid fa-clock"></i> Waktu Operasional</span>
                    <h2 class="card-heading">Jam Pelayanan &amp; Pendaftaran</h2>
                    <p class="card-desc">
                        Ketentuan jam pendaftaran loket rawat jalan, layanan kegawatdaruratan 24 jam, serta kanal pendaftaran daring di UPTD Puskesmas Madukara 1.
                    </p>

                    <div class="hours-grid">
                        {{-- Kolom 1: Jam Pendaftaran Loket --}}
                        <div class="reg-hours-card">
                            <div class="reg-hours-head">
                                <div class="reg-clock-icon">
                                    <i class="fa-regular fa-clock"></i>
                                </div>
                                <div>
                                    <h3>Jam Pendaftaran Loket</h3>
                                    <span>Pelayanan Rawat Jalan &amp; Klaster</span>
                                </div>
                            </div>

                            <div class="schedule-rows">
                                <div class="schedule-row">
                                    <span class="schedule-day"><i class="fa-solid fa-calendar-day"></i> Senin – Kamis</span>
                                    <span class="schedule-time">07.30 – 12.00 WIB</span>
                                </div>
                                <div class="schedule-row">
                                    <span class="schedule-day"><i class="fa-solid fa-calendar-day"></i> Jumat</span>
                                    <span class="schedule-time">07.30 – 10.30 WIB</span>
                                </div>
                                <div class="schedule-row">
                                    <span class="schedule-day"><i class="fa-solid fa-calendar-day"></i> Sabtu</span>
                                    <span class="schedule-time">07.30 – 11.00 WIB</span>
                                </div>
                                <div class="schedule-row closed">
                                    <span class="schedule-day"><i class="fa-solid fa-calendar-xmark" style="color:#dc2626;"></i> Minggu &amp; Libur Nasional</span>
                                    <span class="schedule-time">Tutup (Kecuali 24 Jam)</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom 2: Layanan 24 Jam --}}
                        <div class="emergency-24h-card">
                            <div>
                                <span class="badge-24h"><i class="fa-solid fa-truck-medical"></i> Siaga 24 Jam</span>
                                <h3>Pelayanan Setiap Hari 24 Jam</h3>
                                <p>
                                    Untuk kebutuhan kegawatdaruratan medis, pertolongan persalinan, dan perawatan inap tetap buka penuh selama 24 jam setiap hari.
                                </p>
                            </div>

                            <div class="list-24h">
                                <div class="item-24h">
                                    <span><i class="fa-solid fa-heart-pulse" style="color:#fef08a; margin-right:6px;"></i> Pelayanan UGD</span>
                                    <span class="tag">24 JAM</span>
                                </div>
                                <div class="item-24h">
                                    <span><i class="fa-solid fa-baby" style="color:#fef08a; margin-right:6px;"></i> Pelayanan Persalinan (PONED)</span>
                                    <span class="tag">24 JAM</span>
                                </div>
                                <div class="item-24h">
                                    <span><i class="fa-solid fa-bed-pulse" style="color:#fef08a; margin-right:6px;"></i> Pelayanan Rawat Inap</span>
                                    <span class="tag">24 JAM</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom 3: Mobile JKN & Kontak Puskesmas --}}
                        <div class="jkn-contact-card">
                            <div class="jkn-box">
                                <span class="jkn-badge"><i class="fa-solid fa-mobile-screen-button"></i> Pendaftaran Online</span>
                                <h4>Pendaftaran Melalui Mobile JKN</h4>
                                <p>
                                    Peserta JKN-KIS dapat mengambil nomor antrean pendaftaran secara online dari rumah melalui aplikasi <strong>Mobile JKN</strong> BPJS Kesehatan.
                                </p>
                            </div>

                            <div class="wa-info-box">
                                <small><i class="fa-brands fa-whatsapp"></i> Informasi Kontak Puskesmas</small>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="wa-btn-link">
                                    <i class="fa-brands fa-whatsapp" style="font-size:16px;"></i>
                                    <span>+6281396916426</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- =========================================================
                     BAGIAN 2: JENIS PELAYANAN (#jenis-pelayanan)
                ========================================================= --}}
                <div id="jenis-pelayanan" class="unified-card anchor-target reveal" style="--d: 80ms;">
                    <span class="section-badge"><i class="fa-solid fa-notes-medical"></i> Integrasi Layanan Primer</span>
                    <h2 class="card-heading">Jenis &amp; Jadwal Pelayanan Per Klaster</h2>
                    <p class="card-desc">
                        Rincian jenis layanan kesehatan beserta hari pelaksanaannya di masing-masing klaster UPTD Puskesmas Madukara 1.
                    </p>

                    {{-- Toolbar Filter Klaster & Pencarian --}}
                    <div class="jenis-toolbar">
                        <div class="cluster-filter-tabs" role="tablist">
                            <button type="button" class="filter-tab-btn active" data-filter="all">Semua Klaster</button>
                            @foreach ($klasterPelayanan as $klaster)
                                <button type="button" class="filter-tab-btn" data-filter="{{ $klaster['id'] }}">
                                    {{ $klaster['badge'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="service-search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="service-search-input" placeholder="Cari jenis layanan atau hari...">
                        </div>
                    </div>

                    {{-- Grid Klaster --}}
                    <div class="klaster-grid" id="klaster-grid">
                        @foreach ($klasterPelayanan as $klaster)
                            <div class="klaster-box {{ $klaster['theme'] }}" data-klaster-id="{{ $klaster['id'] }}">
                                <div class="klaster-box-header">
                                    <div class="klaster-title-group">
                                        <div class="klaster-icon">
                                            <i class="fa-solid {{ $klaster['icon'] }}"></i>
                                        </div>
                                        <div>
                                            <span class="klaster-pill-title">{{ $klaster['badge'] }}</span>
                                            <span class="klaster-subtitle">{{ $klaster['subtitle'] }}</span>
                                        </div>
                                    </div>
                                    <span class="klaster-count">{{ count($klaster['items']) }} Layanan</span>
                                </div>

                                <div class="klaster-service-list">
                                    @foreach ($klaster['items'] as $srv)
                                        <div class="service-row-item" data-service-item>
                                            <div class="service-name-wrap">
                                                <span class="service-dot"></span>
                                                <span class="service-name">{{ $srv['nama'] }}</span>
                                            </div>

                                            <span class="jadwal-chip {{ $srv['tipe'] === '24jam' ? 'is-24h' : '' }}">
                                                <span class="lbl">Jadwal</span>
                                                <span class="val">{{ $srv['jadwal'] }}</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- MOTTO STRIP --}}
                <div class="motto-strip reveal">
                    PUSKESMAS MADUKARA 1 &mdash; <span>&ldquo;SATU TEKAD BERIKAN PELAYANAN TERBAIK&rdquo;</span>
                </div>

            </div>
        </section>
    </main>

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

            const dotC = document.getElementById('status-dot-card');
            const textC = document.getElementById('status-text-card');
            if (dotC && textC) { dotC.style.backgroundColor = color; textC.innerText = textStatus; textC.style.color = color; }
        }
        updateJamPelayanan();
        setInterval(updateJamPelayanan, 60000);

        // ---------- Highlight tombol Quick Jump saat diklik / discroll ----------
        (function () {
            const jumpLinks = document.querySelectorAll('[data-jump-link]');
            function setActiveJump(hash) {
                jumpLinks.forEach(link => {
                    link.classList.toggle('active', link.getAttribute('href') === hash);
                });
            }

            if (window.location.hash) {
                setActiveJump(window.location.hash);
            }
            window.addEventListener('hashchange', () => {
                if (window.location.hash) setActiveJump(window.location.hash);
            });
            jumpLinks.forEach(link => {
                link.addEventListener('click', () => setActiveJump(link.getAttribute('href')));
            });
        })();

        // ---------- Filter Klaster & Pencarian Jenis Layanan ----------
        (function () {
            const tabs = document.querySelectorAll('.filter-tab-btn');
            const boxes = document.querySelectorAll('.klaster-box');
            const searchInput = document.getElementById('service-search-input');
            let currentFilter = 'all';

            function applyFilterAndSearch() {
                const q = (searchInput ? searchInput.value : '').trim().toLowerCase();

                boxes.forEach(box => {
                    const klasterId = box.getAttribute('data-klaster-id');
                    const matchTab = currentFilter === 'all' || klasterId === currentFilter;

                    if (!matchTab) {
                        box.style.display = 'none';
                        return;
                    }

                    const items = box.querySelectorAll('[data-service-item]');
                    let visibleCount = 0;

                    items.forEach(item => {
                        const matchQuery = !q || item.innerText.toLowerCase().includes(q);
                        item.style.display = matchQuery ? '' : 'none';
                        if (matchQuery) visibleCount++;
                    });

                    box.style.display = visibleCount > 0 ? '' : 'none';
                });
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    currentFilter = tab.getAttribute('data-filter');
                    applyFilterAndSearch();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilterAndSearch);
            }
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
            }, { threshold: 0.1 });
            els.forEach(el => io.observe(el));
        })();
    </script>
</body>
</html>
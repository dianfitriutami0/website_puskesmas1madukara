@php
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas']) ? asset('storage/' . $settings['logo_puskesmas']) : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';
    $placeholder = 'data:image/svg+xml;utf8,' . rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#d1fae5"/><stop offset="1" stop-color="#bae6fd"/></linearGradient></defs>'
        . '<rect width="800" height="600" fill="url(#g)"/>'
        . '<g fill="none" 
        
        stroke="#0f766e" stroke-width="14" stroke-linecap="round" opacity=".55"><path d="M400 235v130M335 300h130"/><circle cx="400" cy="300" r="120"/></g>'
        . '</svg>'
    );
    $img = fn ($path) => $path ? asset('storage/' . $path) : $placeholder;

    $serviceIcons = ['fa-stethoscope', 'fa-tooth', 'fa-baby', 'fa-truck-medical'];

    // Sambutan: pisahkan per paragraf. Baris diawali ">" akan tampil di kotak kutipan.
    $paras = $sambutan
        ? array_values(array_filter(array_map('trim', preg_split('/\R+/', (string) $sambutan->sambutan))))
        : ['Sambutan Kepala Puskesmas belum diisi oleh admin.'];
    $quote = null;
    $bodyParas = [];
    foreach ($paras as $p) {
        if ($quote === null && str_starts_with($p, '>')) {
            $quote = trim(ltrim($p, '>'));
        } else {
            $bodyParas[] = $p;
        }
    }

    $mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Puskesmas Madukara 1 ' . $alamat);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $namaPuskesmas }} - Beranda</title>

    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>

    <style>
        /* DESIGN TOKENS */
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
        section[id], footer[id] { scroll-margin-top: 110px; }

        /* HEADER (TOP BAR+NAVBAR) */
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

        /* REUSABLE: REVEAL, SECTION HEAD, BUTTONS */
        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s var(--ease), transform .8s var(--ease); transition-delay: var(--d, 0ms); }
        .reveal-left { transform: translateX(-70px); }
        .reveal-right { transform: translateX(70px); }
        .reveal.in { opacity: 1; transform: none; }

        .section { padding: 76px 5%; }
        .container { max-width: 1200px; margin: 0 auto; }
        .sec-head { text-align: center; margin-bottom: 44px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700;
            letter-spacing: .12em; text-transform: uppercase; color: var(--primary-color);
            background: rgba(4, 120, 87, .09); padding: 6px 14px; border-radius: 999px; margin-bottom: 14px;
        }
        .sec-head h2 {
            font-family: 'League Spartan', sans-serif; font-size: clamp(26px, 3.4vw, 38px);
            font-weight: 800; color: var(--ink); line-height: 1.15;
        }
        .sec-head h2::after {
            content: ''; display: block; width: 56px; height: 4px; border-radius: 4px; margin: 14px auto 0;
            background: linear-gradient(90deg, var(--primary-color), var(--sky));
        }
        .sec-head p { max-width: 620px; margin: 14px auto 0; color: var(--muted); font-size: 14.5px; line-height: 1.7; }
        .sec-head.is-left { text-align: left; margin-bottom: 0; }
        .sec-head.is-left h2::after { margin-left: 0; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; border-radius: 999px;
            background: linear-gradient(135deg, var(--primary-color), var(--teal)); color: #fff;
            font-weight: 600; font-size: 13.5px; text-decoration: none; border: 0; cursor: pointer;
            box-shadow: 0 8px 20px rgba(4, 120, 87, .28); transition: transform .3s var(--ease), box-shadow .3s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(4, 120, 87, .36); }
        .btn-primary i { transition: transform .3s var(--ease); }
        .btn-primary:hover i { transform: translateX(3px); }
        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 999px;
            background: #fff; color: var(--primary-color); font-weight: 600; font-size: 13px; text-decoration: none;
            border: 1px solid rgba(4, 120, 87, .25); transition: all .3s var(--ease);
        }
        .btn-ghost:hover { background: var(--primary-color); color: #fff; transform: translateY(-2px); }
        .nav-circle {
            width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--line); background: #fff;
            color: var(--primary-color); cursor: pointer; display: grid; place-items: center; font-size: 14px;
            box-shadow: var(--shadow-sm); transition: all .3s var(--ease);
        }
        .nav-circle:hover { background: var(--primary-color); color: #fff; transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .nav-circle.swiper-button-disabled { opacity: .35; pointer-events: none; }

        /* SECTION 1: HERO CAROUSEL */
        .hero-swiper,
        .hero-fallback {
            width: 100% !important;
            max-width: 1920px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .hero-swiper {
            height: 600px !important;
            max-height: 600px !important;
            min-height: 280px !important;
            background: #cfe9df !important;
            --swiper-navigation-color: #fff; 
            --swiper-navigation-size: 16px;
            --swiper-pagination-color: var(--accent-color);
        }

        .hero-swiper .swiper-wrapper,
        .hero-swiper .swiper-slide,
        .hero-slide {
            width: 100% !important;
            height: 100% !important;
        }

        .hero-slide {
            position: relative !important;
            overflow: hidden !important;
        }

        .hero-slide img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important; 
            object-position: center !important;
            display: block !important;
        }

        .hero-caption {
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            padding: 80px 5% 60px !important;
            background: linear-gradient(to top, rgba(2, 44, 34, 0.8), rgba(2, 44, 34, 0)) !important;
        }

        .hero-caption h2 {
            max-width: 1200px !important;
            margin: 0 auto !important;
            color: #fff !important;
            font-family: 'League Spartan', sans-serif !important;
            font-size: clamp(20px, 3.2vw, 38px) !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            padding-left: 16px !important;
            border-left: 5px solid var(--accent-color) !important;
        }

        .hero-swiper .swiper-button-prev, 
        .hero-swiper .swiper-button-next {
            width: 46px !important;
            height: 46px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.18) !important;
            backdrop-filter: blur(6px) !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            transition: background 0.3s !important;
        }

        .hero-swiper .swiper-button-prev:hover, 
        .hero-swiper .swiper-button-next:hover {
            background: rgba(255, 255, 255, 0.35) !important;
        }

        .hero-swiper .swiper-button-prev::after, 
        .hero-swiper .swiper-button-next::after {
            font-weight: 800 !important;
        }

        .hero-swiper .swiper-pagination-bullet {
            background: #fff !important;
            opacity: 0.6 !important;
            transition: all 0.3s !important;
        }

        .hero-swiper .swiper-pagination-bullet-active {
            opacity: 1 !important;
            width: 26px !important;
            border-radius: 6px !important;
            background: var(--accent-color) !important;
        }

        .hero-fallback {
            height: clamp(280px, 40vw, 600px) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 0 24px !important;
            color: #fff !important;
            background: radial-gradient(circle at 80% 20%, rgba(14, 165, 233, 0.45), transparent 55%),
                        linear-gradient(135deg, #047857, #0f766e 60%, #0369a1) !important;
        }

        .hero-fallback-content h1,
        .hero-fallback h1 {
            font-family: 'League Spartan', sans-serif !important;
            font-size: clamp(26px, 3.5vw, 52px) !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            margin-bottom: 12px !important;
        }

        .hero-fallback-content p,
        .hero-fallback p {
            font-size: clamp(14px, 1.4vw, 18px) !important;
            color: rgba(255, 255, 255, 0.9) !important;
            max-width: 750px !important;
            margin: 10px auto 0 !important;
            line-height: 1.6 !important;
            opacity: 0.85 !important;
        }


        /* section 2: fast click */
        .quick-access-section {
            position: relative !important;
            z-index: 20 !important;
            background-color: #f1f5f9 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 15px 20px !important; 
            box-sizing: border-box !important;
        }

        .quick-access-grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 26px !important;
            width: 100% !important;
            max-width: 1280px !important; 
            margin: 0 auto !important;     
        }

        .qa-card {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            background: #ffffff !important; 
            border-radius: 22px !important;
            padding: 24px 22px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            overflow: hidden !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .qa-bg-decor {
            position: absolute !important;
            right: -25px !important;
            bottom: -25px !important;
            width: 110px !important;
            height: 110px !important;
            border-radius: 50% !important;
            opacity: 0.07 !important;
            pointer-events: none !important;
            transition: transform 0.5s ease !important;
        }

        .qa-card:hover .qa-bg-decor {
            transform: scale(1.3) !important;
        }

        .qa-card-bar {
            position: absolute !important;
            top: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            width: 5px !important;
        }

        .qa-content-flex {
            position: relative !important;
            z-index: 2 !important;
            display: flex !important;
            align-items: center !important;
            gap: 16px !important;
            width: 100% !important;
        }

        .qa-icon-box {
            width: 56px !important;
            height: 56px !important;
            border-radius: 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            color: #ffffff !important;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }

        .qa-icon-box i {
            font-size: 23px !important;
        }

        .qa-card:hover {
            transform: translateY(-9px) !important;
        }

        .qa-card:hover .qa-icon-box {
            transform: scale(1.1) rotate(-6deg) !important;
        }

        .qa-text-box {
            flex: 1 !important;
            min-width: 0 !important;
        }

        .qa-badge {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.8px !important;
            padding: 3px 9px !important;
            border-radius: 20px !important;
            margin-bottom: 6px !important;
        }

        .qa-title {
            font-size: 17px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            margin: 0 0 4px 0 !important;
            line-height: 1.3 !important;
        }

        .qa-desc {
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #64748b !important;
            margin: 0 !important;
            line-height: 1.4 !important;
        }

        .qa-arrow {
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 12px !important;
            background: #f1f5f9 !important;
            color: #64748b !important;
            flex-shrink: 0 !important;
            transition: all 0.3s ease !important;
        }

        .qa-card:hover .qa-arrow {
            transform: translateX(4px) !important;
        }

        .pulse-dot {
            width: 7px !important;
            height: 7px !important;
            background-color: #dc2626 !important;
            border-radius: 50% !important;
            display: inline-block !important;
            animation: pulse-red 1.5s infinite !important;
        }

        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(220, 38, 38, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
        }

        .qa-teal .qa-card-bar,
        .qa-teal .qa-bg-decor { background: #0d9488 !important; }
        .qa-teal .qa-icon-box { 
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 100%) !important; 
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.3) !important;
        }
        .qa-teal .qa-badge { background: #ccfbf1 !important; color: #0f766e !important; }
        .qa-teal:hover { 
            border-color: #5eead4 !important; 
            box-shadow: 0 22px 45px rgba(13, 148, 136, 0.14) !important; 
        }
        .qa-teal:hover .qa-arrow { background: #0d9488 !important; color: #ffffff !important; }

        .qa-blue .qa-card-bar,
        .qa-blue .qa-bg-decor { background: #2563eb !important; }
        .qa-blue .qa-icon-box { 
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important; 
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3) !important;
        }
        .qa-blue .qa-badge { background: #dbeafe !important; color: #1d4ed8 !important; }
        .qa-blue:hover { 
            border-color: #93c5fd !important; 
            box-shadow: 0 22px 45px rgba(37, 99, 235, 0.14) !important; 
        }
        .qa-blue:hover .qa-arrow { background: #2563eb !important; color: #ffffff !important; }

        .qa-red .qa-card-bar,
        .qa-red .qa-bg-decor { background: #dc2626 !important; }
        .qa-red .qa-icon-box { 
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%) !important; 
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3) !important;
        }
        .qa-red .qa-badge { background: #fee2e2 !important; color: #b91c1c !important; }
        .qa-red:hover { 
            border-color: #fca5a5 !important; 
            box-shadow: 0 22px 45px rgba(220, 38, 38, 0.14) !important; 
        }
        .qa-red:hover .qa-arrow { background: #dc2626 !important; color: #ffffff !important; }

        /* SECTION 3: SAMBUTAN */
        .welcome-section { 
            position: relative !important;
            padding: 40px 5% !important; 
            background-color: #f1f5f9 !important; 
            overflow: hidden !important; 
            max-height: 500px !important;
        }        
        
        .welcome-container {
            max-width: 1240px !important;
            width: 95% !important;
            margin: 0 auto !important;
            display: grid !important;
            grid-template-columns: 280px 1fr !important;
            gap: 32px !important;
            align-items: stretch !important;
            justify-content: center !important;
            box-sizing: border-box !important;
        }

        .welcome-container > * {
            min-width: 0 !important;
        }
        .welcome-profile-card {
            background: #ffffff; border-radius: 16px; padding: 12px; box-shadow: var(--shadow-md);
            border: 1px solid rgba(4, 120, 87, 0.08); text-align: center; display: flex;
            flex-direction: column; justify-content: space-between; height: 100%;
        }
        .welcome-photo-frame { position: relative; width: 100%; flex: 1; min-height: 260px; border-radius: 12px; overflow: hidden; background: var(--mint); }
        .welcome-photo-frame img { width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform 0.5s var(--ease); }
        .welcome-profile-card:hover .welcome-photo-frame img { transform: scale(1.04); }
        .welcome-profile-info { padding: 12px 4px 4px; }
        .welcome-profile-info h3 { font-size: 14.5px; font-weight: 800; color: var(--ink); margin-bottom: 3px; line-height: 1.35; }
        .welcome-profile-info p { font-size: 11.5px; color: var(--primary-color); font-weight: 600; margin: 0; letter-spacing: .02em; }
        .welcome-text-card {
            background: #ffffff; border-radius: 16px; padding: 28px 32px; box-shadow: var(--shadow-md);
            border: 1px solid rgba(4, 120, 87, 0.08); display: flex; flex-direction: column; justify-content: center; height: 100%;
        }
        .welcome-tag {
            align-self: flex-start; color: var(--primary-color); background: rgba(4, 120, 87, 0.09); font-size: 11.5px;
            font-weight: 800; letter-spacing: 0.1em; padding: 5px 12px; border-radius: 999px; margin-bottom: 14px;
        }
        .welcome-header h2 {
            font-family: 'League Spartan', sans-serif; font-size: clamp(21px, 2.4vw, 27px);
            font-weight: 800; color: var(--ink); line-height: 1.25; margin-bottom: 14px;
        }
        .welcome-quote-box {
            display: flex; align-items: flex-start; gap: 12px; background: linear-gradient(90deg, #fffbeb, #fff);
            border-left: 4px solid var(--accent-color); padding: 12px 16px; border-radius: 0 10px 10px 0; margin-bottom: 14px;
        }
        .welcome-quote-box i { font-size: 15px; color: #d4a700; margin-top: 3px; }
        .welcome-quote-box p { font-size: 13px; font-style: italic; font-weight: 600; color: #334155; margin: 0; line-height: 1.6; }
        .welcome-body-text p { font-size: 13.5px; line-height: 1.75; color: #475569; margin-bottom: 10px; text-align: justify; }
        .welcome-body-text p:last-child { margin-bottom: 0; }

        .welcome-section::before {
            content: "" !important;
            position: absolute !important;
            top: -100px !important;
            right: -100px !important;
            width: 500px !important;  
            height: 500px !important;
            background: radial-gradient(circle, rgba(4, 120, 87, 0.2) 0%, rgba(14, 165, 233, 0.1) 60%, transparent 80%) !important;
            border-radius: 50% !important; 
            z-index: 0 !important;
            pointer-events: none !important;
            animation: floatCircleA 8s ease-in-out infinite alternate !important;
        }

        .welcome-section::after {
            content: "" !important;
            position: absolute !important;
            bottom: -100px !important;
            left: -100px !important;
            width: 400px !important;  
            height: 400px !important; 
            background: radial-gradient(circle, rgba(14, 165, 233, 0.18) 0%, rgba(4, 120, 87, 0.08) 60%, transparent 80%) !important;
            border-radius: 50% !important; 
            z-index: 0 !important;
            pointer-events: none !important;
            animation: floatCircleB 10s ease-in-out infinite alternate !important;
        }
        .welcome-container {
            position: relative !important;
            z-index: 10 !important;
            max-width: 1240px !important;
            width: 95% !important;
            margin: 0 auto !important;
            display: grid !important;
            grid-template-columns: 280px 1fr !important;
            gap: 32px !important;
            align-items: stretch !important;
            justify-content: center !important;
            box-sizing: border-box !important;
        }

        .welcome-container > * {
            min-width: 0 !important;
            position: relative !important;
            z-index: 11 !important;
        }

        .welcome-profile-card,
        .welcome-text-card {
            position: relative !important;
            z-index: 12 !important;
            background-color: #ffffff !important;
        }

        
        /* SECTION 4: JAM PELAYANAN */
        .hours-section { 
            position: relative !important;
            background: linear-gradient(135deg, #f4fbf7 0%, #edfcf5 50%, #f6fdf9 100%) !important; 
            padding: 20px 20px !important;
            overflow: hidden !important; 
        }

        .hours-container-wrapper {
            max-width: 1400px !important; 
            width: 95% !important; 
            margin: 0 auto !important; 
            padding: 0 !important;
        }

        .hours-sec-head {
            margin-bottom: 20px !important; 
            text-align: center !important;
        }

        .hours-main-title {
            font-size: clamp(26px, 3.5vw, 38px) !important; 
            font-weight: 800 !important; 
            display: inline-block !important; 
            background: linear-gradient(135deg, #0f172a 20%, #0d9488 100%) !important; 
            -webkit-background-clip: text !important; 
            -webkit-text-fill-color: transparent !important; 
            color: transparent !important; 
            letter-spacing: -0.5px !important; 
            margin-bottom: 4px !important;
        }

        .hours-grid { 
            display: grid !important; 
            width: 100% !important; 
            margin: 0 auto !important; 
            gap: 30px !important; 
            grid-template-columns: repeat(4, 1fr) !important; 
            align-items: stretch !important; 
        }

        .hour-card {
            position: relative !important; 
            background: #ffffff !important; 
            border-radius: 22px !important; 
            padding: 20px 12px 14px !important; 
            border: 1px solid #e2e8f0 !important; 
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05) !important; 
            display: flex !important; 
            flex-direction: column !important; 
            justify-content: flex-start !important; 
            height: 100% !important;
            overflow: hidden !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .hour-card-bar {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 4px !important;
        }

        .hour-card:hover { 
            transform: translateY(-10px) !important; 
            box-shadow: 0 22px 45px var(--card-shadow) !important; 
            border-color: var(--card-border) !important; 
        }

        .hour-card-header {
            display: flex !important; 
            align-items: center !important; 
            gap: 14px !important; 
            margin-top: 6px !important;
            margin-bottom: 10px !important; 
            padding-bottom: 10px !important; 
            border-bottom: 2px solid #f1f5f9 !important;
        }

        .hour-icon-box {
            width: 50px !important; 
            height: 50px !important; 
            border-radius: 16px !important; 
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1) !important; 
            flex-shrink: 0 !important;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }

        .hour-card:hover .hour-icon-box {
            transform: scale(1.12) rotate(-6deg) !important;
        }

        .hour-icon-box i {
            font-size: 21px !important; 
        }

        .hour-title-wrapper {
            flex: 1 !important; 
            min-width: 0 !important;
        }

        .hour-cluster-label {
            font-size: 11px !important; 
            font-weight: 800 !important; 
            text-transform: uppercase !important; 
            letter-spacing: 1.2px !important; 
            display: block !important;
            margin-bottom: 2px !important;
        }

        .hour-title-wrapper h3 {
            font-size: 17px !important; 
            font-weight: 800 !important; 
            color: #0f172a !important; 
            margin: 0 !important; 
            line-height: 1.3 !important; 
        }

        .hour-services-list {
            display: flex !important; 
            flex-direction: column !important; 
            gap: 5px !important; 
            width: 100% !important;
        }

        .hour-service-item {
            display: flex !important; 
            align-items: center !important; 
            justify-content: space-between !important; 
            width: 100% !important;
            box-sizing: border-box !important; 
            padding: 8px 10px !important; 
            background: #f8fafc !important; 
            border-radius: 12px !important; 
            border: 1px solid #e2e8f0 !important; 
            gap: 10px !important;
            min-height: 40px !important;
        }

        .hour-service-item:hover {
            background: #ffffff !important;
            border-color: var(--card-border) !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04) !important;
        }

        .hour-service-name-wrapper {
            flex: 1 1 auto !important; 
            min-width: 0 !important; 
        }

        .hour-service-name-wrapper span {
            display: block !important;
            font-size: 13px !important; 
            font-weight: 600 !important; 
            color: #334155 !important; 
            line-height: 1.4 !important; 
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }
        .hour-service-badge {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 90px !important;
            min-width: 90px !important;
            max-width: 90px !important;
            height: 40px !important; 
            font-size: 11px !important; 
            font-weight: 700 !important; 
            line-height: 1.2 !important;
            padding: 2px 3px !important; 
            border-radius: 14px !important; 
            white-space: normal !important;
            text-align: center !important;
            flex-shrink: 0 !important; 
            box-sizing: border-box !important;
        }
        .hour-service-badge.is-24-jam {
            background: #fef2f2 !important; 
            color: #dc2626 !important; 
            border: 1px solid #fecaca !important;
        }

        .hour-service-badge.is-regular {
            background: #ecfdf5 !important; 
            color: #047857 !important; 
            border: 1px solid #a7f3d0 !important;
        }

        .hour-service-badge i {
            margin-right: 3px !important;
        }


        /* SECTION 5: BERITA  */
        .news-section { 
            background: #ffffff; 
            padding: 20px 0px 10px 0px;
        }

        .news-container {
            max-width: 100% !important; 
            width: 100% !important;     
            padding-left: 100px !important;  
            padding-right: 100px !important; 
            box-sizing: border-box !important;
        }

        .news-head { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 10px; 
            align-items: flex-end; 
            justify-content: space-between; 
            margin-bottom: 15px; 
        }

        .news-section .sec-head {
            margin-bottom: 0 !important;
        }

        .news-section .sec-head h2 {
            margin-bottom: 0px !important;
            line-height: 1.2;
        }

        .news-actions { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }

        .news-swiper { 
            padding: 0px 6px 40px; 
            margin: 0 -6px 0; 
        }

        .news-swiper .swiper-slide { 
            height: auto; 
            display: flex; 
            width: calc(25% - 22.5px); 
        }

        .news-swiper .swiper-pagination { 
            bottom: 0px; 
        }

        .news-swiper .swiper-pagination-bullet { 
            background: #94a3b8; 
            opacity: .5; 
            transition: all .3s; 
        }

        .news-swiper .swiper-pagination-bullet-active { 
            background: var(--primary-color); 
            opacity: 1; 
            width: 24px; 
            border-radius: 6px; 
        }

        .news-card {
            display: flex; 
            flex-direction: column; 
            width: 100%; 
            background: #fff; 
            border-radius: var(--radius);
            overflow: hidden; 
            text-decoration: none; 
            border: 1px solid rgba(4, 120, 87, .1); 
            box-shadow: var(--shadow-sm);
            transition: transform .4s var(--ease), box-shadow .4s var(--ease);
        }

        .news-card:hover { 
            transform: translateY(-8px); 
            box-shadow: var(--shadow-lg); 
        }

        .news-thumb { 
            position: relative; 
            height: 210px; 
            overflow: hidden; 
            background: var(--mint); 
        }

        .news-thumb img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform .7s var(--ease); 
        }

        .news-card:hover .news-thumb img { 
            transform: scale(1.07); 
        }

        .news-thumb::after { 
            content: ''; 
            position: absolute; 
            inset: 0; 
            background: linear-gradient(to top, rgba(2, 44, 34, .35), transparent 55%); 
            pointer-events: none; 
        }

        .badge-date, .badge-cat { 
            position: absolute; 
            z-index: 2; 
            font-size: 11.5px; 
            font-weight: 600; 
            border-radius: 999px; 
            padding: 6px 12px; 
        }

        .badge-date { 
            left: 14px; 
            bottom: 14px; 
            color: #fff; 
            background: rgba(4, 120, 87, .92); 
            backdrop-filter: blur(4px); 
            display: inline-flex; 
            align-items: center; 
            gap: 6px; 
        }

        .badge-cat { 
            right: 14px; 
            top: 14px; 
            color: #0369a1; 
            background: rgba(255, 255, 255, .95); 
        }

        .news-body { 
            display: flex; 
            flex-direction: column; 
            flex: 1; 
            padding: 20px 22px 22px; 
        }

        .news-body h3 {
            font-size: 16.5px; 
            font-weight: 700; 
            color: var(--ink); 
            line-height: 1.4; 
            margin-bottom: 10px; 
            transition: color .3s;
            display: -webkit-box; 
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical; 
            overflow: hidden;
        }

        .news-card:hover .news-body h3 { 
            color: var(--primary-color); 
        }

        .news-body p {
            font-size: 13.5px; 
            color: var(--muted); 
            line-height: 1.7;
            display: -webkit-box; 
            -webkit-line-clamp: 3; 
            -webkit-box-orient: vertical; 
            overflow: hidden;
        }

        .news-more { 
            margin-top: auto; 
            padding-top: 16px; 
            font-size: 13px; 
            font-weight: 600; 
            color: var(--primary-color); 
            display: inline-flex; 
            align-items: center; 
            gap: 8px; 
        }

        .news-more i { 
            transition: transform .3s var(--ease); 
        }

        .news-card:hover .news-more i { 
            transform: translateX(5px); 
        }

        .empty-state { 
            text-align: center; 
            color: var(--muted); 
            padding: 40px 20px; 
            background: var(--mint); 
            border-radius: var(--radius); 
            border: 1px dashed rgba(4, 120, 87, .3); 
        }

        .empty-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }


        /* SECTION 6: VIDEO EDUKASI */
        .video-section {
            background: linear-gradient(135deg, #f4fbf7 0%, #edfcf5 50%, #f6fdf9 100%) !important; 
            padding: 15px 0 30px 0; 
        }

        .video-container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 100px !important;
            padding-right: 100px !important;
            box-sizing: border-box !important;
        }

        .video-grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            align-items: stretch;
            margin-top: 12px;
        }

        @media (max-width: 1024px) {
            .video-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        .featured-video-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #fff;
            border: 1px solid rgba(4, 120, 87, 0.1);
            box-shadow: var(--shadow-sm);
            padding: 12px;
            border-radius: var(--radius);
            height: 100%;
        }

        .featured-video-card {
            position: relative;
            width: 100%;
            height: 265px; 
            border-radius: 6px;
            overflow: hidden;
            background: #000;
        }

        .featured-video-player {
            width: 100%;
            height: 100%;
        }

        .featured-video-player iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .featured-video-title {
            font-size: 16.5px; 
            font-weight: 700;   
            color: var(--ink);
            margin-top: 10px;    
            line-height: 1.4;
            text-align: center;  
            display: -webkit-box; 
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical; 
            overflow: hidden;
        }

        .video-playlist {
            display: flex;
            flex-direction: column;
            gap: 8px; 
            justify-content: space-between;
            height: 100%;
        }

        .playlist-item {
            display: flex;
            gap: 12px;
            background: #fff;
            border: 1px solid rgba(4, 120, 87, 0.1);
            box-shadow: var(--shadow-sm);
            padding: 3px 20px; 
            border-radius: var(--radius);
            text-decoration: none;
            transition: all 0.3s ease;
            align-items: center;
            flex: 1;
        }

        .playlist-item:hover {
            background: var(--mint);
            border-color: rgba(4, 120, 87, 0.3);
            transform: translateX(4px);
            box-shadow: var(--shadow-md);
        }

        .playlist-thumb {
            width: 95px;
            aspect-ratio: 16/9;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
            background: #e2e8f0;
        }

        .playlist-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .playlist-meta {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .playlist-meta h4 {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.3;
            margin-bottom: 3px;
        }

        .playlist-meta span {
            font-size: 11px;
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .video-section .news-actions .btn-youtube,
        .video-section .news-actions a[href*="youtube"] {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            border: none !important;
        }

        .video-section .news-actions .btn-youtube:hover,
        .video-section .news-actions a[href*="youtube"]:hover {
            background-color: #dc2626 !important;
        }

        /* SECTION 7: GALERI */
        .gallery-section { 
            background: linear-gradient(180deg, #f0f9ff 0%, #ecfdf5 100%); 
            padding: 25px 0 35px 0; 
        }

        .gallery-container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 100px !important;  
            padding-right: 100px !important;
            box-sizing: border-box !important;
        }

        .gallery-section .sec-head {
            margin-bottom: 16px !important; 
        }

        .gallery-section .sec-head h2 {
            margin: 4px 0 6px 0 !important;
            padding: 0 !important;
        }

        .gallery-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            grid-auto-rows: 175px; 
            gap: 10px !important; 
            padding: 4px 0 !important;
        }

        @media (max-width: 1024px) {
            .gallery-container {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-auto-rows: 160px;
            }
        }

        .g-item {
            position: relative; 
            display: block; 
            width: 100%; 
            height: 100%; 
            padding: 0; 
            border: 1px solid rgba(4, 120, 87, 0.12); 
            cursor: zoom-in;
            border-radius: 12px; 
            overflow: hidden; 
            background: var(--mint); 
            box-shadow: 0 4px 12px rgba(2, 44, 34, 0.05);
            transition: box-shadow .4s var(--ease), transform .4s var(--ease), border-color .4s var(--ease);
        }

        .g-item:nth-child(1) { grid-column: span 2; grid-row: span 2; } /* Foto 1 Besar (Hero) */
        .g-item:nth-child(4) { grid-column: span 2; }                    /* Foto 4 Melebar */
        .g-item:nth-child(6) { grid-row: span 2; }                       /* Foto 6 Memanjang ke Bawah */
        .g-item:nth-child(7) { grid-column: span 2; }                    /* Foto 7 Melebar */

        .g-item img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            object-position: center;
            transition: transform .7s var(--ease); 
        }

        .g-item:hover { 
            box-shadow: 0 12px 24px rgba(4, 120, 87, 0.15); 
            transform: translateY(-2px); 
            border-color: rgba(4, 120, 87, 0.35);
            z-index: 2;
        }

        .g-item:hover img { 
            transform: scale(1.06); 
        }

        /* Overlay & Efek Pendukung */
        .g-overlay {
            position: absolute; 
            inset: 0; 
            display: flex; 
            flex-direction: column; 
            justify-content: flex-end; 
            text-align: left;
            padding: 14px; 
            background: linear-gradient(to top, rgba(2, 44, 34, .85) 0%, rgba(2, 44, 34, .25) 45%, transparent 100%);
            opacity: 0; 
            transition: opacity .35s var(--ease);
        }

        .g-item:hover .g-overlay, 
        .g-item:focus-visible .g-overlay { 
            opacity: 1; 
        }

        .g-overlay span { 
            color: #fff; 
            font-size: 13px; 
            font-weight: 600; 
            line-height: 1.35; 
            transform: translateY(8px); 
            transition: transform .35s var(--ease);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .g-item:hover .g-overlay span { 
            transform: translateY(0); 
        }

        .g-source { 
            position: absolute; 
            top: 10px; 
            left: 10px; 
            z-index: 2; 
            font-size: 10px; 
            font-weight: 600; 
            letter-spacing: .04em; 
            color: #fff; 
            background: rgba(4, 120, 87, .82); 
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 3px 9px; 
            border-radius: 999px; 
        }

        .g-zoom {
            position: absolute; 
            top: 10px; 
            right: 10px; 
            z-index: 2; 
            width: 30px; 
            height: 30px; 
            border-radius: 50%;
            display: grid; 
            place-items: center; 
            font-size: 12px; 
            color: var(--primary-color); 
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(4px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            opacity: 0; 
            transform: scale(.75); 
            transition: all .35s var(--ease);
        }

        .g-item:hover .g-zoom { 
            opacity: 1; 
            transform: scale(1); 
        }


        /* SECTION: PENGADUAN, SURVEI & LAYANAN */
        .puskesmas-feedback-section {
            background: linear-gradient(180deg, #ffffff 0%, #effaf5 100%);
            padding: 28px 0 48px 0;
            overflow-x: clip;
        }

        .puskesmas-feedback-container {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding-left: clamp(28px, 5vw, 76px);
            padding-right: clamp(28px, 5vw, 76px);
            box-sizing: border-box;
        }

        .puskesmas-feedback-grid {
            display: grid;
            grid-template-columns: 1.2fr 285px 0.95fr; 
            gap: 36px; 
            align-items: stretch;
            margin-top: 16px;
        }

        @media (max-width: 1200px) {
            .puskesmas-feedback-grid {
                grid-template-columns: 1.15fr 270px 0.95fr;
                gap: 28px;
            }
        }

        @media (max-width: 992px) {
            .puskesmas-feedback-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
            }
        }

        @keyframes feedbackFadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes liveDotPulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.55);
            }
            50% {
                box-shadow: 0 0 0 5px rgba(22, 163, 74, 0);
            }
        }

        .feedback-anim-col {
            animation: feedbackFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .feedback-anim-col:nth-child(2) {
            animation-delay: 0.1s;
        }

        .feedback-anim-col:nth-child(3) {
            animation-delay: 0.2s;
        }

        .skm-col-center {
            align-items: center;
        }

        .lapor-embed-card {
            position: relative;
            flex: 1;
            width: 100%;
            height: 405px;
            min-height: 405px;
            background: #ffffff;
            border: 1px solid rgba(16, 185, 129, 0.28);
            border-radius: 18px;
            padding: 13px;
            box-shadow: 0 10px 28px rgba(6, 95, 70, 0.07);
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow: hidden;
            box-sizing: border-box;
            transition: box-shadow 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
        }

        .lapor-embed-card:hover {
            border-color: rgba(5, 150, 105, 0.5);
            box-shadow: 0 16px 34px rgba(5, 150, 105, 0.13);
            transform: translateY(-2px);
        }

        .lapor-bg-orb {
            position: absolute;
            top: -45px;
            right: -45px;
            width: 150px;
            height: 150px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.14) 0%, rgba(16, 185, 129, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }

        .lapor-bg-watermark {
            position: absolute;
            right: -10px;
            bottom: 54px;
            font-size: 92px;
            color: rgba(5, 150, 105, 0.045);
            transform: rotate(-16deg);
            pointer-events: none;
            z-index: 0;
            transition: transform 0.4s ease, color 0.4s ease;
        }

        .lapor-embed-card:hover .lapor-bg-watermark {
            transform: rotate(-10deg) scale(1.05);
            color: rgba(5, 150, 105, 0.07);
        }

        .lapor-embed-header {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 12px;
            background: linear-gradient(120deg, #ecfdf5 0%, #f0fdf4 100%);
            border: 1px solid rgba(16, 185, 129, 0.22);
            border-radius: 12px;
            flex-shrink: 0;
        }

        .lapor-embed-title {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .lapor-logo-box {
            background: #ffffff;
            padding: 3px 6px;
            border-radius: 8px;
            border: 1px solid rgba(16, 185, 129, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        .lapor-logo-box img {
            height: 24px;
            width: auto;
            max-width: 72px;
            object-fit: contain;
            display: block;
        }

        .lapor-embed-title strong {
            display: block;
            font-size: 13.5px;
            font-weight: 900;
            color: #064e3b;
            letter-spacing: -0.01em;
            line-height: 1.15;
        }

        .lapor-embed-title span {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lapor-tag-resmi {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid rgba(22, 163, 74, 0.28);
            color: #15803d;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.02em;
            white-space: nowrap;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.08);
        }

        .lapor-live-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #16a34a;
            animation: liveDotPulse 2s infinite;
        }

        .lapor-link-showcase {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 13px 14px;
            border-radius: 13px;
            background: linear-gradient(180deg, rgba(236, 253, 245, 0.65) 0%, rgba(248, 250, 252, 0.85) 55%, #ffffff 100%);
            border: 1px solid rgba(16, 185, 129, 0.18);
            gap: 9px;
            box-sizing: border-box;
        }

        .lapor-top-row {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
        }

        .lapor-hero-badge {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: linear-gradient(135deg, #047857 0%, #10b981 100%);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 19px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(5, 150, 105, 0.25);
            transition: transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .lapor-embed-card:hover .lapor-hero-badge {
            transform: scale(1.07) rotate(-5deg);
        }

        .lapor-showcase-copy h4 {
            margin: 0 0 3px 0;
            font-size: 14.5px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.015em;
            line-height: 1.22;
        }

        .lapor-text-accent {
            background: linear-gradient(110deg, #047857 0%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .lapor-showcase-copy p {
            margin: 0;
            font-size: 11.5px;
            font-weight: 500;
            color: #475569;
            line-height: 1.35;
        }

        /* Strip Alur 3 Langkah */
        .lapor-mini-steps {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            padding: 6px 10px;
            border-radius: 9px;
            background: #ecfdf5;
            border: 1px dashed rgba(5, 150, 105, 0.35);
        }

        .lapor-step-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 700;
            color: #065f46;
            white-space: nowrap;
        }

        .lapor-step-item .step-num {
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #059669;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .lapor-mini-steps .step-sep {
            font-size: 10px;
            color: #10b981;
            opacity: 0.75;
        }

        .lapor-benefit-list {
            list-style: none;
            margin: 0;
            padding: 9px 11px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
            display: flex;
            flex-direction: column;
            gap: 7px;
            text-align: left;
        }

        .lapor-benefit-list li {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11.5px;
            line-height: 1.3;
            color: #334155;
        }

        .lapor-benefit-list li strong {
            color: #0f172a;
            font-weight: 700;
        }

        .lapor-benefit-list .benefit-icon {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            background: #dcfce7;
            color: #047857;
            font-size: 10.5px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .lapor-cta-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .lapor-cta-link-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 10px 9px 16px;
            border-radius: 12px;
            background: linear-gradient(110deg, #065f46 0%, #059669 55%, #10b981 100%);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 800;
            text-decoration: none;
            box-sizing: border-box;
            box-shadow: 0 8px 18px rgba(5, 150, 105, 0.26);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, filter 0.25s ease;
        }

        .lapor-cta-link-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(5, 150, 105, 0.36);
            filter: brightness(1.04);
        }

        .cta-icon-pill {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            display: grid;
            place-items: center;
            font-size: 11px;
            flex-shrink: 0;
            transition: transform 0.25s ease, background-color 0.25s ease;
        }

        .lapor-cta-link-btn:hover .cta-icon-pill {
            background: rgba(255, 255, 255, 0.3);
            transform: translate(1px, -1px);
        }

        .lapor-note-sub {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            color: #64748b;
            font-weight: 600;
        }

        .lapor-note-sub i {
            color: #059669;
            font-size: 10px;
        }

        .skm-center-card {
            width: 100%;
            height: 405px;
            min-height: 405px;
            padding: 0;
            background: transparent;
            border: none;
            box-shadow: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
        }

        .skm-ratio-box {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid rgba(16, 185, 129, 0.28);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            transition: transform 0.28s ease, box-shadow 0.28s ease;
        }

        .skm-ratio-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 32px rgba(5, 150, 105, 0.14);
        }

        .skm-manual-swiper {
            width: 100% !important;
            height: 100% !important;
            margin: 0 !important;
        }

        .skm-manual-swiper .swiper-wrapper {
            align-items: stretch;
            height: 100%;
        }

        .skm-manual-swiper .swiper-slide {
            width: 100% !important;
            height: 100% !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
        }

        .skm-manual-swiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .skm-manual-swiper .swiper-button-prev,
        .skm-manual-swiper .swiper-button-next {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.35);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.14);
            transition: all 0.22s ease;
        }

        .skm-manual-swiper .swiper-button-prev:after,
        .skm-manual-swiper .swiper-button-next:after {
            font-size: 11px;
            font-weight: 800;
        }

        .skm-manual-swiper .swiper-button-prev:hover,
        .skm-manual-swiper .swiper-button-next:hover {
            background: #059669;
            color: #ffffff;
            transform: scale(1.08);
        }

        .skm-manual-swiper .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.82);
            opacity: 0.85;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.28);
            transition: all 0.25s ease;
        }

        .skm-manual-swiper .swiper-pagination-bullet-active {
            background: #ffffff;
            opacity: 1;
            width: 18px;
            border-radius: 999px;
        }

        @keyframes btnShimmerSweep {
            0% {
                transform: translateX(-140%) skewX(-20deg);
            }
            100% {
                transform: translateX(260%) skewX(-20deg);
            }
        }

        @keyframes ringPulseSoft {
            0%, 100% {
                transform: scale(1);
                opacity: 0.55;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.15;
            }
        }

        .right-action-list {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
            height: 405px;
            min-height: 405px;
            padding: 5px 4px 5px 16px;
            box-sizing: border-box;
        }

        .badge-pill-btn {
            position: relative;
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            padding: 12px 16px 12px 70px;
            margin-left: 34px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            text-decoration: none;
            color: #ffffff;
            overflow: visible;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.11);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, filter 0.32s ease;
            box-sizing: border-box;
        }

        .badge-pill-btn::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 16px;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.24) 50%, transparent 100%);
            width: 45%;
            opacity: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .badge-pill-btn:hover {
            transform: translateY(-3px) translateX(3px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.18);
            filter: brightness(1.04);
        }

        .badge-pill-btn:hover::before {
            opacity: 1;
            animation: btnShimmerSweep 0.75s ease forwards;
        }

        .badge-circle-icon {
            position: absolute;
            left: -46px;
            top: 50%;
            transform: translateY(-50%);
            width: 106px;
            height: 106px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2);
            border: 4px solid #ffffff;
            transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.32s ease;
            z-index: 3;
        }

        .badge-icon-ring {
            position: absolute;
            inset: -6px;
            border-radius: 999px;
            border: 2px solid currentColor;
            opacity: 0.35;
            animation: ringPulseSoft 2.6s ease-in-out infinite;
            pointer-events: none;
        }

        .badge-main-glyph {
            font-size: 36px;
            line-height: 1;
            filter: drop-shadow(0 2px 4px rgba(15, 23, 42, 0.15));
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .badge-mini-tag {
            position: absolute;
            right: 3px;
            bottom: 3px;
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: #ffffff;
            color: #0f172a;
            font-size: 12px;
            display: grid;
            place-items: center;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
            border: 2px solid currentColor;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .badge-pill-btn:hover .badge-circle-icon {
            transform: translateY(-50%) scale(1.07) rotate(-4deg);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.25);
        }

        .badge-pill-btn:hover .badge-main-glyph {
            transform: scale(1.08);
        }

        .badge-pill-btn:hover .badge-mini-tag {
            transform: scale(1.15) rotate(12deg);
        }

        .badge-btn-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            text-align: left;
            line-height: 1.2;
            min-width: 0;
            flex: 1;
        }

        .badge-btn-eyebrow {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            width: fit-content;
            margin-bottom: 1px;
        }

        .badge-btn-main {
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -0.01em;
            text-shadow: 0 1px 2px rgba(15, 23, 42, 0.16);
        }

        .badge-btn-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.95);
        }

        .badge-btn-highlight {
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #fef08a;
            text-shadow: 0 1px 2px rgba(15, 23, 42, 0.24);
        }

        .badge-arrow-cta {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            display: grid;
            place-items: center;
            font-size: 12px;
            color: #ffffff;
            flex-shrink: 0;
            margin-left: 8px;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.25s ease;
        }

        .badge-pill-btn:hover .badge-arrow-cta {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.32);
        }

        .badge-pill-btn.btn-theme-skm {
            background: linear-gradient(115deg, #1f8a3b 0%, #38a852 55%, #4bc266 100%);
        }

        .badge-pill-btn.btn-theme-skm .badge-circle-icon {
            background: radial-gradient(circle at 30% 30%, #fef9c3 0%, #fde047 100%);
            color: #15803d;
        }

        .badge-pill-btn.btn-theme-aduan {
            background: linear-gradient(115deg, #394b78 0%, #4f659c 55%, #657db8 100%);
        }

        .badge-pill-btn.btn-theme-aduan .badge-circle-icon {
            background: radial-gradient(circle at 30% 30%, #99f6e4 0%, #5eead4 100%);
            color: #0f766e;
        }

        .badge-pill-btn.btn-theme-korupsi {
            background: linear-gradient(115deg, #cf3c48 0%, #e5535f 55%, #f56c77 100%);
        }

        .badge-pill-btn.btn-theme-korupsi .badge-circle-icon {
            background: radial-gradient(circle at 30% 30%, #fef08a 0%, #facc15 100%);
            color: #b91c1c;
        }

        @media (max-width: 992px) {
            .lapor-embed-card,
            .right-action-list {
                height: auto;
                min-height: 0;
            }

            .skm-center-card {
                height: 405px;
                min-height: 405px;
            }

            .skm-ratio-box {
                width: auto;
                height: 100%;
                aspect-ratio: 210 / 297;
            }

            .right-action-list {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 24px;
                height: auto;
                min-height: 0;
                padding: 5px 4px 5px 10px;
                box-sizing: border-box;
            }

            .badge-pill-btn {
                min-height: 92px;
                padding: 10px 14px 10px 60px;
                margin-left: 30px;
            }
        }

        @media (max-width: 600px) {
            .lapor-mini-steps {
                flex-wrap: wrap;
                justify-content: center;
            }

            .right-action-list {
                gap: 22px;
                padding: 6px 2px 6px 10px;
            }

            .badge-pill-btn {
                min-height: 82px;
                margin-left: 28px;
                padding: 8px 12px 8px 54px;
            }

            .badge-circle-icon {
                left: -40px;
                width: 94px;
                height: 94px;
            }

            .badge-main-glyph {
                font-size: 32px;
            }

            .badge-btn-main {
                font-size: 14.5px;
            }

            .badge-mini-tag {
                width: 24px;
                height: 24px;
                font-size: 11px;
            }
        } 

        /* SECTION 6: PETA */
        .map-section {
            background: linear-gradient(180deg, #ffffff 0%, #f4fbf7 100%);
            padding: 20px 0 32px 0;
        }

        .map-container {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding-left: clamp(28px, 5vw, 76px);
            padding-right: clamp(28px, 5vw, 76px);
            box-sizing: border-box;
        }

        .map-sec-head {
            margin-bottom: 14px !important;
        }

        .map-sec-head .eyebrow {
            margin-bottom: 6px;
            padding: 4px 12px;
            font-size: 11px;
        }

        .map-sec-head h2 {
            font-size: clamp(22px, 2.8vw, 28px);
        }

        .map-sec-head h2::after {
            margin-top: 8px;
            height: 3px;
        }

        .map-card {
            position: relative;
            border-radius: 18px;
            padding: 4px;
            background: linear-gradient(135deg, rgba(4, 120, 87, 0.28) 0%, rgba(14, 165, 233, 0.25) 50%, rgba(255, 204, 0, 0.32) 100%);
            box-shadow: 0 10px 26px rgba(4, 120, 87, 0.09);
            transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease);
        }

        .map-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 34px rgba(4, 120, 87, 0.14);
        }

        .map-inner {
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
        }

        .map-top {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            padding: 10px 18px;
            background: linear-gradient(90deg, #f0fdf4 0%, #ffffff 55%, #f0f9ff 100%);
            border-bottom: 1px solid rgba(4, 120, 87, 0.12);
        }

        .map-place {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1 1 320px;
            min-width: 0;
        }

        .map-pin {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 16px;
            color: #ffffff;
            background: linear-gradient(135deg, #047857 0%, #0f766e 100%);
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.24);
            flex-shrink: 0;
            transition: transform 0.3s var(--ease);
        }

        .map-card:hover .map-pin {
            transform: scale(1.06) rotate(-4deg);
        }

        .map-place-text {
            min-width: 0;
        }

        .map-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 2px;
        }

        .map-title-row strong {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
        }

        .map-city-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 700;
            color: #047857;
            background: #dcfce7;
            border: 1px solid rgba(4, 120, 87, 0.2);
            padding: 1.5px 8px;
            border-radius: 999px;
        }

        .map-place-text > span {
            display: block;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.35;
        }

        .map-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 5px 14px rgba(4, 120, 87, 0.24);
            transition: transform 0.25s var(--ease), box-shadow 0.25s ease, filter 0.25s ease;
        }

        .map-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(4, 120, 87, 0.32);
            filter: brightness(1.05);
        }

        .map-cta-btn i {
            color: var(--accent-color);
            font-size: 12.5px;
            transition: transform 0.25s var(--ease);
        }

        .map-cta-btn:hover i {
            transform: translateX(2px);
        }

        .map-frame {
            position: relative;
            width: 100%;
            height: 175px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .map-frame iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
        }

        @media (max-width: 640px) {
            .map-top {
                padding: 12px 14px;
            }

            .map-cta-btn {
                width: 100%;
                justify-content: center;
            }

            .map-frame {
                height: 165px;
            }
        }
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


        /* LIGHTBOX GALERI  */
        .lightbox {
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

        .lightbox.open {
            display: flex;
        }

        .lb-figure {
            max-width: min(92vw, 1000px);
            max-height: 85vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .lb-figure img {
            max-width: 100%;
            max-height: 74vh;
            width: auto;
            height: auto;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
            object-fit: contain;
        }

        .lb-caption {
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 600;
            margin-top: 14px;
            line-height: 1.4;
        }

        .lb-count {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            margin-top: 4px;
        }

        .lb-btn {
            position: fixed;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .lb-btn:hover {
            background: var(--primary-color);
            transform: scale(1.08);
        }

        .lb-close {
            top: 20px;
            right: 20px;
        }

        .lb-prev {
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
        }

        .lb-prev:hover {
            transform: translateY(-50%) scale(1.08);
        }

        .lb-next {
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }

        .lb-next:hover {
            transform: translateY(-50%) scale(1.08);
        }

    </style>
</head>

<body>
    {{-- HEADER --}}
    @include('partials.public-navbar')
    <main>
    {{-- HERO CAROUSEL --}}
        {{-- HEADER --}}
    @include('partials.public-navbar')
    <main>
    {{-- HERO CAROUSEL --}}
        <section id="beranda" aria-label="Slider utama" class="hero-section-wrapper">
            @if ($sliders->isNotEmpty())
                {{-- JIKA ADA FOTO SLIDER --}}
                <div class="swiper hero-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($sliders as $slide)
                            <div class="swiper-slide hero-slide">
                                <img src="{{ $img($slide->image) }}"
                                    alt="{{ $slide->title ?: 'Slide ' . $slide->position }}"
                                    onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                                @if ($slide->title)
                                    <div class="hero-caption"><h2>{{ $slide->title }}</h2></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            @else
                {{-- JIKA SLIDER KOSONG / TAMPILAN HIJAU FALLBACK --}}
                <div class="hero-fallback">
                    <div class="hero-fallback-content">
                        <h1>{{ $namaPuskesmas }}</h1>
                        <p>{{ $alamat }}</p>
                    </div>
                </div>
            @endif

            {{-- INDIKATOR SCROLL KE BAWAH --}}
            <a href="#quick-access" class="scroll-down-badge" aria-label="Gulir ke bawah">
                <span class="scroll-mouse">
                    <span class="scroll-wheel"></span>
                </span>
                <span class="scroll-text">Scroll ke bawah</span>
                <svg class="scroll-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </a>
        </section>

        {{-- CSS KHUSUS INDIKATOR SCROLL --}}
        <style>
            .hero-section-wrapper {
                position: relative;
            }

            .scroll-down-badge {
                position: absolute;
                bottom: 22px;
                right: 28px;
                z-index: 25;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 16px;
                background: rgba(10, 77, 50, 0.85); /* Hijau tua senada navbar */
                color: #ffffff;
                font-size: 12.5px;
                font-weight: 600;
                letter-spacing: 0.3px;
                border-radius: 50px;
                border: 1.5px solid rgba(255, 255, 255, 0.35);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .scroll-down-badge:hover {
                background: #065f46;
                border-color: #facc15; /* Aksen kuning senada dots */
                color: #ffffff;
                transform: translateY(-2px);
                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.32);
            }

            /* Ikon Mouse Kecil */
            .scroll-mouse {
                width: 14px;
                height: 21px;
                border: 1.8px solid #ffffff;
                border-radius: 10px;
                display: inline-flex;
                justify-content: center;
                padding-top: 3px;
                box-sizing: border-box;
            }

            .scroll-wheel {
                width: 2.5px;
                height: 5px;
                background-color: #facc15;
                border-radius: 2px;
                animation: mouseScrollAnim 1.5s infinite ease-in-out;
            }

            /* Animasi Panah Bawah */
            .scroll-arrow {
                color: #facc15;
                animation: arrowBounceAnim 1.5s infinite ease-in-out;
            }

            @keyframes mouseScrollAnim {
                0% { opacity: 1; transform: translateY(0); }
                100% { opacity: 0; transform: translateY(6px); }
            }

            @keyframes arrowBounceAnim {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(3px); }
            }

            /* Penyesuaian tampilan di HP agar tidak menutupi banner */
            @media (max-width: 768px) {
                .scroll-down-badge {
                    bottom: 12px;
                    right: 12px;
                    padding: 6px 12px;
                    font-size: 11px;
                }
                .scroll-mouse {
                    display: none; /* Sembunyikan ikon mouse di layar HP */
                }
            }
        </style>
        
        
        {{-- section tambahan --}}
       <section id="quick-access" class="quick-access-section" style="background-color: #f1f5f9; width: 100%; margin: 0; padding: 0px 0;">
   
        <div class="quick-access-grid">
            
            <!-- Kartu 1: Pendaftaran Online (Dinamis dari Admin, Nonaktif jika Link Kosong) -->
            @php
                $qa1Link = trim($settings['qa1_url'] ?? '');
                $hasQa1Link = !empty($qa1Link) && $qa1Link !== '#';
            @endphp

            @if($hasQa1Link)
                <a href="{{ $qa1Link }}" target="_blank" rel="noopener noreferrer" class="qa-card qa-teal">
            @else
                <div class="qa-card qa-teal" style="cursor: default;">
            @endif
                <div class="qa-bg-decor"></div>
                <div class="qa-card-bar"></div>
                <div class="qa-content-flex">
                    <div class="qa-icon-box">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div class="qa-text-box">
                        <span class="qa-badge">{{ $settings['qa1_badge'] ?? 'Antrean Digital' }}</span>
                        <h3 class="qa-title">{{ $settings['qa1_title'] ?? 'Pendaftaran Online' }}</h3>
                        <p class="qa-desc">{{ $settings['qa1_desc'] ?? 'Ambil nomor antrean poli dari rumah via aplikasi Mobile JKN.' }}</p>
                    </div>
                    @if($hasQa1Link)
                        <div class="qa-arrow">
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>
                    @endif
                </div>
            @if($hasQa1Link)
                </a>
            @else
                </div>
            @endif

            <!-- Kartu 2: Jadwal Pelayanan Klaster (Tetap Scroll ke #jam-pelayanan) -->
            <a href="{{ $settings['qa2_url'] ?? '#jam-pelayanan' }}" class="qa-card qa-blue">
                <div class="qa-bg-decor"></div>
                <div class="qa-card-bar"></div>
                <div class="qa-content-flex">
                    <div class="qa-icon-box">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="qa-text-box">
                        <span class="qa-badge">{{ $settings['qa2_badge'] ?? 'Integrasi Layanan Primer' }}</span>
                        <h3 class="qa-title">{{ $settings['qa2_title'] ?? 'Jadwal Pelayanan Klaster' }}</h3>
                        <p class="qa-desc">{{ $settings['qa2_desc'] ?? 'Cek jadwal poli dan pelayanan kesehatan sesuai klaster.' }}</p>
                    </div>
                    <div class="qa-arrow">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </a>

            <!-- Kartu 3: Layanan Gawat Darurat (Tetap Buka Pop-up WhatsApp Darurat) -->
            <a href="javascript:void(0)" onclick="openEmergencyModal()" class="qa-card qa-red">
                <div class="qa-bg-decor"></div>
                <div class="qa-card-bar"></div>
                <div class="qa-content-flex">
                    <div class="qa-icon-box">
                        <i class="fa-solid fa-truck-medical"></i>
                    </div>
                    <div class="qa-text-box">
                        <span class="qa-badge">{{ $settings['qa3_badge'] ?? 'Siaga 24 Jam' }}</span>
                        <h3 class="qa-title">{{ $settings['qa3_title'] ?? 'Layanan Gawat Darurat' }}</h3>
                        <p class="qa-desc">{{ $settings['qa3_desc'] ?? 'Unit Gawat Darurat, Persalinan & Ambulans siap 24 Jam.' }}</p>
                    </div>
                    <div class="qa-arrow">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </a>

        </div>
    </section>

    {{-- POP-UP MODAL GAWAT DARURAT WHATSAPP --}}
    @php
        // Mengambil nomor WhatsApp dari pengaturan website jika tersedia, atau ganti nomor default di bawah ini
        $waRaw = $setting->whatsapp ?? $whatsapp ?? '6281234567890';
        $waClean = preg_replace('/[^0-9]/', '', $waRaw);
        $waText = urlencode('Halo UGD Puskesmas Madukara 1, saya membutuhkan bantuan layanan gawat darurat.');
    @endphp

    <div id="emergencyModal" class="emergency-modal-overlay" onclick="if(event.target === this) closeEmergencyModal()">
        <div class="emergency-modal-box">
            <button type="button" class="emergency-modal-close" onclick="closeEmergencyModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="emergency-modal-header">
                <div class="emergency-modal-icon">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
                <div>
                    <span class="emergency-modal-badge">SIAGA 24 JAM</span>
                    <h3 class="emergency-modal-title">Layanan Gawat Darurat</h3>
                </div>
            </div>

            <p class="emergency-modal-desc">
                Membutuhkan penanganan darurat, persalinan, atau layanan ambulans <strong>Puskesmas Madukara 1</strong>? Klik tombol di bawah untuk langsung terhubung dengan petugas piket UGD via WhatsApp.
            </p>

            <div class="emergency-modal-actions">
                <a href="https://wa.me/{{ $waClean }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="emergency-btn-wa">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Hubungi Sekarang</span>
                </a>
                <button type="button" onclick="closeEmergencyModal()" class="emergency-btn-cancel">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <style>
        html {
            scroll-behavior: smooth;
        }
        .emergency-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .emergency-modal-overlay.active {
            display: flex;
            animation: fadeInModal 0.2s ease-out;
        }
        .emergency-modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 430px;
            border-radius: 16px;
            padding: 24px;
            position: relative;
            box-shadow: 0 20px 35px -5px rgba(0, 0, 0, 0.25);
            border-top: 5px solid #dc2626;
        }
        .emergency-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: all 0.2s;
        }
        .emergency-modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .emergency-modal-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }
        .emergency-modal-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .emergency-modal-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #dc2626;
            background: #fef2f2;
            padding: 2px 8px;
            border-radius: 999px;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }
        .emergency-modal-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }
        .emergency-modal-desc {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin: 0 0 22px 0;
        }
        .emergency-modal-actions {
            display: flex;
            gap: 10px;
        }
        .emergency-btn-wa {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #16a34a;
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 600;
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
            transition: background 0.2s, transform 0.2s;
        }
        .emergency-btn-wa:hover {
            background: #15803d;
            transform: translateY(-1px);
        }
        .emergency-btn-wa i {
            font-size: 18px;
        }
        .emergency-btn-cancel {
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .emergency-btn-cancel:hover {
            background: #f8fafc;
        }
        @keyframes fadeInModal {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>

    <script>
        function openEmergencyModal() {
            document.getElementById('emergencyModal').classList.add('active');
        }
        function closeEmergencyModal() {
            document.getElementById('emergencyModal').classList.remove('active');
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeEmergencyModal();
        });
    </script>
    
      {{-- ================= SECTION 2: SAMBUTAN KEPALA PUSKESMAS ================= --}}
    <section id="sambutan" class="welcome-section">
        <div class="welcome-container" style=" display: grid; grid-template-columns: 280px 1fr;">
            <div class="welcome-profile-card reveal reveal-left" style="margin: 0; width: 100%;">
                <div class="welcome-photo-frame">
                    <img src="{{ $img($sambutan?->foto) }}"
                        alt="{{ $sambutan?->nama_lengkap ?? 'Kepala Puskesmas' }}"
                        onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                </div>
                <div class="welcome-profile-info">
                    <h3>{{ $sambutan ? $sambutan->nama_lengkap . ($sambutan->gelar ? ', ' . $sambutan->gelar : '') : 'Nama Kepala Puskesmas' }}</h3>
                    <p>{{ $sambutan?->jabatan ?? 'Kepala Puskesmas' }}</p>
                </div>
            </div>
            <div class="welcome-text-card reveal reveal-right" style="margin: 0; width: 100%; padding: 36px 40px;">
                <span class="welcome-tag">SAMBUTAN KEPALA PUSKESMAS</span>
                <div class="welcome-header">
                    <h2>Selamat Datang di {{ $namaPuskesmas }}</h2>
                </div>
                @if ($quote)
                    <div class="welcome-quote-box">
                        <i class="fa-solid fa-quote-left"></i>
                        <p>{{ $quote }}</p>
                    </div>
                @endif
                <div class="welcome-body-text">
                    @foreach ($bodyParas as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    
    {{-- SECTION 3: JADWAL PELAYANAN--}}

    <section id="jam-pelayanan" class="section hours-section">
        <div class="container hours-container-wrapper">

            <div class="sec-head reveal hours-sec-head">
                <span class="eyebrow"><i class="fa-regular fa-hospital"></i> Informasi & Layanan</span>
                <br>
                <h2 class="hours-main-title">
                    Jadwal Pelayanan Klaster ILP
                </h2>
            </div>

            {{-- Cluster Grid --}}
            <div class="hours-grid">

                @php
                    $clusterStyles = [
                        'klaster-2' => [
                            'bg' => '#ecfdf5',
                            'icon_bg' => '#10b981',
                            'icon_color' => '#ffffff',
                            'accent' => '#059669',
                            'gradient' => 'linear-gradient(135deg, #10b981, #047857)',
                            'shadow' => 'rgba(16, 185, 129, 0.28)',
                            'border' => '#34d399',
                        ],
                        'klaster-3' => [
                            'bg' => '#eff6ff',
                            'icon_bg' => '#3b82f6',
                            'icon_color' => '#ffffff',
                            'accent' => '#2563eb',
                            'gradient' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)',
                            'shadow' => 'rgba(59, 130, 246, 0.28)',
                            'border' => '#60a5fa',
                        ],
                        'klaster-4' => [
                            'bg' => '#fff7ed',
                            'icon_bg' => '#f97316',
                            'icon_color' => '#ffffff',
                            'accent' => '#ea580c',
                            'gradient' => 'linear-gradient(135deg, #f97316, #c2410c)',
                            'shadow' => 'rgba(249, 115, 22, 0.28)',
                            'border' => '#fb923c',
                        ],
                        'lintas-klaster' => [
                            'bg' => '#f0f9ff',
                            'icon_bg' => '#0ea5e9',
                            'icon_color' => '#ffffff',
                            'accent' => '#0284c7',
                            'gradient' => 'linear-gradient(135deg, #0ea5e9, #0369a1)',
                            'shadow' => 'rgba(14, 165, 233, 0.28)',
                            'border' => '#38bdf8',
                        ],
                    ];
                @endphp

                @foreach($clusters as $clusterIndex => $cluster)
                    @php
                        $style = $clusterStyles[$cluster['id']] ?? [
                            'bg' => '#f9fafb',
                            'icon_bg' => '#6b7280',
                            'icon_color' => '#ffffff',
                            'accent' => '#4b5563',
                            'gradient' => 'linear-gradient(135deg, #6b7280, #374151)',
                            'shadow' => 'rgba(107, 114, 128, 0.2)',
                            'border' => '#9ca3af',
                        ];
                        
                        if ($cluster['id'] === 'klaster-2') {
                            $icon = 'fa-user-doctor'; 
                        } else {
                            $icon = (!empty($cluster['icon']) && trim($cluster['icon']) !== '') ? $cluster['icon'] : 'fa-hospital-user';
                        }
                        
                        $layanan = $cluster['layanan'] ?? [];

                        // Menentukan Label Atas & Judul Bawah berdasarkan ID klaster
                        switch ($cluster['id']) {
                            case 'klaster-2':
                                $clusterLabel = 'Klaster 2';
                                $clusterTitle = 'Ibu dan Anak';
                                break;
                            case 'klaster-3':
                                $clusterLabel = 'Klaster 3';
                                $clusterTitle = 'Dewasa dan Lansia';
                                break;
                            case 'klaster-4':
                                $clusterLabel = 'Klaster 4';
                                $clusterTitle = 'Penyakit Menular'; // Sesuaikan jika namanya berbeda di database
                                break;
                            case 'lintas-klaster':
                                $clusterLabel = 'Pelayanan';
                                $clusterTitle = 'Lintas Klaster';
                                break;
                            default:
                                $clusterLabel = 'Klaster ILP';
                                $clusterTitle = $cluster['nama'];
                                break;
                        }
                    @endphp

                    <article class="hour-card reveal" style="--d: {{ $clusterIndex * 90 }}ms; --card-accent: {{ $style['accent'] }}; --card-shadow: {{ $style['shadow'] }}; --card-border: {{ $style['border'] }};">
                        
                        {{-- Top Dynamic Gradient Bar --}}
                        <div class="hour-card-bar" style="background: {{ $style['gradient'] }};"></div>

                        {{-- Cluster Header --}}
                        <div class="hour-card-header">
                            <div class="hour-icon-box" style="background: {{ $style['gradient'] }};">
                                <i class="fa-solid {{ $icon }}" style="color: {{ $style['icon_color'] }};"></i>
                            </div>
                            <div class="hour-title-wrapper">
                                {{-- Label kecil di atas sekarang menampilkan Klaster 2, Klaster 3, dst --}}
                                <span class="hour-cluster-label" style="color: {{ $style['accent'] }};">{{ $clusterLabel }}</span>
                                
                                {{-- Judul utama di bawah sekarang menampilkan nama spesifik (Ibu dan Anak, Dewasa dan Lansia, dll) --}}
                                <h3>{{ $clusterTitle }}</h3>
                            </div>
                        </div>

                        {{-- Services List --}}
                        <div class="hour-services-list">
                            @foreach($layanan as $layananItem)
                                @php
                                    $is24Jam = stripos($layananItem['jadwal'] ?? '', '24') !== false;
                                    $jadwalBadge = $layananItem['jadwal'] ?? '-';
                                @endphp
                                <div class="hour-service-item">
                                    <div class="hour-service-name-wrapper">
                                        <span>{{ $layananItem['nama'] ?? '-' }}</span>
                                    </div>
                                    <span class="hour-service-badge {{ $is24Jam ? 'is-24-jam' : 'is-regular' }}">
                                        @if($is24Jam)
                                            <i class="fa-solid fa-clock"></i>
                                        @endif
                                        {{ $jadwalBadge }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div> 
    </section>

    {{-- ================= SECTION 4: BERITA PUSKESMAS ================= --}}
    <section id="berita" class="section news-section">
        <div class="container news-container">
            <div class="news-head reveal">
                <div class="sec-head is-left">
                    <span class="eyebrow"><i class="fa-regular fa-newspaper"></i> Informasi Terkini</span>
                    <h2>Berita Puskesmas</h2>
                </div>
                <div class="news-actions">
                    @if ($latestNews->isNotEmpty())
                        <button type="button" class="nav-circle news-prev" aria-label="Berita sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" class="nav-circle news-next" aria-label="Berita berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
                    @endif
                    <a href="{{ route('news.index') }}" class="btn-primary">Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            @if ($latestNews->isNotEmpty())
                <div class="swiper news-swiper reveal">
                    <div class="swiper-wrapper">
                        @foreach ($latestNews as $item)
                            <div class="swiper-slide">
                                <a href="{{ route('news.show', $item->slug) }}" class="news-card">
                                    <div class="news-thumb">
                                        <img src="{{ $img($item->image) }}" alt="{{ $item->title }}" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                                        <span class="badge-cat">Berita</span>
                                        <span class="badge-date"><i class="fa-regular fa-calendar"></i> {{ $item->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="news-body">
                                        <h3>{{ $item->title }}</h3>
                                        <p>{{ $item->excerpt }}</p>
                                        <span class="news-more">Baca selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            @else
                <div class="empty-state reveal">
                    <i class="fa-regular fa-newspaper empty-icon"></i><br>
                    Belum ada berita yang dipublikasikan.
                </div>
            @endif
        </div>
    </section>

    {{-- ================= SECTION 5: VIDEO EDUKASI KESEHATAN ================= --}}
    <section id="edukasi-video" class="section video-section">
        <div class="container video-container">
            <!-- Header Section -->
            <div class="news-head reveal" style="margin-bottom: 15px;">
                <div class="sec-head is-left">
                    <span class="eyebrow"><i class="fa-brands fa-youtube"></i> Media Edukasi</span>
                    <h2 style="color: var(--ink);">Video Edukasi Kesehatan</h2>
                </div>
                <div class="news-actions">
                    <a href="https://youtube.com/@puskesmadukara1chanel740" target="_blank" class="btn-primary" style="background: #ef4444; color: #fff;">
        <i class="fa-brands fa-youtube"></i> Kunjungi Channel YouTube
    </a>
                </div>
            </div>

            <!-- Layout Grid Kiri & Kanan Seimbang -->
            <div class="video-grid-layout reveal">
                <!-- SISI KIRI: Video Utama -->
                <div class="featured-video-wrapper">
                    <div class="featured-video-card">
                        <div class="featured-video-player">
                            @php
                                $mainVidId = $featuredVideo?->youtube_id ?? 'fPBnfMDS70o';
                                $mainVidTitle = $featuredVideo?->title ?? 'WANI NYEDAK';
                            @endphp
                            <iframe src="https://www.youtube.com/embed/{{ $mainVidId }}"
                                    loading="lazy"
                                    title="{{ $mainVidTitle }}"
                                    allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                    <h3 class="featured-video-title">{{ $mainVidTitle }}</h3>
                </div>

                <!-- SISI KANAN: 3 Daftar Video Pendukung -->
                <div class="video-playlist">
                    @forelse($playlistVideos as $vid)
                        <a href="{{ $vid->youtube_url }}" target="_blank" class="playlist-item">
                            <div class="playlist-thumb">
                                <img class="auto-thumb"
                                    src="{{ $vid->youtube_id ? 'https://img.youtube.com/vi/' . $vid->youtube_id . '/hqdefault.jpg' : $placeholder }}"
                                    alt="{{ $vid->title }}">
                            </div>
                            <div class="playlist-meta">
                                <h4>{{ $vid->title }}</h4>
                                <span><i class="fa-solid fa-play"></i> Tonton Video</span>
                            </div>
                        </a>
                    @empty
                        {{-- Fallback jika admin belum input video playlist --}}
                        <a href="https://www.youtube.com/watch?v=E5r0jbftq78" target="_blank" class="playlist-item">
                            <div class="playlist-thumb"><img class="auto-thumb" alt="Thumbnail"></div>
                            <div class="playlist-meta">
                                <h4>Profil Zona Integritas Puskesmas Madukara 1 Menuju WBK &amp; WBBM</h4>
                                <span><i class="fa-solid fa-play"></i> Tonton Video</span>
                            </div>
                        </a>
                    @endforelse
                </div>
            </div>
            </div>
        </div>
    </section>
        
    {{-- ================= SECTION 7: GALERI FOTO ================= --}}
    <section id="galeri" class="section gallery-section">
        <div class="container gallery-container">
            
            <div class="sec-head reveal">
                <span class="eyebrow">
                    <i class="fa-regular fa-images"></i> Dokumentasi
                </span>
                <h2>Kilasan Kegiatan</h2>
            </div>

            @php
                // Membatasi hanya mengambil 8 foto agar komposisi bento pas sempurna
                $displayPhotos = $photos->take(8);
            @endphp

            @if ($displayPhotos->isNotEmpty())
                <div class="gallery-grid" id="gallery-grid">
                    @foreach ($displayPhotos as $photo)
                        <button type="button" class="g-item reveal" style="--d: {{ ($loop->index % 8) * 60 }}ms"
                                data-src="{{ $img($photo->image) }}"
                                data-title="{{ $photo->title ?: 'Dokumentasi Puskesmas' }}"
                                aria-label="Perbesar foto: {{ $photo->title ?: 'Dokumentasi Puskesmas' }}">
                            <img src="{{ $img($photo->image) }}" alt="{{ $photo->title ?: 'Dokumentasi Puskesmas' }}" loading="lazy"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                            <span class="g-source">{{ $photo->source }}</span>
                            <span class="g-zoom"><i class="fa-solid fa-expand"></i></span>
                            <span class="g-overlay"><span>{{ $photo->title ?: 'Dokumentasi Puskesmas' }}</span></span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal" style="padding: 36px 20px;">
                    <i class="fa-regular fa-images" style="font-size:28px;margin-bottom:10px;"></i><br>
                    Belum ada foto dokumentasi.
                </div>
            @endif

        </div>
        <div style="text-align: center; margin-top: 32px;">
    <a href="{{ route('gallery.index') }}"
       style="display: inline-flex; align-items: center; gap: 8px; background: #047857; color: #ffffff; padding: 12px 26px; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; box-shadow: 0 10px 24px rgba(4, 120, 87, 0.22); transition: all 0.25s ease;"
       onmouseover="this.style.background='#065f46'; this.style.transform='translateY(-2px)';"
       onmouseout="this.style.background='#047857'; this.style.transform='translateY(0)';">
        Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>
    </section>

    {{-- ================= SECTION: LAPOR SP4N & SURVEI KEPUASAN (3 KOLOM RINGKAS) ================= --}}
    <section id="pengaduan-survei" class="puskesmas-feedback-section">
        <div class="puskesmas-feedback-container">

            <!-- Header Section -->
            <div class="sec-head reveal" style="margin-bottom: 10px;">
                <span class="eyebrow"><i class="fa-regular fa-comments"></i> Transparansi &amp; Aspirasi</span>
                <h2 style="color: var(--ink);">Pengaduan &amp; Survei Kepuasan Masyarakat</h2>
            </div>

            <div class="puskesmas-feedback-grid">

                <!-- KOLOM 1: KARTU TAUTAN LANGSUNG KE SP4N LAPOR! (ESTETIK & INTERAKTIF) -->
                <div class="feedback-anim-col">
                    <div class="lapor-embed-card">
                        <!-- Aksen Dekoratif Latar -->
                        <div class="lapor-bg-orb" aria-hidden="true"></div>
                        <i class="fa-solid fa-bullhorn lapor-bg-watermark" aria-hidden="true"></i>

                        <!-- Header Instansi -->
                        <div class="lapor-embed-header">
                            <div class="lapor-embed-title">
                                <div class="lapor-logo-box">
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIwiolpJ5b5EOMoLZ7PePvCTUopK4i8yKZcoFHPyY88Q&s=10"
                                        alt="Logo SP4N LAPOR!"
                                        referrerpolicy="no-referrer"
                                        loading="lazy">
                                </div>
                                <div>
                                    <strong>SP4N LAPOR!</strong>
                                    <span>Pemkab Banjarnegara</span>
                                </div>
                            </div>
                            <span class="lapor-tag-resmi">
                                <span class="lapor-live-dot"></span> Kanal Resmi
                            </span>
                        </div>

                        <!-- Konten Utama -->
                        <div class="lapor-link-showcase">
                            <div class="lapor-top-row">
                                <div class="lapor-hero-badge">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <div class="lapor-showcase-copy">
                                    <h4>Sampaikan <span class="lapor-text-accent">Aspirasi &amp; Aduan</span></h4>
                                    <p>Layanan pengaduan publik terintegrasi nasional secara cepat &amp; transparan.</p>
                                </div>
                            </div>

                            <!-- Alur Singkat 3 Langkah (Visual Pill) -->
                            <div class="lapor-mini-steps" aria-label="Alur Pengaduan">
                                <div class="lapor-step-item">
                                    <span class="step-num">1</span>
                                    <span>Tulis Laporan</span>
                                </div>
                                <i class="fa-solid fa-angle-right step-sep"></i>
                                <div class="lapor-step-item">
                                    <span class="step-num">2</span>
                                    <span>Verifikasi</span>
                                </div>
                                <i class="fa-solid fa-angle-right step-sep"></i>
                                <div class="lapor-step-item">
                                    <span class="step-num">3</span>
                                    <span>Tindak Lanjut</span>
                                </div>
                            </div>

                            <!-- Keunggulan -->
                            <ul class="lapor-benefit-list">
                                <li>
                                    <span class="benefit-icon"><i class="fa-solid fa-building-shield"></i></span>
                                    <span>Terhubung langsung ke <strong>Pemkab Banjarnegara</strong></span>
                                </li>
                                <li>
                                    <span class="benefit-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></span>
                                    <span>Pantau progres penanganan secara <strong>real-time</strong></span>
                                </li>
                                <li>
                                    <span class="benefit-icon"><i class="fa-solid fa-lock"></i></span>
                                    <span>Identitas pelapor terjamin aman di <strong>lapor.go.id</strong></span>
                                </li>
                            </ul>

                            <!-- Tombol CTA -->
                            <div class="lapor-cta-wrap">
                                <a href="https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lapor-cta-link-btn">
                                    <span>Buat Laporan di SP4N LAPOR!</span>
                                    <span class="cta-icon-pill"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                                </a>
                                <span class="lapor-note-sub"><i class="fa-solid fa-globe"></i> Portal Resmi &bull; lapor.go.id</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM 2: INFOGRAFIS SURVEI KEPUASAN MASYARAKAT (RASIO POSTER A4) -->
                <div class="feedback-anim-col skm-col-center">
                    <div class="skm-center-card">
                        <div class="skm-ratio-box">
                            <div class="swiper skm-manual-swiper">
                                <div class="swiper-wrapper">
        @if($skmInfographics->isNotEmpty())
            @foreach($skmInfographics as $skm)
                <div class="swiper-slide">
                    <img src="{{ asset('storage/' . $skm->image) }}"
                        alt="{{ $skm->title }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                </div>
            @endforeach
        @else
            <div class="swiper-slide">
                <img src="{{ asset('images/skm-infografis-1.jpg') }}" alt="Infografis SKM 1" onerror="this.onerror=null;this.src='{{ $placeholder }}'">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/skm-infografis-2.jpg') }}" alt="Infografis SKM 2" onerror="this.onerror=null;this.src='{{ $placeholder }}'">
            </div>
        @endif
    </div>

                                <!-- Tombol Navigasi Manual -->
                                <div class="swiper-button-prev" aria-label="Slide sebelumnya"></div>
                                <div class="swiper-button-next" aria-label="Slide berikutnya"></div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM 3: 3 TOMBOL PENGADUAN DENGAN BADGE LINGKARAN BESAR -->
                <div class="feedback-anim-col">
                    <div class="right-action-list">
                        <!-- Tombol 1: Survei Kepuasan Masyarakat -->
                        <a href="https://forms.gle/LINK_GOOGLE_FORM_SURVEI"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="badge-pill-btn btn-theme-skm">
                            <span class="badge-circle-icon">
                                <span class="badge-icon-ring"></span>
                                <i class="fa-solid fa-poll-h badge-main-glyph"></i>
                                <span class="badge-mini-tag"><i class="fa-solid fa-star"></i></span>
                            </span>
                            <span class="badge-btn-text">
                                <span class="badge-btn-eyebrow">Indeks Layanan</span>
                                <span class="badge-btn-main">Survey Kepuasan Masyarakat</span>
                                <span class="badge-btn-sub">Bulan November &bull; Isi Sekarang</span>
                            </span>
                            <span class="badge-arrow-cta"><i class="fa-solid fa-chevron-right"></i></span>
                        </a>

                        <!-- Tombol 2: Pengaduan & Saran -->
                        <a href="https://forms.gle/LINK_PENGADUAN_DAN_SARAN"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="badge-pill-btn btn-theme-aduan">
                            <span class="badge-circle-icon">
                                <span class="badge-icon-ring"></span>
                                <i class="fa-solid fa-comments badge-main-glyph"></i>
                                <span class="badge-mini-tag"><i class="fa-solid fa-heart"></i></span>
                            </span>
                            <span class="badge-btn-text">
                                <span class="badge-btn-eyebrow">Suara Warga</span>
                                <span class="badge-btn-main">Pengaduan &amp; Saran</span>
                                <span class="badge-btn-sub">Untuk Peningkatan Layanan Puskesmas</span>
                            </span>
                            <span class="badge-arrow-cta"><i class="fa-solid fa-chevron-right"></i></span>
                        </a>

                        <!-- Tombol 3: Lapor Korupsi -->
                        <a href="https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="badge-pill-btn btn-theme-korupsi">
                            <span class="badge-circle-icon">
                                <span class="badge-icon-ring"></span>
                                <i class="fa-solid fa-shield-halved badge-main-glyph"></i>
                                <span class="badge-mini-tag"><i class="fa-solid fa-exclamation"></i></span>
                            </span>
                            <span class="badge-btn-text">
                                <span class="badge-btn-eyebrow">Zona Integritas</span>
                                <span class="badge-btn-sub">Tahu tindak pidana korupsi?</span>
                                <span class="badge-btn-highlight">LAPORKAN DI SINI</span>
                            </span>
                            <span class="badge-arrow-cta"><i class="fa-solid fa-chevron-right"></i></span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ================= SECTION 6: PETA LOKASI (COMPACT & EYE-CATCHING) ================= --}}
    <section id="lokasi" class="section map-section">
        <div class="map-container">

            <div class="sec-head reveal map-sec-head">
                <span class="eyebrow"><i class="fa-solid fa-location-dot"></i> Temukan Kami</span>
                <h2>Lokasi Puskesmas</h2>
            </div>

            <div class="map-card reveal">
                <div class="map-inner">
                    <div class="map-top">
                        <div class="map-place">
                            <div class="map-pin">
                                <i class="fa-solid fa-hospital"></i>
                            </div>
                            <div class="map-place-text">
                                <div class="map-title-row">
                                    <strong>{{ $namaPuskesmas }}</strong>
                                    <span class="map-city-pill"><i class="fa-solid fa-map-pin"></i> Banjarnegara</span>
                                </div>
                                <span>{{ $alamat }}</span>
                            </div>
                        </div>

                        <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="map-cta-btn">
                            <i class="fa-solid fa-diamond-turn-right"></i>
                            <span>Petunjuk Arah</span>
                        </a>
                    </div>

                    <div class="map-frame">
                        <iframe src="{{ config('puskesmas.maps_embed_url') }}"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta lokasi {{ $namaPuskesmas }}"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </main>

    {{-- ===================== FOOTER ===================== --}}
    @include('partials.public-footer')

    {{-- ===================== LIGHTBOX ===================== --}}
    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto" aria-hidden="true">
        <button type="button" class="lb-btn lb-close" id="lb-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        <button type="button" class="lb-btn lb-prev" id="lb-prev" aria-label="Foto sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="lb-btn lb-next" id="lb-next" aria-label="Foto berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        <figure class="lb-figure">
            <img id="lb-img" src="" alt="">
            <figcaption class="lb-caption" id="lb-caption"></figcaption>
            <div class="lb-count" id="lb-count"></div>
        </figure>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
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

        // Dropdown accordion (mobile)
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

        // Tutup menu mobile saat link tujuan dipilih
        document.querySelectorAll('.nav-menu a[href]').forEach(a => {
            a.addEventListener('click', () => {
                if (window.innerWidth <= 992 && !a.closest('.dropdown-toggle > a') && a.getAttribute('href') !== 'javascript:void(0)') {
                    closeMobileMenu();
                }
            });
        });

        // Padding body mengikuti tinggi header
        function syncHeaderPadding() {
            document.body.style.paddingTop = headerWrapper.offsetHeight + 'px';
        }
        window.addEventListener('load', syncHeaderPadding);
        window.addEventListener('resize', syncHeaderPadding);
        syncHeaderPadding();

        // ---------- Status jam pelayanan (Desktop & Mobile) ----------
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

        // ---------- Swiper ----------
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swiper === 'undefined') return;

            // Hero carousel
            const hero = document.querySelector('.hero-swiper');
                if (hero) {
                    const total = hero.querySelectorAll('.swiper-slide').length;
                    const heroSwiper = new Swiper(hero, {
                        loop: total > 1,
                        direction: 'horizontal',
                        speed: 600,
                        autoplay: { delay: 6000, disableOnInteraction: false, stopOnLastSlide: false }, // Ubah disableOnInteraction jadi false agar bisa resume
                        allowTouchMove: true,
                        pagination: { el: hero.querySelector('.swiper-pagination'), clickable: true },
                        navigation: {
                            nextEl: hero.querySelector('.swiper-button-next'),
                            prevEl: hero.querySelector('.swiper-button-prev'),
                        },
                    });

                    // Berhenti saat mouse/sentuhan ditekan (klik ditahan)
                    hero.addEventListener('pointerdown', () => {
                        if (heroSwiper.autoplay) {
                            heroSwiper.autoplay.stop();
                        }
                    });

                    // Berjalan kembali saat klik dilepaskan
                    hero.addEventListener('pointerup', () => {
                        if (heroSwiper.autoplay) {
                            heroSwiper.autoplay.start();
                        }
                    });

                    // Antisipasi jika kursor keluar dari area slider saat diklik (agar tidak nyangkut berhenti)
                    hero.addEventListener('pointerleave', () => {
                        if (heroSwiper.autoplay) {
                            heroSwiper.autoplay.start();
                        }
                    });
                }

            // Slider berita: 1 (mobile) / 2 (tablet) / 3 (desktop)
            const news = document.querySelector('.news-swiper');
            if (news) {
                new Swiper(news, {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    grabCursor: true,
                    watchOverflow: true,
                    speed: 600,
                    breakpoints: {
                        640: { slidesPerView: 2, spaceBetween: 20 },
                        768: { slidesPerView: 3, spaceBetween: 20 },
                        1200: { slidesPerView: 4, spaceBetween: 20 }, // <-- Mengatur agar 4 berita tampil di layar besar
                    },
                    navigation: { nextEl: '.news-next', prevEl: '.news-prev' },
                    pagination: { el: news.querySelector('.swiper-pagination'), clickable: true },
                });
            }
        });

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
            }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
            els.forEach(el => io.observe(el));
        })();

        // ---------- Lightbox galeri ----------
        (function () {
            const items = Array.from(document.querySelectorAll('.g-item'));
            if (!items.length) return;

            const lb = document.getElementById('lightbox');
            const lbImg = document.getElementById('lb-img');
            const lbCap = document.getElementById('lb-caption');
            const lbCount = document.getElementById('lb-count');
            let current = 0;

            function show(i) {
                current = (i + items.length) % items.length;
                const it = items[current];
                lbImg.src = it.dataset.src;
                lbImg.alt = it.dataset.title || '';
                lbCap.textContent = it.dataset.title || '';
                lbCount.textContent = (current + 1) + ' / ' + items.length;
            }
            function open(i) {
                show(i);
                lb.classList.add('open');
                lb.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function close() {
                lb.classList.remove('open');
                lb.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            items.forEach((it, i) => it.addEventListener('click', () => open(i)));
            document.getElementById('lb-close').addEventListener('click', close);
            document.getElementById('lb-prev').addEventListener('click', () => show(current - 1));
            document.getElementById('lb-next').addEventListener('click', () => show(current + 1));
            lb.addEventListener('click', (e) => { if (e.target === lb) close(); });

            document.addEventListener('keydown', (e) => {
                if (!lb.classList.contains('open')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') show(current - 1);
                if (e.key === 'ArrowRight') show(current + 1);
            });

            // Swipe di layar sentuh
            let startX = 0;
            lb.addEventListener('touchstart', (e) => { startX = e.changedTouches[0].clientX; }, { passive: true });
            lb.addEventListener('touchend', (e) => {
                const dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 50) show(dx < 0 ? current + 1 : current - 1);
            }, { passive: true });
        })();

        (function() {
        const animationStyles = document.createElement("style");
        animationStyles.type = "text/css";
        animationStyles.innerHTML = `
            @keyframes floatCircleA {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }
                100% {
                    transform: translate(-30px, 30px) scale(1.1);
                }
            }

            @keyframes floatCircleB {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }
                100% {
                    transform: translate(30px, -20px) scale(1.08);
                }
            }
        `;

        // Menempelkan style ke bagian <head> halaman web
        document.head.appendChild(animationStyles);
        
        console.log("Animasi background lingkaran berhasil dimuat via script!");
            })();

        document.addEventListener("DOMContentLoaded", function() {
            const playlistItems = document.querySelectorAll(".video-playlist .playlist-item");

        playlistItems.forEach(item => {
            const videoUrl = item.getAttribute("href");
            const imgElement = item.querySelector(".auto-thumb");

            if (videoUrl && imgElement) {
                let videoId = "";
                
                // Regex untuk mendeteksi berbagai format link YouTube (watch?v=, youtu.be/, embed/)
                const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
                const match = videoUrl.match(regExp);

                if (match && match[2].length === 11) {
                    videoId = match[2];
                    // Secara otomatis menyusun link thumbnail kualitas tinggi dari YouTube
                    imgElement.src = `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
                }
            }
        });
         });

        document.addEventListener("DOMContentLoaded", function () {
            if (typeof Swiper !== "undefined") {
                new Swiper(".skm-manual-swiper", {
                    loop: true,
                    effect: "fade",
                    fadeEffect: {
                        crossFade: true,
                    },
                    autoplay: false,
                    navigation: {
                        nextEl: ".skm-manual-swiper .swiper-button-next",
                        prevEl: ".skm-manual-swiper .swiper-button-prev",
                    },
                    pagination: {
                        el: ".skm-manual-swiper .swiper-pagination",
                        clickable: true,
                    },
                });
            }
        });
    </script>
</body>
</html>
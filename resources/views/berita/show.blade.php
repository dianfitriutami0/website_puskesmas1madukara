@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $pubDate = \Carbon\Carbon::parse($news->published_at ?? $news->created_at)
        ->timezone('Asia/Jakarta')
        ->translatedFormat('d F Y, H:i') . ' WIB';
    $heroImg = !empty($news->image)
        ? asset('storage/' . ltrim($news->image, '/'))
        : null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - {{ $namaPuskesmas }}</title>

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
        body { background-color: var(--bg-light); color: #333; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }

        /* HEADER & FOOTER STYLES (SERAGAM) */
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
        .mobile-status-bar, .mobile-search, .mobile-toggle { display: none; }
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
        .search-btn { background-color: white; color: var(--primary-color); border: none; width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-left: 12px; }

        @media (max-width: 992px) {
            .top-bar { display: none; }
            .mobile-toggle { display: flex; background: rgba(255,255,255,0.15); border: none; color: #fff; font-size: 20px; width: 44px; height: 44px; border-radius: 8px; align-items: center; justify-content: center; }
            .nav-menu { display: none; position: fixed; top: 75px; left: 0; right: 0; bottom: 0; background: #fff; flex-direction: column; align-items: stretch; height: auto; overflow-y: auto; }
            .nav-menu.active { display: flex; }
            .nav-item { height: auto; border-bottom: 1px solid #f1f5f9; }
            .nav-item > a { color: var(--ink); padding: 14px 18px; justify-content: space-between; }
            .dropdown-menu { position: static; box-shadow: none; border-top: none; background: #f8fafc; }
            .nav-item:hover .dropdown-menu { display: none; }
            .nav-item.open .dropdown-menu { display: block; }
            .search-btn { display: none; }
        }

        /* DETAIL ARTICLE */
        .article-wrap {
            max-width: 1140px;
            margin: 0 auto;
            padding: 36px 5% 80px;
            display: grid;
            grid-template-columns: 1fr 330px;
            gap: 32px;
            align-items: start;
        }
        @media (max-width: 920px) { .article-wrap { grid-template-columns: 1fr; } }

        .article-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 34px 36px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.05);
        }
        @media (max-width: 640px) { .article-card { padding: 22px 18px; } }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-color);
            text-decoration: none;
            margin-bottom: 16px;
        }
        .back-link:hover { text-decoration: underline; }

        .article-title {
            font-family: 'League Spartan', sans-serif;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.25;
            margin-bottom: 14px;
        }
        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 13px;
            color: var(--muted);
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }
        .article-meta i { color: var(--primary-color); }

        .article-hero-img {
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.1);
        }
        .article-hero-img img { width: 100%; max-height: 480px; object-fit: cover; }

        .article-content {
            font-size: 15px;
            line-height: 1.85;
            color: #1e293b;
        }
        .article-content p { margin-bottom: 16px; }

        .share-box {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .share-btns { display: flex; gap: 8px; }
        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
        }
        .share-btn.wa { background: #16a34a; }
        .share-btn.fb { background: #1d4ed8; }

        /* SIDEBAR BERITA LAINNYA */
        .sidebar-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.04);
        }
        .sidebar-box h3 {
            font-family: 'League Spartan', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--mint);
        }
        .related-item {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }
        .related-item:last-child { border-bottom: none; }
        .related-item img {
            width: 72px;
            height: 56px;
            border-radius: 9px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .related-item h4 {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.35;
            margin-bottom: 4px;
        }
        .related-item:hover h4 { color: var(--primary-color); }
        .related-item span { font-size: 11px; color: var(--muted); }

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

    <main class="article-wrap">
        <article class="article-card">
            <a href="{{ route('news.index') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Berita
            </a>

            <h1 class="article-title">{{ $news->title }}</h1>

            <div class="article-meta">
                <span><i class="fa-regular fa-calendar"></i> Dipublikasikan: {{ $pubDate }}</span>
                <span><i class="fa-solid fa-hospital-user"></i> {{ $namaPuskesmas }}</span>
            </div>

            @if ($heroImg)
                <div class="article-hero-img">
                    <img src="{{ $heroImg }}" alt="{{ $news->title }}">
                </div>
            @endif

            <div class="article-content">
                {!! nl2br(e($news->content)) !!}
            </div>

            <div class="share-box">
                <span style="font-size: 13px; font-weight: 600; color: #475569;">Bagikan berita ini:</span>
                <div class="share-btns">
                    <a href="https://wa.me/?text={{ urlencode($news->title . ' - ' . url()->current()) }}" target="_blank" rel="noopener" class="share-btn wa">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="share-btn fb">
                        <i class="fa-brands fa-facebook-f"></i> Facebook
                    </a>
                </div>
            </div>
        </article>

        <aside class="sidebar-box">
            <h3>Berita Lainnya</h3>
            @forelse ($related ?? [] as $rel)
                @php
                    $relImg = !empty($rel->image)
                        ? asset('storage/' . ltrim($rel->image, '/'))
                        : 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=400&q=80';
                @endphp
                <a href="{{ route('news.show', $rel->slug) }}" class="related-item">
                    <img src="{{ $relImg }}" alt="{{ $rel->title }}">
                    <div>
                        <h4>{{ \Illuminate\Support\Str::limit($rel->title, 58) }}</h4>
                        <span>{{ \Carbon\Carbon::parse($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}</span>
                    </div>
                </a>
            @empty
                <p style="font-size: 13px; color: var(--muted);">Belum ada berita lainnya.</p>
            @endforelse
        </aside>
    </main>

    @include('partials.public-footer')

    <script>
        const headerWrapper = document.getElementById('header-wrapper');
        function syncHeaderPadding() {
            if (headerWrapper) document.body.style.paddingTop = headerWrapper.offsetHeight + 'px';
        }
        window.addEventListener('load', syncHeaderPadding);
        window.addEventListener('resize', syncHeaderPadding);
        syncHeaderPadding();
    </script>
</body>
</html>
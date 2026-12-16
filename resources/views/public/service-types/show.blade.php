@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $namaPuskesmas = $settings['puskesmas_name'] ?? config('puskesmas.name', 'Puskesmas Madukara 1');
    $waLink = $settings['whatsapp'] ?? 'https://wa.me/6281396916426';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->nama }} - {{ $namaPuskesmas }}</title>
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
        body { background: var(--bg-light); color: #334155; }
        .detail-hero {
            background: linear-gradient(135deg, #047857 0%, #065f46 60%, #022c22 100%);
            color: #fff;
            padding: 130px 5% 54px;
        }
        .detail-wrap { max-width: 1140px; margin: 0 auto; }
        .breadcrumb-nav {
            display: inline-flex; align-items: center; gap: 8px; font-size: 12px;
            background: rgba(255,255,255,.12); padding: 5px 14px; border-radius: 999px; margin-bottom: 14px;
        }
        .breadcrumb-nav a { color: #fef08a; text-decoration: none; font-weight: 600; }
        .detail-hero h1 { font-family: 'League Spartan', sans-serif; font-size: clamp(26px, 3.5vw, 38px); margin-bottom: 10px; }
        .detail-hero p { max-width: 760px; font-size: 14.5px; color: rgba(255,255,255,.9); line-height: 1.65; }

        .detail-section { padding: 36px 5% 70px; }
        .detail-grid {
            max-width: 1140px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 310px; gap: 26px; align-items: start;
        }
        @media (max-width: 900px) { .detail-grid { grid-template-columns: 1fr; } }

        .content-card, .side-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 28px; box-shadow: 0 4px 16px rgba(15,23,42,.05);
        }
        .lead-box {
            background: var(--mint); border-left: 4px solid var(--primary-color);
            padding: 14px 18px; border-radius: 0 12px 12px 0; margin-bottom: 22px;
            font-size: 14px; color: #065f46; font-weight: 500; line-height: 1.65;
        }
        .rich-content { font-size: 14.5px; line-height: 1.8; color: #334155; }
        .rich-content p { margin-bottom: 14px; }
        .rich-content ul, .rich-content ol { margin: 0 0 14px 20px; }
        .rich-content h2, .rich-content h3 { color: var(--ink); margin: 18px 0 8px; }

        .side-card h3 { font-family: 'League Spartan', sans-serif; font-size: 18px; color: var(--ink); margin-bottom: 14px; }
        .other-list { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .other-list a {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 10px; background: #f8fafc;
            border: 1px solid #e2e8f0; text-decoration: none; color: var(--ink);
            font-size: 13px; font-weight: 600; transition: all .2s;
        }
        .other-list a:hover { background: var(--mint); border-color: #a7f3d0; color: var(--primary-color); }
        .back-btn {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 24px;
            padding: 10px 18px; border-radius: 10px; background: var(--primary-color);
            color: #fff; text-decoration: none; font-size: 13px; font-weight: 700;
        }
        .back-btn:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
    @include('partials.public-navbar')

    <section class="detail-hero">
        <div class="detail-wrap">
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Beranda</a>
                <span>/</span>
                <a href="{{ url('/jenis-layanan') }}">Jam &amp; Jenis Pelayanan</a>
                <span>/</span>
                <span>{{ $service->nama }}</span>
            </nav>
            <h1>
                <i class="fa-solid {{ $service->icon ?: 'fa-stethoscope' }}" style="color: var(--accent-color); margin-right: 8px;"></i>
                {{ $service->nama }}
            </h1>
            @if ($service->deskripsi)
                <p>{{ $service->deskripsi }}</p>
            @endif
        </div>
    </section>

    <section class="detail-section">
        <div class="detail-grid">
            <article class="content-card">
                @if ($service->deskripsi)
                    <div class="lead-box">{{ $service->deskripsi }}</div>
                @endif

                <div class="rich-content">
                    @if (!empty($service->konten))
                        {!! $service->konten !!}
                    @else
                        <p>Informasi lengkap mengenai standar pelayanan, alur pendaftaran, dan persyaratan untuk <strong>{{ $service->nama }}</strong> dapat ditanyakan langsung di loket informasi UPTD Puskesmas Madukara 1.</p>
                    @endif
                </div>

                <a href="{{ url('/jenis-layanan#jenis-pelayanan') }}" class="back-btn">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Jenis Pelayanan
                </a>
            </article>

            <aside class="side-card">
                <h3>Jenis Pelayanan Lainnya</h3>
                <ul class="other-list">
                    @foreach ($otherServices as $other)
                        <li>
                            <a href="{{ route('service-types.show', $other->slug) }}">
                                <span>{{ $other->nama }}</span>
                                <i class="fa-solid fa-chevron-right" style="font-size:11px; color:var(--primary-color);"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>

    @include('partials.public-footer')
</body>
</html>
@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';
    $waLink = $settings['whatsapp'] ?? 'https://wa.me/6281396916426';
    $standardsNav = \App\Support\ServiceStandards::all();
@endphp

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

        <button class="mobile-toggle" id="mobile-toggle" aria-label="Menu Utama">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="nav-menu" id="nav-menu">
            <li class="mobile-status-bar">
                <span><i class="fa-solid fa-clock" style="color:var(--primary-color);"></i> Jam Pelayanan:</span>
                <div>
                    <span id="status-dot-mobile" class="status-dot"></span>
                    <span id="status-text-mobile" style="font-weight: 600;">-</span>
                </div>
            </li>

            <li class="nav-item">
                <a href="{{ route('home') }}">Beranda</a>
            </li>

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
                <a href="{{ route('service-standards.index') }}"><span>Standar Layanan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                <ul class="dropdown-menu">
                    @foreach ($standardsNav as $std)
                        <li><a href="{{ route('service-standards.index') }}#{{ $std['slug'] }}">{{ $std['nama'] }}</a></li>
                    @endforeach
                </ul>
            </li>

            <li class="nav-item dropdown-toggle dd-right">
                <a href="javascript:void(0)"><span>Informasi</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('news.index') }}">Berita</a></li>
                    <li><a href="{{ route('gallery.index') }}">Kilasan Kegiatan</a></li>
                    <li><a href="{{ route('home') }}#lokasi">Lokasi Puskesmas</a></li>
                    <li><a href="#kontak">Kontak Kami</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown-toggle dd-right">
                <a href="javascript:void(0)"><span>Pengaduan</span><i class="fa-solid fa-chevron-down nav-icon"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('home') }}#pengaduan-survei">SP4N Lapor</a></li>
                    <li><a href="https://bit.ly/LaporWBSMadukara1" target="_blank" rel="noopener">WBS Puskesmas <br> Madukara 1</a></li>
                    <li><a href="{{ route('complaint-flow') }}">Alur Pengaduan</a></li>
                    <li><a href="{{ route('complaint-mechanism') }}">Mekanisme Pengaduan</a></li>
                </ul>
            </li>
        </ul>
    </nav>
</header>
<script>
(function () {
    function updateJamPelayananNavbar() {
        const sekarang = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
        const hari = sekarang.getDay();
        const totalMenit = sekarang.getHours() * 60 + sekarang.getMinutes();
        const jam0730 = 7 * 60 + 30;
        const jam1030 = 10 * 60 + 30;
        const jam1100 = 11 * 60;
        const jam1200 = 12 * 60;

        let buka = false;
        if (hari >= 1 && hari <= 4) buka = totalMenit >= jam0730 && totalMenit < jam1200;
        else if (hari === 5) buka = totalMenit >= jam0730 && totalMenit < jam1030;
        else if (hari === 6) buka = totalMenit >= jam0730 && totalMenit < jam1100;

        const color = buka ? '#10b981' : '#ef4444';
        const textStatus = buka ? 'Buka (Jam Kerja)' : 'Tutup (Luar Jam Kerja)';

        const dotDesktop = document.getElementById('status-dot-desktop');
        const textDesktop = document.getElementById('status-text-desktop');
        if (dotDesktop) dotDesktop.style.backgroundColor = color;
        if (textDesktop) textDesktop.innerText = textStatus;

        document.querySelectorAll('span, div, p').forEach(function (el) {
            if (el.children.length === 0 && el.textContent.toLowerCase().includes('memeriksa jam kerja')) {
                el.textContent = textStatus;
                const prevDot = el.previousElementSibling;
                if (prevDot) prevDot.style.backgroundColor = color;
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateJamPelayananNavbar);
    } else {
        updateJamPelayananNavbar();
    }
    setInterval(updateJamPelayananNavbar, 60000);
})();
</script>
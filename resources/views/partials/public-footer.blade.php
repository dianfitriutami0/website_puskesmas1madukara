@php
    $settings = $settings ?? \App\Models\SiteSetting::allAsArray();
    $alamat = $settings['address'] ?? 'Jl. Raya Madukara No.KM.5, Bugar Aji, Madukara, Kec. Madukara, Kab. Banjarnegara, Jawa Tengah 53482';
    $logoPuskesmas = !empty($settings['logo_puskesmas'])
        ? asset('storage/' . $settings['logo_puskesmas'])
        : 'https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png';
    $waNumberDisplay = $settings['whatsapp_display'] ?? '+62 813-9691-6426';
    $waLink          = $settings['whatsapp'] ?? 'https://wa.me/6281396916426';
    $standardsFooter = \App\Support\ServiceStandards::all();
@endphp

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
                @foreach ($standardsFooter as $std)
                    <li><a href="{{ route('service-standards.index') }}#{{ $std['slug'] }}">{{ $std['nama'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="footer-col">
            <h3>PENGUNJUNG</h3>
<ul class="visitor-stats">
    <li>
        <span>Hari Ini:</span> 
        <span class="val">{{ number_format($visitorStats['today'] ?? 0) }}</span>
    </li>
    <li>
        <span>Kemarin:</span> 
        <span class="val">{{ number_format($visitorStats['yesterday'] ?? 0) }}</span>
    </li>
    <li>
        <span>Bulan Ini:</span> 
        <span class="val">{{ number_format($visitorStats['month'] ?? 0) }}</span>
    </li>
    <li>
        <span>Total:</span> 
        <span class="val">{{ number_format($visitorStats['total'] ?? 0) }}</span>
    </li>
</ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Puskesmas Madukara 1 Kabupaten Banjarnegara. All Rights Reserved.</p>
    </div>
</footer>